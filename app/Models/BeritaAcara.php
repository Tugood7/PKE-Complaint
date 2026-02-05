<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BeritaAcara extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'report_id',
        'ba_code',
        'status',
        'description',
        'completion_date',
        'technician_id',
        'image',
        'equipment_name',
        'work_type',
        'replaced_parts',
        'faculty_unit',
        'manual_report_code', // [BARU] Kolom kode laporan manual
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'report_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(Pegawai::class, 'technician_id');
    }

    public function documentations()
    {
        return $this->hasMany(BeritaAcaraDocumentation::class);
    }
}
