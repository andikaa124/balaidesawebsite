<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class PendudukController extends Controller
{
    public function index()
    {
        $penduduk = Penduduk::all();
        return view('admin.penduduk.index', compact('penduduk'));
    }

    public function create()
    {
        return view('admin.penduduk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|unique:penduduk',
            'jenis_kelamin' => 'required|string',
        ]);

        Penduduk::create($request->all());

        return redirect()->route('admin.penduduk.index')->with('success', 'Penduduk berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        Penduduk::destroy($id);
        return redirect()->route('admin.penduduk.index')->with('success', 'Penduduk berhasil dihapus!');
    }
}
