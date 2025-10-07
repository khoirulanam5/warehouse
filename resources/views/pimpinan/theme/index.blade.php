<!DOCTYPE html>
<html lang="id">
@include('pimpinan.theme.header')

<body data-topbar="dark">
    <div id="layout-wrapper">
        @include('pimpinan.theme.navbar')
        @include('pimpinan.theme.sidebar')
        <div class="main-content">
            <div class="page-content">
                @yield('content')
            </div>
            @include('pimpinan.theme.footer')
        </div>
    </div>
</body>
