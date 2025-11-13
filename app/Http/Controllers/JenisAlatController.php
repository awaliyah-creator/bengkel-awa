<?php

namespace App\Http\Controllers;

use App\Models\JenisAlat;
use Illuminate\Http\Request;

class JenisAlatController extends Controller
{
    public function index()
    {
        $jenis = JenisAlat::all();
        return view('jenis.index', compact('jenis'));
    }

    public function create()
    {
        return view('jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:100',
        ]);

        JenisAlat::create([
            'nama_jenis' => $request->nama_jenis,
        ]);

        return redirect()->route('jenis.index')->with('success', 'Jenis alat berhasil ditambahkan.');
    }

    public function show(JenisAlat $jenis)
    {
        return view('jenis.show', compact('jenis'));
    }

    public function edit(JenisAlat $jenis)
    {
        return view('jenis.edit', compact('jenis'));
    }

    public function update(Request $request, JenisAlat $jenis)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:100',
        ]);

        $jenis->update([
            'nama_jenis' => $request->nama_jenis,
        ]);

        return redirect()->route('jenis.index')->with('success', 'Jenis alat berhasil diperbarui.');
    }

    public function destroy(JenisAlat $jenis)
    {
        $jenis->delete();
        return redirect()->route('jenis.index')->with('success', 'Jenis alat berhasil dihapus.');
    }
}
