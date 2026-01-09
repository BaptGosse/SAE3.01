<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Raid Model
 *
 * Represents a sporting event raid, which is a collection of multiple races held at the same
 * location and time. Raids are organized by raid organizers (often associated with a club)
 * and have registration periods and event dates. A raid can contain multiple individual races.
 *
 * @property int $raid_id The unique identifier for the raid
 * @property string $user_id The ID of the user organizing this raid
 * @property int|null $club_id The ID of the club organizing this raid (optional)
 * @property string $raid_name The name of the raid event
 * @property \Illuminate\Support\Carbon|null $raid_start_insc Start date/time for participant registration
 * @property \Illuminate\Support\Carbon|null $raid_end_insc End date/time for participant registration
 * @property \Illuminate\Support\Carbon|null $raid_start Start date/time of the raid event
 * @property \Illuminate\Support\Carbon|null $raid_end End date/time of the raid event
 * @property string|null $raid_address The location/address where the raid takes place
 * @property string|null $raid_image Path to the raid's promotional image
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the raid was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the raid was last updated
 */
class Raid extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_raid';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'raid_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'club_id',
        'raid_name',
        'raid_start_insc',
        'raid_end_insc',
        'raid_start',
        'raid_end',
        'raid_address',
        'raid_image',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'raid_start_insc' => 'datetime',
            'raid_end_insc' => 'datetime',
            'raid_start' => 'datetime',
            'raid_end' => 'datetime',
        ];
    }

    /**
     * Get the user who organizes this raid.
     *
     * The organizer is typically a user with the raid organizer role.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the club organizing this raid.
     *
     * A raid can optionally be organized by a sports club.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Club>
     */
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'club_id', 'club_id');
    }

    /**
     * Get all races that are part of this raid.
     *
     * A raid can contain multiple individual races (e.g., 5K, 10K, Marathon).
     * Each race has its own rules, participants, and pricing.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Race>
     */
    public function races(): HasMany
    {
        return $this->hasMany(Race::class, 'raid_id', 'raid_id');
    }
}
