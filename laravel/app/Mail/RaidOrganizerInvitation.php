<?php

namespace App\Mail;

use App\Models\Raid;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Raid Organizer Invitation Email
 *
 * Sent to non-registered users who are invited to co-organize a raid event.
 * The email includes raid details, the organizing club, and a link to register
 * on the platform to accept the organizer role and help manage the raid.
 */
class RaidOrganizerInvitation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  Raid  $raid  The raid event the person is being invited to organize
     * @param  array<string, string>  $invitedPerson  Array containing 'firstname', 'lastname', and 'email' of the invited person
     * @param  User  $inviter  The user who is sending the invitation (typically the raid creator)
     * @return void
     */
    public function __construct(
        public Raid $raid,
        public array $invitedPerson,
        public User $inviter
    ) {
        //
    }

    /**
     * Get the message envelope.
     *
     * Defines the email subject line including the raid name.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invitation à organiser le raid {$this->raid->raid_name}",
        );
    }

    /**
     * Get the message content definition.
     *
     * Provides all necessary data to the email view including:
     * - Raid name and date
     * - Organizing club name
     * - Inviter's full name
     * - Invited person's name
     * - Registration URL to create an account and accept the role
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.raid-organizer-invitation',
            with: [
                'raidName' => $this->raid->raid_name,
                'clubName' => $this->raid->club->club_name,
                'raidDate' => $this->raid->raid_start->format('d/m/Y H:i'),
                'inviterName' => $this->inviter->user_firstname.' '.$this->inviter->user_name,
                'invitedFirstname' => $this->invitedPerson['firstname'],
                'invitedLastname' => $this->invitedPerson['lastname'],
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
