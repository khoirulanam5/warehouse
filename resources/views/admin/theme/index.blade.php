<!DOCTYPE html>
<html lang="id">
@include('admin.theme.header')

<body data-topbar="dark">
    <div id="layout-wrapper">
        @include('admin.theme.navbar')
        @include('admin.theme.sidebar')
        <div class="main-content">
            <div class="page-content">
                @yield('content')
            </div>
            @include('admin.theme.footer')
        </div>
    </div>
</body>
