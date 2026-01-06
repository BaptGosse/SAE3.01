<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RaceType extends Model
{
    protected $table = 'vik_race_type';

    protected $primaryKey = 'race_id';

    protected $fillable = [
        'race_label',
    ];
}
