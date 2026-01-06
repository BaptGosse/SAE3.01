<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceCategorie extends Model
{
    protected $table = 'vik_price_categorie';

    protected $primaryKey = 'pric_id';

    protected $fillable = [
        'race_id',
        'pric_amount',
        'pric_min_age',
        'pric_max_age',
    ];

    public function race(): BelongsTo
    {
        return $this->belongsTo(Race::class, 'race_id', 'race_id');
    }
}
