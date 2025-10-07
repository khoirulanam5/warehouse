<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- User details -->
        <div class="user-profile text-center mt-3">
            <div class="">
                <img src="{{ asset('theme/images/users/avatar-1.jpg') }}" alt=""
                    class="avatar-md rounded-circle">
            </div>
            <div class="mt-3">
                <h4 class="font-size-16 mb-1">{{ auth()->user()->name }}</h4>
                <span class="text-muted"><i class="ri-record-circle-line align-middle font-size-14 text-success"></i>
                    Online</span>
            </div>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title">Menu Utama</li>

                <li class="{{ request()->segment(2) == 'dashboard' ? 'mm-active' : '' }}">
                    <a href="{{ route('petugas.dashboard') }}"
                        class="waves-effect {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->segment(2) == 'barangMasuk' ? 'mm-active' : '' }}">
                    <a href="{{ route('barangMasuk.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'barangMasuk' ? 'active' : '' }}">
                        <i class="  ri-honour-line"></i>
                        <span>Barang Masuk</span>
                    </a>
                </li>
                
                <li class="{{ request()->segment(2) == 'barangKeluar' ? 'mm-active' : '' }}">
                    <a href="{{ route('barangKeluar.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'barangKeluar' ? 'active' : '' }}">
                        <i class="  ri-honour-line"></i>
                        <span>Barang Keluar</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
