<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Controller for race results management.
 *
 * Handles displaying and updating race results including team times,
 * penalties, and final rankings. Only accessible to race organizers
 * for their assigned races.
 */
class RaceResultsController extends Controller
{
    /**
     * Display the race results page.
     *
     * Shows all teams registered for the race sorted by total time,
     * with options to enter times and penalties.
     *
     * @param  string  $raceId  The race ID
     * @return View The race results view
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException If unauthorized
     */
    public function index(string $raceId): View
    {
        $race = Race::with([
            'teams.captain',
            'teams.participants',
            'raid',
        ])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        // Sort teams by total time (ascending)
        $teams = $race->teams->sortBy(function ($team) {
            return $team->team_total_time ?? PHP_INT_MAX;
        })->values();

        $rankedTeams = $this->calculateRankings($teams);

        return view('race.results.index', [
            'race' => $race,
            'teams' => $rankedTeams,
        ]);
    }

    /**
     * Update the results (time and points) for a specific team.
     */
    public function update(Request $request, string $teamId): RedirectResponse
    {
        $team = Team::with('race')->findOrFail($teamId);

        $this->authorizeRaceOrganizer($team->race);

        $validated = $request->validate([
            'total_time' => 'nullable|integer|min:0',
            'total_point' => 'nullable|integer|min:0',
        ]);

        $team->update([
            'team_total_time' => $validated['total_time'] ?? null,
            'team_total_point' => $validated['total_point'] ?? null,
        ]);

        return redirect()->back()
            ->with('success', "Résultats mis à jour pour l'équipe {$team->team_name}");
    }

