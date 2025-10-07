@extends('petugas.theme.index')
@section('title', 'Edit Barang Masuk')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Barang Masuk</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('barangMasuk.index') }}">Data Barang Masuk</a></li>
                        <li class="breadcrumb-item active">Edit Barang Masuk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('barangMasuk.update', $barangMasuk->id_masuk) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Produk</label>
                                <div class="col-sm-10">
                                <select name="id_produk" class="form-control" value="{{ old('id_produk', $barangMasuk->id_produk) }}" required>
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach ($produk as $id => $nama)
                                        <option value="{{ $id }}" {{ old('id_produk', $barangMasuk->id_produk) == $id ? 'selected' : '' }}>{{ $nama }}</option>
                                    @endforeach
                                </select>
                                </div>
                            @error('id_produk')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Tanggal Masuk</label>
                            <div class="col-sm-10">
                                <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $barangMasuk->tanggal_masuk) }}" required>
                                @error('tanggal_masuk')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Jumlah</label>
                            <div class="col-sm-10">
                                <input type="number" name="jumlah_masuk" class="form-control" value="{{ old('jumlah_masuk', $barangMasuk->jumlah_masuk) }}" required>
                                @error('jumlah_masuk')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="mt-3">
                                <button type="submit" class="btn btn-dark">Update</button>
                                <a href="{{ route('barangMasuk.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>        
    <!-- end row -->
</div> <!-- container-fluid -->
@endsection
