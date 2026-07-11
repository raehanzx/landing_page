<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingGalleryPhoto extends Model
{
    protected $table = 'landing_gallery_photos';

    protected $fillable = [
        'image_path',
        'caption',
        'sort_order',
    ];
}
