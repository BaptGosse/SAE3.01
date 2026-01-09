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

class RaceResultsController extends Controller
{
    public function index(string $raceId): View
    {
        $race = Race::with([
            'teams.captain',
            'teams.participants',
            'raid'
        ])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        $teams = $race->teams->sortBy(function ($team) {
            return $team->team_total_time ?? PHP_INT_MAX;
        })->values();

        $rankedTeams = $this->calculateRankings($teams);

        return view('race.results.index', [
            'race' => $race,
            'teams' => $rankedTeams,
        ]);
    }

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
            
            $content = file_get_contents($path);
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            
            $lines = explode("\n", $content);
            $lines = array_map('trim', $lines);
            $lines = array_filter($lines);
            
            // Détecter le séparateur (virgule ou point-virgule)
            $separator = ';';
            if (!empty($lines[0])) {
                $semicolonCount = substr_count($lines[0], ';');
                $commaCount = substr_count($lines[0], ',');
                
                if ($commaCount > $semicolonCount) {
                    $separator = ',';
                }
                
                Log::info("CSV separator detected: '{$separator}' (semicolons: {$semicolonCount}, commas: {$commaCount})");
            }
            
            $csvData = array_map(function($line) use ($separator) {
                return str_getcsv($line, $separator);
            }, $lines);

            Log::info("CSV lines read: " . count($csvData));

            if (count($csvData) < 2) {
                return redirect()->back()
                    ->with('error', 'Le fichier CSV est vide ou ne contient pas de données.');
            }

            $headers = array_map('trim', $csvData[0]);
            
            Log::info('CSV Headers detected (raw):', $headers);
            
            $columnMapping = $this->detectColumnMapping($headers);
            
            if (!$columnMapping) {
                $foundColumns = [];
                foreach ($headers as $h) {
                    $foundColumns[] = "'" . $h . "'";
                }
                
                return redirect()->back()
                    ->with('error', 
                        'Format CSV non reconnu. ' .
                        'Colonnes trouvées dans votre fichier : ' . implode(', ', $foundColumns) . '. ' .
                        'Colonnes requises : CLT, TEMPS, PTS. ' .
                        'Vérifiez que votre CSV utilise bien ces noms de colonnes (en majuscules ou minuscules) et le séparateur point-virgule (;).'
                    );
            }

            DB::beginTransaction();

            $updatedCount = 0;
            $notFoundTeams = [];
            $errors = [];

