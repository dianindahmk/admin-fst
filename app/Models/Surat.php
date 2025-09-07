<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Surat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_surat',
        'data_pengajuan',
        'foto',
        'status',
        'nomor_surat',
        'file_pdf',
        'tanggal_ajuan',
    ];

    protected $casts = [
        'data_pengajuan' => 'array', 
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}