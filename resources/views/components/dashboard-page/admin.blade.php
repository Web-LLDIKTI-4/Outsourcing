@props([
    'data' => []
])

@php
    // Data kehadiran terpisah untuk supervisor
    $kehadiranHadirSupervisor = $data['kehadiranHadirSupervisor'];
    $kehadiranIzinSupervisor = $data['kehadiranIzinSupervisor'];
    $kehadiranSakitSupervisor = $data['kehadiranSakitSupervisor'];
    $kehadiranCutiSupervisor = $data['kehadiranCutiSupervisor'];
    $kehadiranTugasLuarSupervisor = $data['kehadiranTugasLuarSupervisor'];
    $kehadiranTugasKedinasanSupervisor = $data['kehadiranTugasKedinasanSupervisor'];
    
    // Data kehadiran terpisah untuk pegawai
    $kehadiranHadirPegawai = $data['kehadiranHadirPegawai'];
    $kehadiranIzinPegawai = $data['kehadiranIzinPegawai'];
    $kehadiranSakitPegawai = $data['kehadiranSakitPegawai'];
    $kehadiranCutiPegawai = $data['kehadiranCutiPegawai'];
    $kehadiranTugasLuarPegawai = $data['kehadiranTugasLuarPegawai'];
    $kehadiranTugasKedinasanPegawai = $data['kehadiranTugasKedinasanPegawai'];

    $jumlahPegawai = $data['jumlahPegawai'];
    $jumlahSupervisor = $data['jumlahSupervisor'];
    $jumlahLogHarian = $data['jumlahLogHarian'];
    $jumlahLaporanBulanan = $data['jumlahLaporanBulanan'];

    $pegawaiSudahLogHarian = $data['pegawaiSudahLogHarian'];
    $supervisorSudahLaporanBulanan = $data['supervisorSudahLaporanBulanan'];

    $hariDalamBulan = now()->daysInMonth;
    $isSupervisor = Auth::user()->role === 'supervisor';

    // Untuk supervisor, data supervisor adalah data personal (maksimal per bulan = jumlah hari).
    // Untuk admin, data supervisor/pegawai adalah agregat semua user (maksimal = jumlah user x hari).
    $totalKehadiranSupervisor = $isSupervisor
        ? $hariDalamBulan
        : ($jumlahSupervisor * $hariDalamBulan);
    $totalKehadiranPegawai = $jumlahPegawai * $hariDalamBulan;

    $calculatePercentage = function ($part, $total) {
        if ($total <= 0) {
            return '0%';
        }

        $percent = ($part / $total) * 100;

        return number_format(min(100, $percent), 2) . '%';
    };
@endphp

