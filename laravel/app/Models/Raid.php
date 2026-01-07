<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Raid extends Model
{
    use HasFactory;

    protected $table = 'vik_raid';

    protected $primaryKey = 'raid_id';

    protected $fillable = [
        'user_id',
        'club_id',
        'raid_name',
        'raid_start_insc',
        'raid_end_insc',
        'raid_start',
        'raid_end',
        'raid_contact_info',
        'raid_website',
        'raid_address',
        'raid_image',
    ];

    protected function casts(): array
    {
        return [
            'raid_start_insc' => 'datetime',
            'raid_end_insc' => 'datetime',
            'raid_start' => 'datetime',
            'raid_end' => 'datetime',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'club_id', 'club_id');
    }

    public function races(): HasMany
    {
        return $this->hasMany(Race::class, 'raid_id', 'raid_id');
    }
}
