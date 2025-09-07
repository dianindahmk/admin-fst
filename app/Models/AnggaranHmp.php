<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggaranHmp extends Model
{
    protected $fillable = ['hmp_id', 'masa_bakti_id', 'limit_dana'];

    public function hmp()
    {
        return $this->belongsTo(User::class, 'hmp_id');
    }

    public function masaBakti()
    {
        return $this->belongsTo(MasaBakti::class, 'masa_bakti_id');
    }
}
