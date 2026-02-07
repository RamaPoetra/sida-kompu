<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <a href="{{ route('pegawai.dashboard') }}" class="brand-link">
    <div class="sidebar-brand">
            <img src="/assets/img/avatars/logo-bbws.png" alt="Logo BBWS">
            <div>
                <strong>SIDA-KOMPU</strong><br>
                <small>Sistem Dokumentasi Kegiatan</small>
            </div>
        </div>
    </a>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-2">

        <li class="menu-header">
            <span class="menu-header-text">Home</span>
        </li>

        <li class="menu-item {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
            <a href="{{ route('pegawai.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Kegiatan</span>
        </li>

        <li class="menu-item {{ request()->routeIs('pegawai.kegiatan.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-task"></i>
                <div>Rekap Kegiatan</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('pegawai.kegiatan.index') ? 'active' : '' }}">
                    <a href="{{ route('pegawai.kegiatan.index') }}" class="menu-link">
                        <div>Data Kegiatan</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('pegawai.kegiatan.create') ? 'active' : '' }}">
                    <a href="{{ route('pegawai.kegiatan.create') }}" class="menu-link">
                        <div>Tambah Kegiatan</div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>
