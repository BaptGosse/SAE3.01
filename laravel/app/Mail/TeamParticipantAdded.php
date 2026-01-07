<?php

namespace App\Mail;

use App\Models\Team;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TeamParticipantAdded extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Team $team,
        public User $participant
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Vous avez été ajouté à l'équipe {$this->team->team_name}",
        );
    }

    /**
     * Get the message content definition.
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
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
