<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Team Model
 *
 * Represents a team participating in a race. Teams are created by a captain (user)
 * and can have multiple participants. Teams must meet minimum participant requirements
 * and go through validation steps before race day (presence check, document verification,
 * payment verification, and bib distribution).
 *
 * @property int $team_id The unique identifier for the team
 * @property int $race_id The ID of the race this team is participating in
 * @property string $user_id The ID of the team captain/owner
 * @property string $team_name The name of the team
 * @property string|null $team_image Path to the team's image/logo
 * @property int|null $team_bib_number The bib/dossard number assigned to the team
 * @property float|null $team_is_paid Amount paid by the team
 * @property int|null $team_total_time Total race time in seconds
 * @property int|null $team_total_point Total points scored by the team
 * @property bool $team_presence_checked Whether the team's presence has been verified on race day
 * @property bool $team_documents_verified Whether the team's documents have been verified
 * @property bool $team_payment_verified Whether the team's payment has been verified
 * @property bool $team_bib_distributed Whether the bib/dossard has been distributed to the team
 */
class Team extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_team';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'team_id';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'race_id',
        'user_id',
        'team_name',
        'team_image',
        'team_bib_number',
        'team_is_paid',
        'team_total_time',
        'team_total_point',
        'team_presence_checked',
        'team_documents_verified',
        'team_payment_verified',
        'team_bib_distributed',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'team_is_paid' => 'decimal:2',
            'team_presence_checked' => 'boolean',
            'team_documents_verified' => 'boolean',
            'team_payment_verified' => 'boolean',
            'team_bib_distributed' => 'boolean',
        ];
    }

    /**
     * Get the race this team is participating in.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Race>
     */
    public function race(): BelongsTo
    {
        return $this->belongsTo(Race::class, 'race_id', 'race_id');
    }

    /**
     * Get the team captain (the user who created the team).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function captain(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get all participants (members) of the team.
     *
     * This defines a many-to-many relationship with User through the 'vik_participates_in' pivot table.
     * Participants are users who are part of this team for the race.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User>
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_participates_in', 'team_id', 'user_id');
    }

    /**
     * Alias for the participants relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User>
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'vik_participates_in', 'team_id', 'user_id');
    }

    /**
     * Get the team's total time formatted as a human-readable string.
     *
     * Accessor to format seconds into "HH h MM min SS s" format.
     * Returns "En attente" (Waiting) if time is not set yet.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function formattedTime(): Attribute
    {
        return Attribute::make(
            get: function () {
                $seconds = $this->team_total_time;

                if (is_null($seconds)) {
                    return 'En attente';
                }

                $hours = floor($seconds / 3600);
                $minutes = floor(($seconds % 3600) / 60);
                $secs = $seconds % 60;

                $result = '';
                if ($hours > 0) {
                    $result .= "{$hours} h ";
                }
                if ($minutes > 0 || $hours > 0) {
                    $result .= str_pad($minutes, 2, '0', STR_PAD_LEFT).' min ';
                }
                $result .= str_pad($secs, 2, '0', STR_PAD_LEFT).' s';

                return $result;
            },
        );
    }

    /**
     * Check if the team is fully validated for race day.
     *
     * A team is considered fully validated when all three validation steps are complete:
     * - Presence has been checked
     * - Documents have been verified
     * - Payment has been verified
     *
     * @return bool True if all validations are complete, false otherwise
     */
    public function isFullyValidated(): bool
    {
        return $this->team_presence_checked
            && $this->team_documents_verified
            && $this->team_payment_verified;
    }

    /**
     * Check if the bib/dossard can be distributed to this team.
     *
     * A bib can be distributed only when the team is fully validated
     * and the bib has not already been distributed.
     *
     * @return bool True if the bib can be distributed, false otherwise
     */
    public function canDistributeBib(): bool
    {
        return $this->isFullyValidated() && ! $this->team_bib_distributed;
    }

    /**
     * Check if the team has reached the minimum number of participants.
     *
     * A team is complete when it has at least the minimum number of participants
     * required by the race. This is used to determine if a team can participate.
     *
     * @return bool True if the team has enough participants, false otherwise
     */
    public function isComplete(): bool
    {
        $minParticipants = $this->race->race_min_participant ?? 1;

        return $this->participants()->count() >= $minParticipants;
    }

    /**
     * Check if registration for the raid has closed.
     *
     * Registration is considered closed when the raid's end inscription date
     * has passed (raid_end_insc is in the past).
     *
     * @return bool True if registration is closed, false otherwise
     */
    public function isRegistrationClosed(): bool
    {
        return $this->race->raid->raid_end_insc && now()->isAfter($this->race->raid->raid_end_insc);
    }

    /**
     * Check if the team is invalid (cannot participate).
     *
     * A team is invalid when registration has closed AND the team
     * is incomplete (doesn't have minimum participants). Invalid teams
     * cannot participate in the race.
     *
     * @return bool True if the team is invalid, false otherwise
     */
    public function isInvalid(): bool
    {
        return $this->isRegistrationClosed() && ! $this->isComplete();
    }

    /**
     * Get the user who owns this team (alias for captain relationship).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');

    }
}
