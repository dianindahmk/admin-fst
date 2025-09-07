<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class MasaBakti extends Model
{
    protected $table = 'masa_bakti';

    protected $fillable = ['hmp_id', 'tahun_mulai', 'tahun_selesai', 'status'];

    public function hmp()
    {
        return $this->belongsTo(User::class, 'hmp_id');
    }
}
