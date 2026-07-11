<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruProfile extends Model
{
    protected $table = 'guru_profiles';

    protected $fillable = [
        'user_id',
        'alamat',
        'no_ktp',
        'lulusan',
        'tanggal_lahir',
        'ktp_path',
        'ijazah_path',
        'keahlian',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
