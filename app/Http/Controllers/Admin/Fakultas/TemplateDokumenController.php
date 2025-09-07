<?php

namespace App\Http\Controllers\Admin\Fakultas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemplateDokumen;

class TemplateDokumenController extends Controller
{
    public function index()
    {
        $templates = TemplateDokumen::latest()->get();
        return view('admin.fakultas.hmp.template', compact('templates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required',
            'file' => 'required|file|mimes:doc,docx,pdf|max:2048',
        ]);

        $file = $request->file('file');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = $file->storeAs('templates', $filename, 'public');

        TemplateDokumen::create([
            'jenis' => $request->jenis,
            'nama_file' => $filename,
            'path' => $path,
        ]);

        return redirect()->route('admin.fakultas.hmp.template')->with('success', 'Template berhasil diupload!');
    }
    
    public function ganti(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:doc,docx,pdf|max:2048',
        ]);
        $tpl = TemplateDokumen::findOrFail($id);
        $file = $request->file('file');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = $file->storeAs('templates', $filename, 'public');
        if ($tpl->path && \Storage::disk('public')->exists($tpl->path)) {
            \Storage::disk('public')->delete($tpl->path);
        }
        $tpl->update([
            'nama_file' => $filename,
            'path' => $path,
        ]);
        return redirect()->route('admin.fakultas.hmp.template')->with('success', 'Template berhasil diganti!');
    }
    
    public function download($id)
    {
        $template = TemplateDokumen::findOrFail($id);
        return response()->download(storage_path('app/public/'.$template->path), $template->nama_file);
    }
}
