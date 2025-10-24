<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerangkatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $perangkat = Perangkat::query()
            ->when($search, fn($q) => $q->where('nama', 'like', "%$search%"))
            ->latest()
            ->paginate(10);

        return view('admin.perangkat.index', compact('perangkat', 'search'));
    }

    public function create()
    {
        return view('admin.perangkat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('perangkat', 'public');
        }

        Perangkat::create($validated);

        return redirect()->route('admin.perangkat.index')->with('success', 'Perangkat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $perangkat = Perangkat::findOrFail($id);
        return view('admin.perangkat.edit', compact('perangkat'));
    }

    public function update(Request $request, $id)
    {
        $perangkat = Perangkat::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($perangkat->foto) {
                Storage::disk('public')->delete($perangkat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('perangkat', 'public');
        }

        $perangkat->update($validated);

        return redirect()->route('admin.perangkat.index')->with('success', 'Perangkat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $perangkat = Perangkat::findOrFail($id);
        if ($perangkat->foto) {
            Storage::disk('public')->delete($perangkat->foto);
        }
        $perangkat->delete();

        return redirect()->route('admin.perangkat.index')->with('success', 'Perangkat berhasil dihapus.');
    }
}
