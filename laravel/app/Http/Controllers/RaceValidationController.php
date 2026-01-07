<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RaceValidationController extends Controller
{
    /**
     * #12 - Afficher la page de vérification et génération des dossards
     */
    public function showValidation(string $raceId): View
    {
        $race = Race::with(['teams.participants', 'raid'])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        $validationResults = $this->validateRace($race);

        return view('race.validation', compact('race', 'validationResults'));
    }

    /**
     * #12 - Générer les dossards pour toutes les équipes
     */
    public function generateBibs(string $raceId): RedirectResponse
    {
        $race = Race::with('teams')->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        $validationResults = $this->validateRace($race);

        if (! $validationResults['is_valid']) {
            return redirect()->back()
                ->with('error', 'Impossible de générer les dossards : la course ne respecte pas tous les critères de validité.')
                ->with('validation_errors', $validationResults['errors']);
        }

        DB::beginTransaction();

        try {
            $bibsGenerated = 0;

            foreach ($race->teams as $team) {
                $bibNumber = $this->generateBibNumber($race, $team);

                $team->update([
                    'team_bib_number' => $bibNumber,
                ]);

                $bibsGenerated++;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "$bibsGenerated dossards générés avec succès !");
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * #13 - Afficher la page de validation des dossiers jour J
     */
    public function showDayValidation(string $raceId): View
    {
        $race = Race::with(['teams.participants.clubs', 'teams.captain'])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        return view('race.day-validation', compact('race'));
    }

    /**
     * #13 - Mettre à jour le statut de validation d'une équipe
     */
    public function updateTeamValidation(Request $request, string $teamId): RedirectResponse
    {
        $team = Team::with('race')->findOrFail($teamId);

        $this->authorizeRaceOrganizer($team->race);

        $request->validate([
            'presence_checked' => 'boolean',
            'documents_verified' => 'boolean',
            'payment_verified' => 'boolean',
        ]);

        $team->update([
            'team_presence_checked' => $request->boolean('presence_checked'),
            'team_documents_verified' => $request->boolean('documents_verified'),
            'team_payment_verified' => $request->boolean('payment_verified'),
        ]);

        return redirect()->back()
            ->with('success', "Validation mise à jour pour l'équipe {$team->team_name}");
    }

    /**
     * #14 - Afficher la page de distribution des dossards
     */
    public function showBibDistribution(string $raceId): View
    {
        $race = Race::with(['teams.captain'])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        return view('race.bib-distribution', compact('race'));
    }

    /**
     * #14 - Marquer un dossard comme distribué
     */
    public function distributeBib(string $teamId): RedirectResponse
    {
        $team = Team::with('race')->findOrFail($teamId);

        $this->authorizeRaceOrganizer($team->race);

        if (! $team->team_presence_checked || ! $team->team_documents_verified || ! $team->team_payment_verified) {
            return redirect()->back()
                ->with('error', "Impossible de distribuer le dossard : l'équipe {$team->team_name} n'a pas validé tous les critères (présence/documents/paiement).");
        }

        $team->update([
            'team_bib_distributed' => true,
        ]);

        return redirect()->back()
            ->with('success', "Dossard {$team->team_bib_number} distribué à l'équipe {$team->team_name}");
    }

    /**
     * Valider les critères d'une course
     */
    private function validateRace(Race $race): array
    {
        $errors = [];
        $warnings = [];

        $totalParticipants = $race->teams->sum(function ($team) {
            return $team->participants->count();
        });

        if ($totalParticipants < $race->race_min_participant) {
            $errors[] = "Nombre de participants insuffisant : {$totalParticipants}/{$race->race_min_participant} minimum requis";
        }

        if ($totalParticipants > $race->race_max_participant) {
            $errors[] = "Nombre de participants dépassé : {$totalParticipants}/{$race->race_max_participant} maximum autorisé";
        }

        foreach ($race->teams as $team) {
            $this->validateTeamAgeRules($race, $team, $errors, $warnings);
        }

        return [
            'is_valid' => count($errors) === 0,
            'errors' => $errors,
            'warnings' => $warnings,
            'total_participants' => $totalParticipants,
            'teams_count' => $race->teams->count(),
        ];
    }

    /**
     * Valider les règles d'âge pour une équipe
     * Règle : A <= B <= C
     * - Tous les participants ont au moins A ans (race_min_age)
     * - Si un participant a moins de B ans (race_major_age), l'équipe doit avoir au moins un participant de C ans ou plus (race_limit_age)
     * - OU tous les participants ont au moins B ans
     */
    private function validateTeamAgeRules(Race $race, Team $team, array &$errors, array &$warnings): void
    {
        $minAge = $race->race_min_age;
        $majorAge = $race->race_major_age;
        $limitAge = $race->race_limit_age;

        $hasParticipantBelowMajorAge = false;
        $hasParticipantAtLimitAge = false;

        foreach ($team->participants as $participant) {
            $age = Carbon::parse($participant->user_birth_date)->age;

            if ($age < $minAge) {
                $errors[] = "Participant {$participant->user_firstname} {$participant->user_name} (équipe {$team->team_name}) : trop jeune ({$age} ans, minimum {$minAge} ans requis)";
            }

            if ($age < $majorAge) {
                $hasParticipantBelowMajorAge = true;

                if (! $participant->user_medical_doc_path && ! $participant->hasLicence()) {
                    $warnings[] = "Participant mineur {$participant->user_firstname} {$participant->user_name} (équipe {$team->team_name}) : PPS manquant";
                }
            }

            if ($limitAge && $age >= $limitAge) {
                $hasParticipantAtLimitAge = true;
            }
        }

        if ($hasParticipantBelowMajorAge && $limitAge && ! $hasParticipantAtLimitAge) {
            $errors[] = "Équipe {$team->team_name} : comporte un participant de moins de {$majorAge} ans mais aucun participant de {$limitAge} ans ou plus. Un participant majeur ({$limitAge}+) est obligatoire.";
        }
    }

    /**
     * Générer un numéro de dossard
     */
    private function generateBibNumber(Race $race, Team $team): string
    {
        return $race->race_name.'-'.$team->team_id;
    }

    /**
     * Vérifier que l'utilisateur est responsable de course
     */
    private function authorizeRaceOrganizer(Race $race): void
    {
        if (! Auth::user()->isRaceOrganizer() && $race->user_id !== Auth::id()) {
            abort(403, 'Accès refusé : vous devez être responsable de cette course.');
        }
    }
}