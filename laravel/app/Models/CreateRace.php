<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreateRace extends Model
{
    protected $table = 'vik_race';
    protected $primaryKey = 'race_id';

    protected $fillable = [  
        'race_name',
        'user_id',
        'race_id',
        'race_difficulty',
        'race_label',
        'race_puce',
        'race_min_age',
        'race_limit_age',
        'race_start',
        'race_end',
        'race_min_participant',
        'race_max_participant',
        'race_licprice',
        'race_min_team',
        'race_max_team',
        'race_major_age',
        'race_meal_price',
        'race_max_participant_team'
      ];

    protected function casts(): array {
        return [
            'race_start_at' => 'datetime',
            'race_end_at' => 'datetime',
            'race_requires_chip' => 'boolean',
        ];
    }

    public static function getDifficulties(): array {
        return ['Facile', 'Moyen', 'Difficile', 'Expert', 'Élevé'];
    }

    public function responsible(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function pricings(): HasMany {
        return $this->hasMany(RacePricing::class, 'race_id', 'race_id');
    }
}