<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\Produk;

class BarangMasukController extends Controller
{
    private function GenerateId() 
    {
        $lastBarangMasuk = BarangMasuk::orderBy('id_masuk', 'desc')->first();
        $number = $lastBarangMasuk ? intval(substr($lastBarangMasuk->id_masuk, 6)) + 1 : 1;
        return 'BRGIN' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangMasuk = BarangMasuk::with(['user', 'produk'])->orderBy('id_masuk', 'desc')->get();
        return view('petugas.barangMasuk.index', compact('barangMasuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = Produk::pluck('nama_produk', 'id_produk');
        return view('petugas.barangMasuk.create', compact('produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required',
            'tanggal_masuk' => 'required|date',
            'jumlah_masuk' => 'required|integer|min:1'
        ]);

        BarangMasuk::create([
            'id_masuk' => $this->GenerateId(),
            'id_user' => auth()->user()->id_user,
            'id_produk' => $request->id_produk,
            'tanggal_masuk' => $request->tanggal_masuk,
            'jumlah_masuk' => $request->jumlah_masuk
        ]);

        // Update stok produk
        $produk = Produk::find($request->id_produk);
        $produk->stok += $request->jumlah_masuk;
        $produk->save();

        return redirect()->route('barangMasuk.index')->with('status', 'Data barang masuk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        $produk = Produk::pluck('nama_produk', 'id_produk');
        return view('petugas.barangMasuk.edit', compact('barangMasuk', 'produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $request->validate([
            'id_produk' => 'required',
            'tanggal_masuk' => 'required|date',
            'jumlah_masuk' => 'required|integer|min:1'
        ]);

        // Ambil produk terkait
        $produk = Produk::find($barangMasuk->id_produk);

        // Kembalikan stok lama terlebih dahulu
        $produk->stok -= $barangMasuk->jumlah_masuk;

        // Update data barang masuk
        $barangMasuk->update([
            'id_produk' => $request->id_produk,
            'tanggal_masuk' => $request->tanggal_masuk,
            'jumlah_masuk' => $request->jumlah_masuk
        ]);

        // Tambahkan stok baru
        $produk->stok += $request->jumlah_masuk;
        $produk->save();

        return redirect()->route('barangMasuk.index')->with('status', 'Data barang masuk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        $barangMasuk->delete();

        // Update stok produk
        $produk = Produk::find($barangMasuk->id_produk);
        $produk->stok -= $barangMasuk->jumlah_masuk;
        $produk->save();

        return redirect()->route('barangMasuk.index')->with('status', 'Data barang masuk berhasil dihapus');
    }
}
