<!-- Pengaturan Data -->
<div class="col-12 col-lg">
    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
        <div class="avatar avatar-sm flex-shrink-0 me-2">
            <span class="avatar-initial rounded bg-label-primary">
                <i class="ri-layout-grid-line"></i>
            </span>
        </div>
        <span class="ps-1">Pengaturan Data</span>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('user.index') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                <span data-i18n="Pricing">Kelola User</span>
            </a>
        </li>
    </ul>
</div>

<!-- Data Informasi -->
<div class="col-12 col-lg">
    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
        <div class="avatar avatar-sm flex-shrink-0 me-2">
            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
        </div>
        <span class="ps-1">Data Informasi</span>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('tim-kerja.index') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kelola Tim Kerja
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('jabatan.index') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Jabatan Pegawai
            </a>
        </li>
    </ul>
</div>

<!-- Kelola Laporan -->
<div class="col-12 col-lg">
    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
        <div class="avatar avatar-sm flex-shrink-0 me-2">
            <span class="avatar-initial rounded bg-label-primary"><i class="ri-image-fill"></i></span>
        </div>
        <span class="ps-1">Kelola Laporan</span>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('log-harian.index') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Harian Pegawai
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('laporan-bulanan.index') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Laporan Bulanan Supervisor
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('kehadiran.indexspv') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kehadiran Supervisor
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ route('kehadiran.index') }}">
                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kehadiran Pegawai
            </a>
        </li>
    </ul>
</div>