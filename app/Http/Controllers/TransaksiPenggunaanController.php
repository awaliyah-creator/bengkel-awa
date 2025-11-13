<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenggunaan;
use App\Models\TransaksiDetail;
use App\Models\Alat;
use Illuminate\Http\Request;

class TransaksiPenggunaanController extends Controller
{
    public function index()
    {
        $transaksi = TransaksiPenggunaan::with('user', 'detail.alat')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $alat = Alat::all();
        return view('transaksi.create', compact('alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:transaksi_penggunaan,kode_transaksi',
            'tanggal' => 'required|date',
            'alat_id.*' => 'required|exists:alat,id',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        $transaksi = TransaksiPenggunaan::create([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal' => $request->tanggal,
            'user_id' => auth()->id(),
            'keterangan' => $request->keterangan,
        ]);

        foreach ($request->alat_id as $index => $alatId) {
            TransaksiDetail::create([
                'transaksi_penggunaan_id' => $transaksi->id,
                'alat_id' => $alatId,
                'jumlah' => $request->jumlah[$index],
            ]);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(TransaksiPenggunaan $transaksi)
    {
        $transaksi->load('user', 'detail.alat');
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(TransaksiPenggunaan $transaksi)
    {
        $alat = Alat::all();
        $transaksi->load('detail.alat');
        return view('transaksi.edit', compact('transaksi', 'alat'));
    }

    public function update(Request $request, TransaksiPenggunaan $transaksi)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:transaksi_penggunaan,kode_transaksi,' . $transaksi->id,
            'tanggal' => 'required|date',
            'alat_id.*' => 'required|exists:alat,id',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        $transaksi->update([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        $transaksi->detail()->delete();

        foreach ($request->alat_id as $index => $alatId) {
            TransaksiDetail::create([
                'transaksi_penggunaan_id' => $transaksi->id,
                'alat_id' => $alatId,
                'jumlah' => $request->jumlah[$index],
            ]);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(TransaksiPenggunaan $transaksi)
    {
        $transaksi->detail()->delete();
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
