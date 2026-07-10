<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggaranHmp extends Model
{
    protected $table = 'anggaran_hmps';

    protected $fillable = [
        'hmp',
        'masa_bakti',
        'limit_dana',
    ];

    protected $casts = [
        'limit_dana' => 'integer',
    ];

    public function hmp()
    {
        return $this->belongsTo(User::class, 'hmp_id');
    }

    public function masaBakti()
    {
        return $this->belongsTo(MasaBakti::class, 'masa_bakti_id');
    }
}
