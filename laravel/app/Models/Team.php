<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $table = 'vik_team';

    protected $primaryKey = 'team_id';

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
        return $this->belongsTo(Race::class, 'race_id', 'race_id');
    }

    public function captain(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_participates_in', 'team_id', 'user_id')
            ->withTimestamps();
    }
}