            for ($i = 1; $i < count($csvData); $i++) {
                $row = $csvData[$i];
                
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    $teamId = isset($columnMapping['clt']) ? trim($row[$columnMapping['clt']] ?? '') : '';
                    $time = isset($columnMapping['time']) ? trim($row[$columnMapping['time']] ?? '') : '';
                    $points = isset($columnMapping['points']) ? trim($row[$columnMapping['points']] ?? '') : '';

                    if (empty($teamId)) {
                        continue;
                    }

                    Log::info("Processing line {$i}: team_id={$teamId}, time={$time}, points={$points}");

                    $team = $race->teams->firstWhere('team_id', $teamId);

                    if (!$team) {
                        $notFoundTeams[] = $teamId;
                        Log::warning("Team ID not found: {$teamId}");
                        continue;
                    }

                    $totalSeconds = null;
                    if (!empty($time)) {
                        $totalSeconds = $this->parseTime($time);
                        if ($totalSeconds === null) {
                            $errors[] = "Ligne " . ($i + 1) . ": Format de temps invalide pour '{$time}'";
                            Log::warning("Invalid time format: {$time}");
                            continue;
                        }
                    }

                    $totalPoints = null;
                    if (!empty($points) && is_numeric($points)) {
                        $totalPoints = (int)$points;
                    }

                    $team->team_total_time = $totalSeconds;
                    $team->team_total_point = $totalPoints;
                    $team->save();

                    Log::info("Updated team {$team->team_id} ({$team->team_name}): time={$totalSeconds}, points={$totalPoints}");

                    $updatedCount++;
                } catch (\Exception $e) {
                    Log::error("Error processing line " . ($i + 1) . ": " . $e->getMessage());
                    $errors[] = "Ligne " . ($i + 1) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            Log::info("CSV import completed: {$updatedCount} teams updated");

            $message = "Import terminé : {$updatedCount} équipe(s) mise(s) à jour.";
            
            if (!empty($notFoundTeams)) {
                $message .= " Équipes non trouvées (ID) : " . implode(', ', $notFoundTeams) . ".";
            }
            
            if (!empty($errors)) {
                $message .= " Erreurs : " . implode(' | ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= " (et " . (count($errors) - 3) . " autre(s))";
                }
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('CSV Import Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }

    public function downloadTemplate(string $raceId): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $race = Race::with('teams')->findOrFail($raceId);
        $this->authorizeRaceOrganizer($race);

        $fileName = 'template_resultats_' . $race->race_id . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->stream(function () use ($race) {
            $handle = fopen('php://output', 'w');
            
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($handle, ['CLT', 'PUCE', 'EQUIPE', 'CATÉGORIE', 'TEMPS', 'PTS'], ';');
            
            foreach ($race->teams as $team) {
                fputcsv($handle, [
                    $team->team_id,
                    '',
                    $team->team_name,
                    '',
                    $team->team_total_time ?? '',
                    $team->team_total_point ?? ''
                ], ';');
            }
            
            fclose($handle);
        }, 200, $headers);
    }

    private function detectColumnMapping(array $headers): ?array
    {
        $mapping = [];
        
        foreach ($headers as $index => $header) {
            $normalizedHeader = strtolower(trim($header));
            $normalizedHeader = $this->removeAccents($normalizedHeader);
            
            Log::info("Checking header at index {$index}: original='{$header}', normalized='{$normalizedHeader}'");
            
            if (in_array($normalizedHeader, ['clt', 'classement', 'id'])) {
                $mapping['clt'] = $index;
                Log::info("Found CLT column at index {$index}");
            }
            
            if (in_array($normalizedHeader, ['temps', 'time', 'duree'])) {
                $mapping['time'] = $index;
                Log::info("Found TEMPS column at index {$index}");
            }
            
            if (in_array($normalizedHeader, ['points', 'pts', 'point'])) {
                $mapping['points'] = $index;
                Log::info("Found POINTS column at index {$index}");
            }
        }
        
        Log::info('Final column mapping:', $mapping);
        
        if (!isset($mapping['clt']) || !isset($mapping['time']) || !isset($mapping['points'])) {
            Log::warning('Missing required columns in CSV mapping', [
                'found' => $mapping,
                'headers' => $headers,
                'raw_headers' => array_values($headers)
            ]);
            return null;
        }
        
        return $mapping;
    }

    private function removeAccents(string $str): string
    {
        $unwanted = [
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A',
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O',
            'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
            'Ý' => 'Y', 'ý' => 'y', 'ÿ' => 'y',
            'Ñ' => 'N', 'ñ' => 'n',
        ];
        
        return strtr($str, $unwanted);
    }

    private function parseTime(string $timeStr): ?int
    {
        $timeStr = trim($timeStr);
        
        if (empty($timeStr)) {
            return null;
        }

        if (is_numeric($timeStr)) {
            return (int)$timeStr;
        }

        if (preg_match('/^(\d+):(\d{2}):(\d{2})$/', $timeStr, $matches)) {
            return ($matches[1] * 3600) + ($matches[2] * 60) + $matches[3];
        }

        if (preg_match('/^(\d+)h(\d+)m(\d+)s?$/i', $timeStr, $matches)) {
            return ($matches[1] * 3600) + ($matches[2] * 60) + $matches[3];
        }

        if (preg_match('/^(\d+):(\d{2})$/', $timeStr, $matches)) {
            return ($matches[1] * 60) + $matches[2];
        }

        return null;
    }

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

    private function authorizeRaceOrganizer(Race $race): void
    {
        if (!Auth::user()->isRaceOrganizer() && $race->user_id !== Auth::id()) {
            abort(403, 'Accès refusé : vous devez être responsable de cette course.');
        }
    }
}