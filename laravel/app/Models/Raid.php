<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Raid extends Model
{
    protected $table = 'vik_raid';
    protected $primaryKey = 'raid_id';

    protected $fillable = [
        'raid_name',
    ];
}