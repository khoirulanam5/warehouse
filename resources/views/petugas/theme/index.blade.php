<!DOCTYPE html>
<html lang="id">
@include('petugas.theme.header')

<body data-topbar="dark">
    <div id="layout-wrapper">
        @include('petugas.theme.navbar')
        @include('petugas.theme.sidebar')
        <div class="main-content">
            <div class="page-content">
                @yield('content')
            </div>
            @include('petugas.theme.footer')
        </div>
    </div>
</body>
