<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaAcaraDocumentation extends Model
{
    protected $fillable = ['berita_acara_id', 'image', 'caption'];

    public function beritaAcara()
    {
        return $this->belongsTo(BeritaAcara::class);
    }
}
