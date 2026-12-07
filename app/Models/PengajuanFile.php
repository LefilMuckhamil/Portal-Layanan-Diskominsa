<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanFile extends Model
{
    protected $table = 'pengajuan_files';

    protected $fillable = [
        'pengajuan_id',
        'path',
        'original_name',
        'mime_type',
        'size',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }
}
