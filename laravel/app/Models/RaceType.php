<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Race Type Model
 *
 * Represents a type or category of race (e.g., Marathon, Trail Running, Cycling, etc.).
 * Race types define the general classification of sporting events.
 *
 * @property int $race_id The unique identifier for the race type
 * @property string $race_label The label/name of the race type (e.g., 'Marathon', 'Trail')
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the race type was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the race type was last updated
 */
class RaceType extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_race_type';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'race_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'race_label',
    ];
}