<div class="d-flex flex-column flex-md-row gap-5">
    <div class="card col">
        <div class="card-header">
            <h5 class="mb-1">Informasi Supervisor</h5>
            <p class="mb-0 card-subtitle">
                Data Supervisor
            </p>
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center mb-6">
                <div class="avatar">
                    <div class="avatar-initial bg-label-primary rounded">
                    <i class="ri-user-line ri-24px"></i>
                    </div>
                </div>
                <div class="ms-3 d-flex flex-column">
                    <h6 class="mb-1">
                        Supervisor
                    </h6>
                    <small>{{$jumlahSupervisor}}</small>
                </div>
            </div>
            <div class="d-flex align-items-center mb-6">
                <div class="avatar">
                    <div class="avatar-initial bg-label-{{ Auth::user()->role == 'supervisor' ? ($supervisorSudahLaporanBulanan ? 'success' : 'warning') : 'info' }} rounded">
                        <i class="ri-file-chart-line ri-24px"></i>
                    </div>
                </div>
                <div class="ms-3 d-flex flex-column">
                    <h6 class="mb-1">
                        Laporan Bulanan
                    </h6>
                    @if(Auth::user()->role == 'supervisor')
                        <small>
                            {{ $jumlahLaporanBulanan }} total laporan
                            @if($supervisorSudahLaporanBulanan)
                                <span class="badge bg-success ms-1">Bulan ini sudah diisi</span>
                            @else
                                <span class="badge bg-warning ms-1">Bulan ini belum diisi</span>
                            @endif
                        </small>
                    @else
                        <small>{{ $jumlahLaporanBulanan }} dari {{ $jumlahSupervisor }} Supervisor {{ $calculatePercentage($jumlahLaporanBulanan, $jumlahSupervisor) }}</small>
                    @endif
                </div>
            </div>
            <hr>
            <h6 class="mb-3">Kehadiran</h6>
            <div class="row g-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-success rounded">
                                <i class="ri-check-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Hadir</small>
                            <strong>{{$kehadiranHadirSupervisor}} {{ $calculatePercentage($kehadiranHadirSupervisor, $totalKehadiranSupervisor) }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-info rounded">
                                <i class="ri-file-list-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Izin</small>
                            <strong>{{$kehadiranIzinSupervisor}} {{ $calculatePercentage($kehadiranIzinSupervisor, $totalKehadiranSupervisor) }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-warning rounded">
                                <i class="ri-hospital-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Sakit</small>
                            <strong>{{$kehadiranSakitSupervisor}} {{ $calculatePercentage($kehadiranSakitSupervisor, $totalKehadiranSupervisor) }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-danger rounded">
                                <i class="ri-calendar-close-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Cuti</small>
                            <strong>{{$kehadiranCutiSupervisor}} {{ $calculatePercentage($kehadiranCutiSupervisor, $totalKehadiranSupervisor) }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-primary rounded">
                                <i class="ri-hotel-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Tugas Luar</small>
                            <strong>{{$kehadiranTugasLuarSupervisor}} {{ $calculatePercentage($kehadiranTugasLuarSupervisor, $totalKehadiranSupervisor) }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-secondary rounded">
                                <i class="ri-briefcase-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Tugas Kedinasan</small>
                            <strong>{{$kehadiranTugasKedinasanSupervisor}} {{ $calculatePercentage($kehadiranTugasKedinasanSupervisor, $totalKehadiranSupervisor) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card col">
        <div class="card-header">
            <h5 class="mb-1">Laporan Pegawai</h5>
            <p class="mb-0 card-subtitle">
                Log Harian dan Kehadiran
            </p>
        </div>
        <div class="card-body">
            @if(Auth::user()->role === 'supervisor' && !$hasMentoring)
                {{-- Tampilan khusus untuk supervisor tanpa mentoring --}}
                <div class="text-center py-4">
                    <div class="avatar avatar-lg mx-auto mb-3">
                        <div class="avatar-initial bg-label-warning rounded">
                            <i class="ri-user-forbid-line ri-36px"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted">Belum Ada Pegawai</h6>
                    <p class="text-muted small mb-3">Anda belum memiliki pegawai.</p>
                    <a href="{{ route('mentoring.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="ri-add-line me-1"></i>
                        Tambah Pegawai
                    </a>
                </div>
            @else
                {{-- Tampilan normal dengan data --}}
                <div class="d-flex align-items-center mb-6">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-primary rounded">
                        <i class="ri-user-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="ms-3 d-flex flex-column">
                        <h6 class="mb-1">
                            Pegawai
                        </h6>
                        <small>{{$jumlahPegawai}}</small>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-info rounded">
                        <i class="ri-book-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="ms-3 d-flex flex-column">
                        <h6 class="mb-1">Log Harian</h6>
                        <small>{{$jumlahLogHarian}}</small>
                    </div>
                </div>
                <hr>
                <h6 class="mb-3">Kehadiran</h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm">
                                <div class="avatar-initial bg-label-success rounded">
                                    <i class="ri-check-line ri-16px"></i>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted d-block">Hadir</small>
                                <strong>{{$kehadiranHadirPegawai}} {{ $calculatePercentage($kehadiranHadirPegawai, $totalKehadiranPegawai) }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm">
                                <div class="avatar-initial bg-label-info rounded">
                                    <i class="ri-file-list-line ri-16px"></i>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted d-block">Izin</small>
                                <strong>{{$kehadiranIzinPegawai}} {{ $calculatePercentage($kehadiranIzinPegawai, $totalKehadiranPegawai) }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm">
                                <div class="avatar-initial bg-label-warning rounded">
                                    <i class="ri-hospital-line ri-16px"></i>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted d-block">Sakit</small>
                                <strong>{{$kehadiranSakitPegawai}} {{ $calculatePercentage($kehadiranSakitPegawai, $totalKehadiranPegawai) }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm">
                                <div class="avatar-initial bg-label-danger rounded">
                                    <i class="ri-calendar-close-line ri-16px"></i>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted d-block">Cuti</small>
                                <strong>{{$kehadiranCutiPegawai}} {{ $calculatePercentage($kehadiranCutiPegawai, $totalKehadiranPegawai) }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm">
                                <div class="avatar-initial bg-label-primary rounded">
                                    <i class="ri-hotel-line ri-16px"></i>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted d-block">Tugas Luar</small>
                                <strong>{{$kehadiranTugasLuarPegawai}} {{ $calculatePercentage($kehadiranTugasLuarPegawai, $totalKehadiranPegawai) }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm">
                                <div class="avatar-initial bg-label-secondary rounded">
                                    <i class="ri-briefcase-line ri-16px"></i>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted d-block">Tugas Kedinasan</small>
                                <strong>{{$kehadiranTugasKedinasanPegawai}} {{ $calculatePercentage($kehadiranTugasKedinasanPegawai, $totalKehadiranPegawai) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>