<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proker extends Model
{
    protected $table = 'prokers';

    protected $fillable = [
        'user_id',
        'masa_bakti_id',
        'nama_proker',
        'deskripsi',
        'target_capaian',
        'tanggal_mulai',
        'tanggal_selesai',
        'sumber_dana',
        'jumlah_mandiri',
        'jumlah_lembaga',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function pengajuanKegiatan()
    {
        return $this->hasMany(PengajuanKegiatan::class);
    }

    public function getJenisPengajuanAttribute()
    {
        return 'Proker';
    }

    public function getNamaProkerAttribute()
    {
        return $this->attributes['nama_proker'] ?? '-';
    }

    public function masaBakti()
    {
        return $this->belongsTo(\App\Models\MasaBakti::class, 'masa_bakti_id');
    }
}
