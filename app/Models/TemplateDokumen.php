<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateDokumen extends Model
{
    protected $fillable = [
        'jenis',
        'nama_file',
        'path',
    ];
}
