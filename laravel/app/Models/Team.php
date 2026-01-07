<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// AJOUT DE CET IMPORT POUR LE FORMATTEUR
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    use HasFactory;
    protected $table = 'vik_team';

    protected $primaryKey = 'team_id';

    public $timestamps = false; // Désactivé si tu ne gères pas created_at/updated_at

    protected $fillable = [
        'race_id',
        'user_id',
        'team_name',
        'team_image',
        'team_bib_number',
        'team_is_paid',
        'team_total_time',
        'team_total_point',
    ];

    protected function casts(): array
    {
        return [
            'team_is_paid' => 'decimal:2',
        ];
    }

    public function race(): BelongsTo
    {
        // On s'assure que la clé locale et la clé étrangère correspondent aux minuscules de la BDD
        return $this->belongsTo(Race::class, 'race_id', 'race_id');
    }

    public function captain(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function participants(): BelongsToMany
    {
        // Suppression de withTimestamps() car ils sont à null dans ta table pivot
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
                $seconds = $this->team_total_time; // Nom de colonne en minuscules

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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
