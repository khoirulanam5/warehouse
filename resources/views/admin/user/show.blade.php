{{-- filepath: c:\laragon\www\inventaris\resources\views\admin\profile\index.blade.php --}}
@extends('admin.theme.index')
@section('title', 'Profile')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Profile</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Data Profile</h5>
                    <table class="table">
                        <tr>
                            <th>ID User</th>
                            <td>{{ auth()->user()->id_user }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ auth()->user()->name }}</td>
                        </tr>
                        <tr>
                            <th>Username</th>
                            <td>{{ auth()->user()->username }}</td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td>{{ auth()->user()->role }}</td>
                        </tr>
                    </table>
                    <div class="row mb-3">
                        <div class="mt-3">
                            <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
</div> <!-- container-fluid -->
@endsection