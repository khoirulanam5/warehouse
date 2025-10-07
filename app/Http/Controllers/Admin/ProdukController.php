<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukController extends Controller
{
    private function GenerateId() 
    {
        $lastProduk = Produk::orderBy('id_produk', 'desc')->first();
        $number = $lastProduk ? intval(substr($lastProduk->id_produk, 3)) + 1 : 1;
        return 'PRD' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::with(['kategori'])->orderBy('id_produk', 'desc')->get();
        return view('admin.produk.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::pluck('nama_kategori', 'id_kategori');
        return view('admin.produk.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'kode_produk' => 'required|unique:produk,kode_produk',
            'nama_produk' => 'required|unique:produk,nama_produk',
            'stok' => 'required|integer|min:0'
        ]);

        Produk::create([
            'id_produk' => $this->GenerateId(),
            'id_kategori' => $request->id_kategori,
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'stok' => $request->stok
        ]);

        return redirect()->route('produk.index')->with('status', 'Data produk berhasil ditambahkan');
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
    public function edit(Produk $produk)
    {
        $kategori = Kategori::pluck('nama_kategori', 'id_kategori');
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'id_kategori' => 'required',
            'kode_produk' => 'required|unique:produk,kode_produk,' . $produk->id_produk . ',id_produk',
            'nama_produk' => 'required|unique:produk,nama_produk,' . $produk->id_produk . ',id_produk',
            'stok' => 'required|integer|min:0'
        ]);

        $produk->update([
            'id_kategori' => $request->id_kategori,
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'stok' => $request->stok
        ]);

        return redirect()->route('produk.index')->with('status', 'Data produk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('status', 'Data produk berhasil dihapus');
    }
}
