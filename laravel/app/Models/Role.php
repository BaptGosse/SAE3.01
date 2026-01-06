<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $table = 'vik_role';

    protected $primaryKey = 'role_id';

    protected $fillable = [
        'role_name',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_has', 'role_id', 'user_id')
            ->withTimestamps();
    }
}
