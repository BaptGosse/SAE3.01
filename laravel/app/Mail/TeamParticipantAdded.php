<?php

namespace App\Mail;

use App\Models\Team;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Team Participant Added Email
 *
 * Sent to registered users when they are added to a team by a team captain.
 * The email notifies them of their team membership, provides race details,
 * and reminds them about required documents (PPS certificate if they don't
 * have a sports federation license or medical certificate).
 */
class TeamParticipantAdded extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  Team  $team  The team the participant has been added to
     * @param  User  $participant  The user who has been added as a participant
     * @return void
     */
    public function __construct(
        public Team $team,
        public User $participant
    ) {
        //
    }

    /**
     * Get the message envelope.
     *
     * Defines the email subject line including the team name.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Vous avez été ajouté à l'équipe {$this->team->team_name}",
        );
    }

    /**
     * Get the message content definition.
     *
     * Provides all necessary data to the email view including:
     * - Team and race information
     * - Race date and location
     * - Captain's name
     * - Participant's name
     * - Whether PPS certificate is needed (if not licensed and no medical doc)
     * - Link to view teams
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.team-participant-added',
            with: [
                'teamName' => $this->team->team_name,
                'raceName' => $this->team->race->race_name,
                'raidName' => $this->team->race->raid->raid_name,
                'raceDate' => $this->team->race->race_start->format('d/m/Y H:i'),
                'captainName' => $this->team->captain->user_firstname.' '.$this->team->captain->user_name,
                'participantName' => $this->participant->user_firstname.' '.$this->participant->user_name,
                'needsPps' => ! $this->participant->hasLicence() && ! $this->participant->user_medical_doc_path,
                'teamsUrl' => route('teams.index'),
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * Currently, no attachments are included with this email.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
