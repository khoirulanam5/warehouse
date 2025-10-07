@extends('admin.theme.index')
@push('styles')
    <!-- DataTables -->
    <link href="{{ asset('theme/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('theme/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('theme/libs/datatables.net-select-bs4/css//select.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="{{ asset('theme/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
@endpush
@section('title', 'History Transaksi')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">History Transaksi</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">History Transaksi</li>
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
                        {{-- <a href="{{ route('produk.create') }}" class="card-title btn btn-sm btn-dark mb-3">Tambah</a>
                        @if(session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif --}}
                        <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Petugas</th>
                                    <th>Nama Produk</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Jumlah Masuk</th>
                                    <th>Tanggal Keluar</th>
                                    <th>Jumlah Keluar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                {{-- Barang Masuk --}}
                                @foreach ($barangMasuk as $val)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $val->user->name ?? '-' }}</td>
                                        <td>{{ $val->produk->nama_produk ?? '-' }}</td>
                                        <td>{{ $val->tanggal_masuk }}</td>
                                        <td>{{ $val->jumlah_masuk }}</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                @endforeach
                                {{-- Barang Keluar --}}
                                @foreach ($barangKeluar as $val)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $val->user->name ?? '-' }}</td>
                                        <td>{{ $val->produk->nama_produk ?? '-' }}</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>{{ $val->tanggal_keluar }}</td>
                                        <td>{{ $val->jumlah_keluar }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->

    <!-- Required datatable js -->
    <script src="{{ asset('theme/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('theme/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <!-- Responsive examples -->
    <script src="{{ asset('theme/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('theme/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <!-- Datatable init js -->
    <script src="{{ asset('theme/js/pages/datatables.init.js') }}"></script>
@endsection
