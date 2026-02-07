<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
        <div class="sidebar-brand">
            <img src="/assets/img/avatars/logo-bbws.png" alt="Logo PUPR">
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

        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon bx bx-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="menu-header">
            <span class="menu-header-text">Master Data</span>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}">
            <a href="{{ route('admin.pegawai.index') }}" class="menu-link">
                <i class="menu-icon bx bx-user"></i>
                <span>Data Pegawai</span>
            </a>
        </li>

        <li class="menu-header">
            <span class="menu-header-text">Kegiatan</span>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
            <a href="{{ route('admin.kegiatan.index') }}" class="menu-link">
                <i class="menu-icon bx bx-task"></i>
                <span>Daftar Kegiatan</span>
            </a>
        </li>

        <li class="menu-header">
            <span class="menu-header-text">Laporan</span>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <a href="{{ route('admin.laporan.index') }}" class="menu-link">
                <i class="menu-icon bx bx-file"></i>
                <span>Laporan</span>
            </a>
        </li>

    </ul>
</aside>
