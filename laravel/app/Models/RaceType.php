<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RaceType extends Model
{
    use HasFactory;

    protected $table = 'vik_race_type';

    protected $primaryKey = 'race_id';

    protected $fillable = [
        'race_label',
    ];
}
