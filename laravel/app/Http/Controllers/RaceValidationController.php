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

/**
 * Controller for race validation and bib number management.
 *
 * Handles team validation, bib number generation and distribution,
 * and race rule enforcement. Ensures races meet all requirements
 * before they can proceed. Only accessible to race organizers.
 */
class RaceValidationController extends Controller
{
    /**
     * Display the race validation and bib generation page.
     *
     * Shows validation status of all teams and provides interface
     * for generating and distributing bib numbers.
     *
     * @param  string  $raceId  The race ID
     * @return View The race validation view
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException If unauthorized
     */
    public function showValidation(string $raceId): View
    {
        $race = Race::with(['teams.participants', 'raid'])->findOrFail($raceId);

        // Ensure the user is authorized
        $this->authorizeRaceOrganizer($race);

        // Validate race rules before showing the page
        $validationResults = $this->validateRace($race);

        return view('race.validation', compact('race', 'validationResults'));
    }

    /**
     * #12 - Generate bibs for all teams.
     */
    public function generateBibs(string $raceId): RedirectResponse
    {
        $race = Race::with('teams')->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        $validationResults = $this->validateRace($race);

        // Check if race is valid before generating bibs
        if (! $validationResults['is_valid']) {
            return redirect()->back()
                ->with('error', 'Impossible de générer les dossards : la course ne respecte pas tous les critères de validité.')
                ->with('validation_errors', $validationResults['errors']);
        }

        // Start transaction
        DB::beginTransaction();

        try {
            $bibsGenerated = 0;

            foreach ($race->teams as $team) {
                // Generate bib number
                $bibNumber = $this->generateBibNumber($race, $team);

                $team->update([
                    'team_bib_number' => $bibNumber,
                ]);

                $bibsGenerated++;
            }

            // Commit transaction
            DB::commit();

            return redirect()->back()
                ->with('success', "$bibsGenerated dossards générés avec succès !");
        } catch (\Exception $e) {
            // Rollback on error
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * #13 - Display the race day validation page.
     */
    public function showDayValidation(string $raceId): View
    {
        $race = Race::with(['teams.participants.clubs', 'teams.captain'])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        return view('race.day-validation', compact('race'));
    }

    /**
     * #13 - Update the validation status of a team.
     */
    public function updateTeamValidation(Request $request, string $teamId): RedirectResponse
    {
        $team = Team::with('race')->findOrFail($teamId);

        $this->authorizeRaceOrganizer($team->race);

        // Validate request inputs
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
     * #14 - Display the bib distribution page.
     */
    public function showBibDistribution(string $raceId): View
    {
        $race = Race::with(['teams.captain'])->findOrFail($raceId);

        $this->authorizeRaceOrganizer($race);

        return view('race.bib-distribution', compact('race'));
    }

    /**
     * #14 - Mark a bib as distributed.
     */
    public function distributeBib(string $teamId): RedirectResponse
    {
        $team = Team::with('race')->findOrFail($teamId);

        $this->authorizeRaceOrganizer($team->race);

        // Ensure all validation steps are completed before distributing bib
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
     * Validate race criteria.
     */
    private function validateRace(Race $race): array
    {
        $errors = [];
        $warnings = [];

        // Calculate total participants
        $totalParticipants = $race->teams->sum(function ($team) {
            return $team->participants->count();
        });

        // Check minimum participants
        if ($totalParticipants < $race->race_min_participant) {
            $errors[] = "Nombre de participants insuffisant : {$totalParticipants}/{$race->race_min_participant} minimum requis";
        }

        // Check maximum participants
        if ($totalParticipants > $race->race_max_participant) {
            $errors[] = "Nombre de participants dépassé : {$totalParticipants}/{$race->race_max_participant} maximum autorisé";
        }

        // Validate age rules for each team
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
     * Validate age rules for a team including major-minor links.
     */
    private function validateTeamAgeRules(Race $race, Team $team, array &$errors, array &$warnings): void
    {
        // Retrieve current major-minor links
        $responsibles = DB::table('vik_participates_in')
            ->where('team_id', $team->team_id)
            ->whereNotNull('responsible_user_id')
            ->pluck('responsible_user_id', 'user_id')
            ->toArray();

        // Use the Race model's validateAgeRules method
        $ageValidation = $race->validateAgeRules($team->participants, $responsibles);

        if (! $ageValidation['valid']) {
            $errors[] = "Équipe {$team->team_name} : {$ageValidation['error']}";
        }

        // Check PPS for minors
        foreach ($team->participants as $participant) {
            $age = Carbon::parse($participant->user_birth_date)->diffInYears($race->race_start);

            if ($age < 18 && ! $participant->user_medical_doc_path && ! $participant->hasLicence()) {
                $warnings[] = "Participant mineur {$participant->user_firstname} {$participant->user_name} (équipe {$team->team_name}) : PPS manquant";
            }
        }
    }

    /**
     * Generate a bib number.
     */
    private function generateBibNumber(Race $race, Team $team): string
    {
        return $race->race_name.'-'.$team->team_id;
    }

    /**
     * Check if the user is a race organizer.
     */
    private function authorizeRaceOrganizer(Race $race): void
    {
        if (! Auth::user()->isRaceOrganizer() && $race->user_id !== Auth::id()) {
            abort(403, 'Accès refusé : vous devez être responsable de cette course.');
        }
    }
}