    /**
     * Import race results from a CSV file.
     */
    public function importCsv(Request $request, string $raceId): RedirectResponse
    {
        $race = Race::with('teams')->findOrFail($raceId);
        $this->authorizeRaceOrganizer($race);

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ], [
            'csv_file.required' => 'Veuillez sélectionner un fichier CSV.',
            'csv_file.mimes' => 'Le fichier doit être au format CSV.',
            'csv_file.max' => 'Le fichier ne doit pas dépasser 2 Mo.',
        ]);

        try {
            $file = $request->file('csv_file');
            $path = $file->getRealPath();

            Log::info("Starting CSV import for race {$raceId}");

            // Read file content and remove BOM if present
            // The BOM (Byte Order Mark) can cause issues when reading the first column header
            $content = file_get_contents($path);
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

            // Split file content into lines and clean up whitespace
            $lines = explode("\n", $content);
            $lines = array_map('trim', $lines);
            $lines = array_filter($lines); // Remove empty lines

            // Parse each line as CSV using semicolon (;) as delimiter
            $csvData = array_map(function ($line) {
                return str_getcsv($line, ';');
            }, $lines);

            Log::info('CSV lines read: '.count($csvData));

            if (count($csvData) < 2) {
                return redirect()->back()
                    ->with('error', 'Le fichier CSV est vide ou ne contient pas de données.');
            }

            // Extract headers from the first row and normalize them (lowercase, trimmed)
            $headers = array_map('trim', array_map('strtolower', $csvData[0]));

            Log::info('CSV Headers detected:', $headers);

            // Detect which column index corresponds to which data field (bib, time, points)
            $columnMapping = $this->detectColumnMapping($headers);

            if (! $columnMapping) {
                return redirect()->back()
                    ->with('error', 'Format CSV non reconnu. Colonnes attendues : dossard/clt, temps, points');
            }

            DB::beginTransaction();

            $updatedCount = 0;
            $notFoundBibs = [];
            $errors = [];

            // Process each row starting from index 1 (skipping headers)
            for ($i = 1; $i < count($csvData); $i++) {
                $row = $csvData[$i];

                // Skip completely empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    // Extract data using the detected column mapping indices
                    $bibNumber = isset($columnMapping['bib']) ? trim($row[$columnMapping['bib']] ?? '') : '';
                    $time = isset($columnMapping['time']) ? trim($row[$columnMapping['time']] ?? '') : '';
                    $points = isset($columnMapping['points']) ? trim($row[$columnMapping['points']] ?? '') : '';

                    if (empty($bibNumber)) {
                        continue;
                    }

                    Log::info("Processing line {$i}: bib={$bibNumber}, time={$time}, points={$points}");

                    // Find the team associated with this bib number
                    $team = $race->teams->firstWhere('team_bib_number', $bibNumber);

                    if (! $team) {
                        $notFoundBibs[] = $bibNumber;
                        Log::warning("Bib number not found: {$bibNumber}");

                        continue;
                    }

                    $totalSeconds = null;
                    if (! empty($time)) {
                        // Convert the time string into total seconds
                        $totalSeconds = $this->parseTime($time);
                        if ($totalSeconds === null) {
                            $errors[] = 'Ligne '.($i + 1).": Format de temps invalide pour '{$time}'";
                            Log::warning("Invalid time format: {$time}");

                            continue;
                        }
                    }

                    $totalPoints = null;
                    if (! empty($points) && is_numeric($points)) {
                        $totalPoints = (int) $points;
                    }

                    // Update team results
                    $team->team_total_time = $totalSeconds;
                    $team->team_total_point = $totalPoints;
                    $team->save();

                    Log::info("Updated team {$team->team_id} ({$team->team_name}): time={$totalSeconds}, points={$totalPoints}");

                    $updatedCount++;
                } catch (\Exception $e) {
                    Log::error('Error processing line '.($i + 1).': '.$e->getMessage());
                    $errors[] = 'Ligne '.($i + 1).': '.$e->getMessage();
                }
            }

            DB::commit();

            Log::info("CSV import completed: {$updatedCount} teams updated");

            $message = "Import terminé : {$updatedCount} équipe(s) mise(s) à jour.";

            if (! empty($notFoundBibs)) {
                $message .= ' Dossards non trouvés : '.implode(', ', $notFoundBibs).'.';
            }

            if (! empty($errors)) {
                $message .= ' Erreurs : '.implode(' | ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= ' (et '.(count($errors) - 3).' autre(s))';
                }
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('CSV Import Error: '.$e->getMessage());
            Log::error($e->getTraceAsString());

            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import : '.$e->getMessage());
        }
    }

    /**
     * Download a CSV template for importing results.
     */
    public function downloadTemplate(string $raceId): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $race = Race::with('teams')->findOrFail($raceId);
        $this->authorizeRaceOrganizer($race);

        $fileName = 'template_resultats_'.$race->race_id.'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->stream(function () use ($race) {
            $handle = fopen('php://output', 'w');

            // Add BOM for Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['dossard', 'equipe', 'temps', 'points'], ';');

            foreach ($race->teams as $team) {
                if ($team->team_bib_number) {
                    fputcsv($handle, [
                        $team->team_bib_number,
                        $team->team_name,
                        $team->team_total_time ?? '',
                        $team->team_total_point ?? '',
                    ], ';');
                }
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Detect column mapping from CSV headers.
     */
    private function detectColumnMapping(array $headers): ?array
    {
        $mapping = [];

        foreach ($headers as $index => $header) {
            $normalizedHeader = strtolower(trim($header));

            if (in_array($normalizedHeader, ['dossard', 'clt', 'classement', 'bib'])) {
                $mapping['bib'] = $index;
            }

            if (in_array($normalizedHeader, ['temps', 'time', 'durée', 'duree'])) {
                $mapping['time'] = $index;
            }

            if (in_array($normalizedHeader, ['points', 'pts', 'point'])) {
                $mapping['points'] = $index;
            }
        }

        if (! isset($mapping['bib']) || ! isset($mapping['time']) || ! isset($mapping['points'])) {
            Log::warning('Missing required columns in CSV mapping', [
                'found' => $mapping,
                'headers' => $headers,
            ]);

            return null;
        }

        return $mapping;
    }

    /**
     * Parse a time string into seconds.
     */
    private function parseTime(string $timeStr): ?int
    {
        $timeStr = trim($timeStr);

        if (empty($timeStr)) {
            return null;
        }

        if (is_numeric($timeStr)) {
            return (int) $timeStr;
        }

        // Format H:i:s
        if (preg_match('/^(\d+):(\d{2}):(\d{2})$/', $timeStr, $matches)) {
            return ($matches[1] * 3600) + ($matches[2] * 60) + $matches[3];
        }

        // Format XhYmZs
        if (preg_match('/^(\d+)h(\d+)m(\d+)s?$/i', $timeStr, $matches)) {
            return ($matches[1] * 3600) + ($matches[2] * 60) + $matches[3];
        }

        // Format i:s
        if (preg_match('/^(\d+):(\d{2})$/', $timeStr, $matches)) {
            return ($matches[1] * 60) + $matches[2];
        }

        return null;
    }

    /**
     * Calculate rankings for teams based on time.
     */
    private function calculateRankings($teams)
    {
        $rankedTeams = collect();
        $currentRank = 1;

        foreach ($teams as $team) {
            if ($team->team_total_time !== null) {
                $team->rank = $currentRank;
                $currentRank++;
            } else {
                $team->rank = null;
            }
            $rankedTeams->push($team);
        }

        return $rankedTeams;
    }

    /**
     * Check if the authenticated user is the organizer of the race.
     */
    private function authorizeRaceOrganizer(Race $race): void
    {
        if (! Auth::user()->isRaceOrganizer() && $race->user_id !== Auth::id()) {
            abort(403, 'Accès refusé : vous devez être responsable de cette course.');
        }
    }
}
