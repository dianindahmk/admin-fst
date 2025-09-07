<?php

namespace App\Http\Controllers\Admin\Fakultas;

use Illuminate\Http\Request;
use App\Models\Proker;
use App\Http\Controllers\Controller;

class AdminFakultasProposalController extends Controller
{
    public function index()
    {
        $prokers = Proker::where('status', 'diajukan')->get();
        return view('admin.fakultas.hmp.index', compact('prokers'));
    }
}
