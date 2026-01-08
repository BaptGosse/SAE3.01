<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Race extends Model
{
    use HasFactory;

    protected $table = 'vik_race';

    protected $primaryKey = 'race_id';

    protected $fillable = [
        'raid_id',
        'race_id_vik_allocate',
        'user_id',
        'race_name',
        'race_type',
        'race_start',
        'race_end',
        'race_min_participant',
        'race_max_participant',
        'race_difficulty',
        'race_licprice',
        'race_address',
        'race_puce',
        'race_min_age',
        'race_limit_age',
        'race_major_age',
        'race_price_minor',   
        'race_price_adult',
        'race_min_team',
        'race_max_team',
        'race_max_participant_team',
        'race_meal_price',
        'race_id_vik_allocate'
    ];

    protected function casts(): array
    {
        return [
            'race_start' => 'datetime',
            'race_end' => 'datetime',
            'race_puce' => 'boolean',
            'race_licprice' => 'decimal:2',
            'race_meal_price' => 'decimal:2',
            'race_requires_chip' => 'boolean',
            'race_start_at' => 'datetime',
            'race_end_at' => 'datetime',
        ];
    }

    public function raid(): BelongsTo
    {
        return $this->belongsTo(Raid::class, 'raid_id', 'raid_id');
    }

    public function raceType(): BelongsTo
    {
        return $this->belongsTo(RaceType::class, 'race_id_vik_allocate', 'race_id');
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'race_id', 'race_id');
    }

    public function priceCategories(): HasMany
    {
        return $this->hasMany(PriceCategorie::class, 'race_id', 'race_id');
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
