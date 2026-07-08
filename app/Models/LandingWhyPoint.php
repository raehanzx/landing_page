<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingWhyPoint extends Model
{
    protected $table = 'landing_why_points';

    protected $fillable = [
        'number',
        'title',
        'description',
        'sort_order',
    ];
}
