<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanKegiatan extends Model
{
    protected $table = 'pengajuan_kegiatan';

    protected $fillable = [
        'user_id',
        'proker_id',
        'jenis',
        'status',
        'file',
        'nama_file',
    ];

    protected $with = ['proker'];

    public function getJenisPengajuanAttribute()
    {
        return $this->jenis ?? 'Kegiatan';
    }

    public function getNamaProkerAttribute()
    {
        if ($this->relationLoaded('proker') && $this->proker) {
            return $this->proker->nama_proker;
        }
        if (isset($this->attributes['nama_proker'])) {
            return $this->attributes['nama_proker'];
        }
        return '-';
    }

    public function proker()
    {
        return $this->belongsTo(\App\Models\Proker::class, 'proker_id');
    }

    public function masaBakti()
    {
        return $this->belongsTo(MasaBakti::class, 'masa_bakti_id');
    }
    
    public function hmp()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
