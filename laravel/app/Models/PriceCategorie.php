<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Price Category Model
 *
 * Represents a pricing tier for a race based on participant age.
 * Each race can have multiple price categories to apply different fees
 * based on age ranges (e.g., children, adults, seniors).
 *
 * @property int $pric_id The unique identifier for the price category
 * @property int $race_id The ID of the race this price category belongs to
 * @property float $pric_amount The price amount for this category
 * @property int|null $pric_min_age The minimum age for this price category (inclusive)
 * @property int|null $pric_max_age The maximum age for this price category (inclusive)
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the category was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the category was last updated
 */
class PriceCategorie extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_price_categorie';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'pric_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'race_id',
        'pric_amount',
        'pric_min_age',
        'pric_max_age',
    ];

    /**
     * Get the race that this price category belongs to.
     *
     * Each price category is associated with a specific race and defines
     * the pricing structure based on participant age ranges.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Race>
     */
    public function race(): BelongsTo
    {
        return $this->belongsTo(Race::class, 'race_id', 'race_id');
    }
}
