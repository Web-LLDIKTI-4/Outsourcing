@extends('layouts/template')
@section('title','Home')
@section('container')

<div class="container-xxl container-p-y">
    <x-header-page 
        title="Dashboard {{ ucwords(Auth::user()->role) }}" 
        subtitle="Selamat Datang {{ ucwords(Auth::user()->name) }}"
        icon="ri-dashboard-line"
    />

    {{-- Alert untuk Supervisor yang belum ada pegawai mentoring --}}
    @if (Auth::user()->role === 'supervisor' && !$hasMentoring)
        <div class="alert alert-warning alert-dismissible d-flex align-items-center mb-4" role="alert">
            <i class="ri-alert-line ri-22px me-2"></i>
            <div class="flex-grow-1">
                <p class="mb-0">
                    Anda belum memiliki pegawai. Anda dapat menambahkannya melalui menu <a href="{{ route('mentoring.index') }}" class="alert-link fw-bold">Kelola Pegawai</a>.
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <x-alert />

    @if (Auth::user()->role == 'admin')
        <x-dashboard-page.admin 
        :data="[
            'kehadiranHadirSupervisor' => $kehadiranHadirSupervisor,
            'kehadiranIzinSupervisor' => $kehadiranIzinSupervisor,
            'kehadiranSakitSupervisor' => $kehadiranSakitSupervisor,
            'kehadiranCutiSupervisor' => $kehadiranCutiSupervisor,
            'kehadiranTugasLuarSupervisor' => $kehadiranTugasLuarSupervisor,
            'kehadiranTugasKedinasanSupervisor' => $kehadiranTugasKedinasanSupervisor,
            'kehadiranHadirPegawai' => $kehadiranHadirPegawai,
            'kehadiranIzinPegawai' => $kehadiranIzinPegawai,
            'kehadiranSakitPegawai' => $kehadiranSakitPegawai,
            'kehadiranCutiPegawai' => $kehadiranCutiPegawai,
            'kehadiranTugasLuarPegawai' => $kehadiranTugasLuarPegawai,
            'kehadiranTugasKedinasanPegawai' => $kehadiranTugasKedinasanPegawai,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahSupervisor' => $jumlahSupervisor,
            'jumlahLogHarian' => $jumlahLogHarian,
            'jumlahLaporanBulanan' => $jumlahLaporanBulanan,
            'pegawaiSudahLogHarian' => $pegawaiSudahLogHarian,
            'supervisorSudahLaporanBulanan' => $supervisorSudahLaporanBulanan
        ]" />
    @elseif (Auth::user()->role == 'supervisor')
        <x-dashboard-page.supervisor 
        :data="[
            'kehadiranHadirSupervisor' => $kehadiranHadirSupervisor,
            'kehadiranIzinSupervisor' => $kehadiranIzinSupervisor,
            'kehadiranSakitSupervisor' => $kehadiranSakitSupervisor,
            'kehadiranCutiSupervisor' => $kehadiranCutiSupervisor,
            'kehadiranTugasLuarSupervisor' => $kehadiranTugasLuarSupervisor,
            'kehadiranTugasKedinasanSupervisor' => $kehadiranTugasKedinasanSupervisor,
            'kehadiranHadirPegawai' => $kehadiranHadirPegawai,
            'kehadiranIzinPegawai' => $kehadiranIzinPegawai,
            'kehadiranSakitPegawai' => $kehadiranSakitPegawai,
            'kehadiranCutiPegawai' => $kehadiranCutiPegawai,
            'kehadiranTugasLuarPegawai' => $kehadiranTugasLuarPegawai,
            'kehadiranTugasKedinasanPegawai' => $kehadiranTugasKedinasanPegawai,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahLogHarian' => $jumlahLogHarian,
            'jumlahLaporanBulanan' => $jumlahLaporanBulanan,
            'pegawaiSudahLogHarian' => $pegawaiSudahLogHarian,
            'supervisorSudahLaporanBulanan' => $supervisorSudahLaporanBulanan,
            'hasMentoring' => $hasMentoring,
            'data' => $data
        ]" />
    @else
        <x-dashboard-page.pegawai 
        :data="[
            'kehadiranHadirPegawai' => $kehadiranHadirPegawai,
            'kehadiranIzinPegawai' => $kehadiranIzinPegawai,
            'kehadiranSakitPegawai' => $kehadiranSakitPegawai,
            'kehadiranCutiPegawai' => $kehadiranCutiPegawai,
            'kehadiranTugasLuarPegawai' => $kehadiranTugasLuarPegawai,
            'kehadiranTugasKedinasanPegawai' => $kehadiranTugasKedinasanPegawai,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahLogHarian' => $jumlahLogHarian,
            'pegawaiSudahLogHarian' => $pegawaiSudahLogHarian,
            'data' => $data
        ]" />
    @endif
</div>

<script>
    window.appConfig = {
        userId: {{ Auth::id() }},
        userRole: '{{ Auth::user()->role }}',
        userJabatan: '{{ Auth::user()->jabatan ? strtolower(Auth::user()->jabatan->jabatan) : "" }}',
        userHariKerja: '{{ Auth::user()->sistem_kerja }}'
    };
</script>
<script src="{{ asset('js/location.js') }}?v={{ time() }}"></script>
@stop 