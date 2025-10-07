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
                    <a href="{{ route('admin.dashboard') }}"
                        class="waves-effect {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->segment(2) == 'user' ? 'mm-active' : '' }}">
                    <a href="{{ route('user.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'user' ? 'active' : '' }}">
                        <i class="ri-user-line"></i>
                        <span>User</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'kategori' ? 'mm-active' : '' }}">
                    <a href="{{ route('kategori.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'kategori' ? 'active' : '' }}">
                        <i class=" ri-bar-chart-horizontal-fill"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'produk' ? 'mm-active' : '' }}">
                    <a href="{{ route('produk.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'produk' ? 'active' : '' }}">
                        <i class="  ri-honour-line"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'transaksi' ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.transaksi.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'transaksi' ? 'active' : '' }}">
                        <i class="  ri-honour-line"></i>
                        <span>Transaksi</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
