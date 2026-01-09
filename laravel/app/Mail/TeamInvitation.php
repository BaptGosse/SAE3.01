<?php

namespace App\Mail;

use App\Models\Team;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Team Invitation Email
 *
 * Sent to non-registered users who are invited to join a team for a race.
 * The email includes team details, race information, and a link to register
 * on the platform so they can accept the invitation and participate.
 */
class TeamInvitation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  Team  $team  The team the person is being invited to join
     * @param  array<string, string>  $invitedPerson  Array containing 'firstname', 'name', and 'email' of the invited person
     * @return void
     */
    public function __construct(
        public Team $team,
        public array $invitedPerson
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
            subject: "Invitation à rejoindre l'équipe {$this->team->team_name}",
        );
    }

    /**
     * Get the message content definition.
     *
     * Provides all necessary data to the email view including:
     * - Team name
     * - Race and raid names
     * - Captain's full name
     * - Invited person's name
     * - Registration URL to create an account
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.team-invitation',
            with: [
                'teamName' => $this->team->team_name,
                'raceName' => $this->team->race->race_name,
                'raidName' => $this->team->race->raid->raid_name,
                'captainName' => $this->team->captain->user_firstname.' '.$this->team->captain->user_name,
                'invitedFirstname' => $this->invitedPerson['firstname'],
                'invitedName' => $this->invitedPerson['name'],
                'registerUrl' => route('register'),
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
