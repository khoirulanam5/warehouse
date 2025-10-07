<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

class DashboardController extends Controller
{
    public function index() {
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();
        $totalBarangMasuk = BarangMasuk::count();
        $totalBarangKeluar = BarangKeluar::count();

        return view('pimpinan.dashboard.index', compact('totalKategori', 'totalProduk', 'totalBarangMasuk', 'totalBarangKeluar'));
    }
}
