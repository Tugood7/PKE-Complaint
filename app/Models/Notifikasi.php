<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'related_id',
        'is_read',
        'is_alerted',
    ];

    // Hubungan ke user yang nerima notif
    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'user_id');
    }
}
