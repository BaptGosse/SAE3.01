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
    /**
     * Afficher la page de gestion des résultats
     */
    public function index(string $raceId): View
    {
        $race = Race::with([
            'teams.captain',
            'teams.participants',
            'raid'
        ])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        // Trier les équipes par temps (les équipes sans temps à la fin)
        $teams = $race->teams->sortBy(function ($team) {
            return $team->team_total_time ?? PHP_INT_MAX;
        })->values();

        // Calculer les classements
        $rankedTeams = $this->calculateRankings($teams);

        return view('race.results.index', [
            'race' => $race,
            'teams' => $rankedTeams,
        ]);
    }

    /**
     * Mettre à jour les résultats d'une équipe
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
     * Importer les résultats depuis un fichier CSV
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
            
            // Lire le fichier CSV
            $content = file_get_contents($path);
            
            // Détecter et supprimer le BOM UTF-8 si présent
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            
            // Convertir en tableau de lignes
            $lines = explode("\n", $content);
            $lines = array_map('trim', $lines);
            $lines = array_filter($lines); // Supprimer les lignes vides
            
            // Parser chaque ligne
            $csvData = array_map(function($line) {
                return str_getcsv($line, ';');
            }, $lines);

            Log::info("CSV lines read: " . count($csvData));

            // Vérifier que le fichier n'est pas vide
            if (count($csvData) < 2) {
                return redirect()->back()
                    ->with('error', 'Le fichier CSV est vide ou ne contient pas de données.');
            }

            // Extraire et nettoyer les en-têtes
            $headers = array_map('trim', array_map('strtolower', $csvData[0]));
            
            Log::info('CSV Headers detected:', $headers);
            
            // Vérifier les colonnes requises
            $requiredColumns = ['dossard', 'temps', 'points'];
            $missingColumns = array_diff($requiredColumns, $headers);
            
            if (!empty($missingColumns)) {
                return redirect()->back()
                    ->with('error', 'Colonnes manquantes dans le CSV : ' . implode(', ', $missingColumns));
            }

            // Trouver les indices des colonnes
            $bibIndex = array_search('dossard', $headers);
            $timeIndex = array_search('temps', $headers);
            $pointsIndex = array_search('points', $headers);

            DB::beginTransaction();

            $updatedCount = 0;
            $notFoundBibs = [];
            $errors = [];

            // Parcourir les données (ignorer la ligne d'en-tête)
            for ($i = 1; $i < count($csvData); $i++) {
                $row = $csvData[$i];
                
                // Ignorer les lignes vides
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    $bibNumber = trim($row[$bibIndex] ?? '');
                    $time = trim($row[$timeIndex] ?? '');
                    $points = trim($row[$pointsIndex] ?? '');

                    if (empty($bibNumber)) {
                        continue;
                    }

                    Log::info("Processing line {$i}: bib={$bibNumber}, time={$time}, points={$points}");

                    // Rechercher l'équipe par numéro de dossard
                    $team = $race->teams->firstWhere('team_bib_number', $bibNumber);

                    if (!$team) {
                        $notFoundBibs[] = $bibNumber;
                        Log::warning("Bib number not found: {$bibNumber}");
                        continue;
                    }

                    // Convertir le temps (accepte différents formats)
                    $totalSeconds = null;
                    if (!empty($time)) {
                        $totalSeconds = $this->parseTime($time);
                        if ($totalSeconds === null) {
                            $errors[] = "Ligne " . ($i + 1) . ": Format de temps invalide pour '{$time}'";
                            Log::warning("Invalid time format: {$time}");
                            continue;
                        }
                    }

                    // Convertir les points
                    $totalPoints = null;
                    if (!empty($points) && is_numeric($points)) {
                        $totalPoints = (int)$points;
                    }

                    // Mettre à jour l'équipe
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

            // Préparer le message de succès
            $message = "Import terminé : {$updatedCount} équipe(s) mise(s) à jour.";
            
            if (!empty($notFoundBibs)) {
                $message .= " Dossards non trouvés : " . implode(', ', $notFoundBibs) . ".";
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

    /**
     * Télécharger un template CSV vide
     */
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
            
            // Ajouter le BOM UTF-8 pour Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // En-têtes
            fputcsv($handle, ['dossard', 'equipe', 'temps', 'points'], ';');
            
            // Ajouter les équipes existantes avec dossards
            foreach ($race->teams as $team) {
                if ($team->team_bib_number) {
                    fputcsv($handle, [
                        $team->team_bib_number,
                        $team->team_name,
                        $team->team_total_time ?? '',
                        $team->team_total_point ?? ''
                    ], ';');
                }
            }
            
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Convertir une chaîne de temps en secondes
     * Formats acceptés : "3600", "01:00:00", "1h00m00s", "1:00:00"
     */
    private function parseTime(string $timeStr): ?int
    {
        $timeStr = trim($timeStr);
        
        if (empty($timeStr)) {
            return null;
        }

        // Si c'est déjà un nombre (secondes)
        if (is_numeric($timeStr)) {
            return (int)$timeStr;
        }

        // Format HH:MM:SS ou H:MM:SS
        if (preg_match('/^(\d+):(\d{2}):(\d{2})$/', $timeStr, $matches)) {
            return ($matches[1] * 3600) + ($matches[2] * 60) + $matches[3];
        }

        // Format XhYYmZZs
        if (preg_match('/^(\d+)h(\d+)m(\d+)s?$/i', $timeStr, $matches)) {
            return ($matches[1] * 3600) + ($matches[2] * 60) + $matches[3];
        }

        // Format MM:SS
        if (preg_match('/^(\d+):(\d{2})$/', $timeStr, $matches)) {
            return ($matches[1] * 60) + $matches[2];
        }

        return null;
    }

    /**
     * Calculer les classements des équipes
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
     * Vérifier que l'utilisateur est responsable de course
     */
    private function authorizeRaceOrganizer(Race $race): void
    {
        if (!Auth::user()->isRaceOrganizer() && $race->user_id !== Auth::id()) {
            abort(403, 'Accès refusé : vous devez être responsable de cette course.');
        }
    }
}