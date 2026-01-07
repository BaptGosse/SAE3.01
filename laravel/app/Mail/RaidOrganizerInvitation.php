<?php

namespace App\Mail;

use App\Models\Raid;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RaidOrganizerInvitation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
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
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invitation à organiser le raid {$this->raid->raid_name}",
        );
    }

    /**
     * Get the message content definition.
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
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}