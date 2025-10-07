<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6">
            <script>
                document.write(new Date().getFullYear())
            </script> © {{ config('app.name') }}.
        </div>
    </div>
</div>

 <!-- JAVASCRIPT -->
 <script src="{{ asset('theme/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
 <script src="{{ asset('theme/libs/metismenu/metisMenu.min.js') }}"></script>
 <script src="{{ asset('theme/libs/simplebar/simplebar.min.js') }}"></script>
 <script src="{{ asset('theme/libs/node-waves/waves.min.js') }}"></script>

 <script src="{{ asset('theme/js/pages/dashboard.init.js') }}"></script>

 <!-- App js -->
 <script src="{{ asset('theme/js/app.js') }}"></script>
 @stack('scripts')