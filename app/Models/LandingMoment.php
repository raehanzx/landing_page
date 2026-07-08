<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingMoment extends Model
{
    protected $table = 'landing_moments';

    protected $fillable = [
        'caption',
        'art_type',
        'sort_order',
    ];
}
