<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

class PublikDashboardController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::where('status', 'tampil')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.publik', compact('pengumuman'));
    }
    public function detail($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        return view('dashboard.pengumuman_detail', compact('pengumuman'));
    }
    public function list()
    {
        $pengumuman = Pengumuman::where('status', 'tampil')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.pengumuman_list', compact('pengumuman'));
    }
    public function publik()
    {
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->take(5)->get();
        return view('dashboard.publik', compact('pengumuman'));
    }
}
