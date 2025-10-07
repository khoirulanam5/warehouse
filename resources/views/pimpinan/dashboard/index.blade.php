@extends('pimpinan.theme.index')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    {{-- Baris Atas: 4 Card --}}
    <div class="row">
        {{-- Total Kategori --}}
        <div class="col-md-3 mb-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Kategori</h5>
                    <h3 class="fw-bold">{{ $totalKategori }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Produk --}}
        <div class="col-md-3 mb-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <h3 class="fw-bold">{{ $totalProduk }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Barang Masuk --}}
        <div class="col-md-3 mb-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Barang Masuk</h5>
                    <h3 class="fw-bold">{{ $totalBarangMasuk }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Barang Keluar --}}
        <div class="col-md-3 mb-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Barang Keluar</h5>
                    <h3 class="fw-bold">{{ $totalBarangKeluar }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Besar: Gambar Custom --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4 class="font-size-16 mb-1">Selamat Datang, {{ auth()->user()->username }} di Sistem Warehouse Inventory</h4>
                    <h4 class="font-size-16 mb-1">Anda bisa melakukan pekerjaan sesuai jabatan anda</h4>
                    <img src="{{ asset('theme/images/logo.png') }}" alt="Dashboard Banner" class="img-fluid rounded" width="400">
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
