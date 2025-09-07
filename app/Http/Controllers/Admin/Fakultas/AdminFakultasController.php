<?php

namespace App\Http\Controllers\Admin\Fakultas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminFakultasController extends Controller
{
    public function anggaran()
    {
        return view('admin.fakultas.anggaran.index');
    }

    public function pengumuman()
    {
        $pengumuman = \DB::table('pengumuman')->orderByDesc('created_at')->get();
        return view('admin.fakultas.pengumuman.index', compact('pengumuman'));
    }
}
