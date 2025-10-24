<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // 🔹 Halaman utama (beranda)
    public function index()
    {
        return view('welcome'); // halaman utama (beranda desa)
    }

    // 🔹 Tampilkan semua struktur organisasi
    public function struktur()
    {
        $struktur = StrukturOrganisasi::orderBy('jabatan', 'asc')->get();
        return view('public.struktur', compact('struktur'));
    }

    // 🔹 Tampilkan detail struktur tertentu
    public function show($id)
    {
        $item = StrukturOrganisasi::findOrFail($id);
        return view('public.struktur-show', compact('item'));
    }

    // 🔹 Halaman kontak Balai Desa
    public function kontak()
    {
        return view('public.kontak');
    }
}
