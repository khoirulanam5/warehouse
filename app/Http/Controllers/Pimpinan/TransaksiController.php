<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\User;

class TransaksiController extends Controller
{
    public function index() 
    {
        $barangMasuk = BarangMasuk::with(['produk', 'user'])->orderBy('tanggal_masuk', 'desc')->get();
        $barangKeluar = BarangKeluar::with(['produk', 'user'])->orderBy('tanggal_keluar', 'desc')->get();

        return view('pimpinan.transaksi.index', compact('barangMasuk', 'barangKeluar'));
    }

    public function print() 
    {
        $barangMasuk = BarangMasuk::with(['produk', 'user'])->orderBy('tanggal_masuk', 'desc')->get();
        $barangKeluar = BarangKeluar::with(['produk', 'user'])->orderBy('tanggal_keluar', 'desc')->get();

        return view('pimpinan.transaksi.print', compact('barangMasuk', 'barangKeluar'));
    }
}
