<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingProgram extends Model
{
    protected $table = 'landing_programs';

    protected $fillable = [
        'icon',
        'title',
        'description',
        'sort_order',
    ];
}
