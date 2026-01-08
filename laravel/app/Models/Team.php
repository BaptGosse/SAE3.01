<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    use HasFactory;

    protected $table = 'vik_team';

    protected $primaryKey = 'team_id';

    public $timestamps = false;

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

    public function race(): BelongsTo
    {
        return $this->belongsTo(Race::class, 'race_id', 'race_id');
    }

    public function captain(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_participates_in', 'team_id', 'user_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'vik_participates_in', 'team_id', 'user_id');
    }

    /**
     * Accesseur pour formater les secondes en HH h MM min SS s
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
     * Vérifier si l'équipe est entièrement validée (jour J)
     */
    public function isFullyValidated(): bool
    {
        return $this->team_presence_checked
            && $this->team_documents_verified
            && $this->team_payment_verified;
    }

    /**
     * Vérifier si le dossard peut être distribué
     */
    public function canDistributeBib(): bool
    {
        return $this->isFullyValidated() && ! $this->team_bib_distributed;
    }

    /**
     * Vérifier si l'équipe est complète (nombre minimal de participants atteint)
     */
    public function isComplete(): bool
    {
        $minParticipants = $this->race->race_min_participant ?? 1;

        return $this->participants()->count() >= $minParticipants;
    }

    /**
     * Vérifier si les inscriptions du raid sont closes
     */
    public function isRegistrationClosed(): bool
    {
        return $this->race->raid->raid_end_insc && now()->isAfter($this->race->raid->raid_end_insc);
    }

    /**
     * Vérifier si l'équipe est invalide (inscriptions closes ET équipe incomplète)
     */
    public function isInvalid(): bool
    {
        return $this->isRegistrationClosed() && ! $this->isComplete();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');

    }
}
