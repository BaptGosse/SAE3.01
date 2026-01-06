<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RacePricing extends Model
{
    protected $table = 'vik_race_pricing';
    protected $fillable = ['race_id', 'age_min', 'age_max', 'amount'];
}