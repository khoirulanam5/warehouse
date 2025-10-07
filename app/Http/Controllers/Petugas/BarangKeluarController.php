<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarangKeluar;
use App\Models\Produk;

class BarangKeluarController extends Controller
{
    private function GenerateId() 
    {
        $lastBarangKeluar = BarangKeluar::orderBy('id_keluar', 'desc')->first();
        $number = $lastBarangKeluar ? intval(substr($lastBarangKeluar->id_keluar, 6)) + 1 : 1;
        return 'BRGOUT' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $barangKeluar = BarangKeluar::with(['user', 'produk'])->orderBy('id_keluar', 'desc')->get();
        return view('petugas.barangKeluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        $produk = Produk::pluck('nama_produk', 'id_produk');
        return view('petugas.barangKeluar.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required',
            'tanggal_keluar' => 'required|date',
            'jumlah_keluar' => 'required|integer|min:1'
        ]);

        // Cek stok produk
        $produk = Produk::find($request->id_produk);
        if ($produk->stok < $request->jumlah_keluar) {
            return redirect()->back()->withErrors(['jumlah_keluar' => 'Stok tidak mencukupi'])->withInput();
        }

        BarangKeluar::create([
            'id_keluar' => $this->GenerateId(),
            'id_user' => auth()->user()->id_user,
            'id_produk' => $request->id_produk,
            'tanggal_keluar' => $request->tanggal_keluar,
            'jumlah_keluar' => $request->jumlah_keluar
        ]);

        // Update stok produk
        $produk->stok -= $request->jumlah_keluar;
        $produk->save();

        return redirect()->route('barangKeluar.index')->with('status', 'Data barang keluar berhasil ditambahkan');
    }

    public function edit(BarangKeluar $barangKeluar)
    {
        $produk = Produk::pluck('nama_produk', 'id_produk');
        return view('petugas.barangKeluar.edit', compact('barangKeluar', 'produk'));
    }

    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $request->validate([
            'id_produk' => 'required',
            'tanggal_keluar' => 'required|date',
            'jumlah_keluar' => 'required|integer|min:1'
        ]);

        // Cek stok produk
        $produk = Produk::find($request->id_produk);
        $stokAkhir = $produk->stok + $barangKeluar->jumlah_keluar - $request->jumlah_keluar;
        if ($stokAkhir < 0) {
            return redirect()->back()->withErrors(['jumlah_keluar' => 'Stok tidak mencukupi'])->withInput();
        }

        // Update data barang keluar
        $barangKeluar->update([
            'id_produk' => $request->id_produk,
            'tanggal_keluar' => $request->tanggal_keluar,
            'jumlah_keluar' => $request->jumlah_keluar
        ]);

        // Update stok produk
        $produk->stok = $stokAkhir;
        $produk->save();

        return redirect()->route('barangKeluar.index')->with('status', 'Data barang keluar berhasil diupdate');
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        // Update stok produk sebelum menghapus
        $produk = Produk::find($barangKeluar->id_produk);
        $produk->stok += $barangKeluar->jumlah_keluar;
        $produk->save();

        $barangKeluar->delete();
        return redirect()->route('barangKeluar.index')->with('status', 'Data barang keluar berhasil dihapus');
    }
}
