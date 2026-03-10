@props([
    'data' => []
])

@php
    $kehadiranHadir = $data['kehadiranHadir'] ?? 0;
    $kehadiranIzin = $data['kehadiranIzin'] ?? 0;
    $kehadiranSakit = $data['kehadiranSakit'] ?? 0;
    $kehadiranCuti = $data['kehadiranCuti'] ?? 0;
    $kehadiranTugasLuar = $data['kehadiranTugasLuar'] ?? 0;
    $kehadiranTugasKedinasan = $data['kehadiranTugasKedinasan'] ?? 0;
    
    // Data kehadiran terpisah untuk supervisor
    $kehadiranHadirSupervisor = $data['kehadiranHadirSupervisor'] ?? 0;
    $kehadiranIzinSupervisor = $data['kehadiranIzinSupervisor'] ?? 0;
    $kehadiranSakitSupervisor = $data['kehadiranSakitSupervisor'] ?? 0;
    $kehadiranCutiSupervisor = $data['kehadiranCutiSupervisor'] ?? 0;
    $kehadiranTugasLuarSupervisor = $data['kehadiranTugasLuarSupervisor'] ?? 0;
    $kehadiranTugasKedinasSupervisor = $data['kehadiranTugasKedinasSupervisor'] ?? 0;
    
    // Data kehadiran terpisah untuk pegawai
    $kehadiranHadirPegawai = $data['kehadiranHadirPegawai'] ?? 0;
    $kehadiranIzinPegawai = $data['kehadiranIzinPegawai'] ?? 0;
    $kehadiranSakitPegawai = $data['kehadiranSakitPegawai'] ?? 0;
    $kehadiranCutiPegawai = $data['kehadiranCutiPegawai'] ?? 0;
    $kehadiranTugasLuarPegawai = $data['kehadiranTugasLuarPegawai'] ?? 0;
    $kehadiranTugasKedinasPegawai = $data['kehadiranTugasKedinasPegawai'] ?? 0;

    $jumlahPegawai = $data['jumlahPegawai'] ?? 0;
    $jumlahSupervisor = $data['jumlahSupervisor'] ?? 0;
    $jumlahLogHarian = $data['jumlahLogHarian'] ?? 0;
    $jumlahLaporanBulanan = $data['jumlahLaporanBulanan'] ?? 0;

    $pegawaiSudahLogHarian = $data['pegawaiSudahLogHarian'] ?? 0;
    $sudahIsiLaporanBulanIni = $data['sudahIsiLaporanBulanIni'] ?? false;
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
                    <div class="avatar-initial bg-label-{{ Auth::user()->role == 'supervisor' ? ($sudahIsiLaporanBulanIni ? 'success' : 'warning') : 'info' }} rounded">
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
                            @if($sudahIsiLaporanBulanIni)
                                <span class="badge bg-success ms-1">Bulan ini sudah diisi</span>
                            @else
                                <span class="badge bg-warning ms-1">Bulan ini belum diisi</span>
                            @endif
                        </small>
                    @else
                        <small>{{ $jumlahLaporanBulanan }} dari {{ $jumlahSupervisor }} Supervisor @if($jumlahSupervisor > 0)({{ number_format(($jumlahLaporanBulanan / $jumlahSupervisor) * 100, 2) }}%)@endif</small>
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
                            <strong>{{$kehadiranHadirSupervisor}} @if($jumlahSupervisor > 0)({{ number_format(($kehadiranHadirSupervisor / $jumlahSupervisor) * 100, 2) }}%)@endif</strong>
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
                            <strong>{{$kehadiranIzinSupervisor}} @if($jumlahSupervisor > 0)({{ number_format(($kehadiranIzinSupervisor / $jumlahSupervisor) * 100, 2) }}%)@endif</strong>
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
                            <strong>{{$kehadiranSakitSupervisor}} @if($jumlahSupervisor > 0)({{ number_format(($kehadiranSakitSupervisor / $jumlahSupervisor) * 100, 2) }}%)@endif</strong>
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
                            <strong>{{$kehadiranCutiSupervisor}} @if($jumlahSupervisor > 0)({{ number_format(($kehadiranCutiSupervisor / $jumlahSupervisor) * 100, 2) }}%)@endif</strong>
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
                            <strong>{{$kehadiranTugasLuarSupervisor}} @if($jumlahSupervisor > 0)({{ number_format(($kehadiranTugasLuarSupervisor / $jumlahSupervisor) * 100, 2) }}%)@endif</strong>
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
                            <strong>{{$kehadiranTugasKedinasSupervisor}} @if($jumlahSupervisor > 0)({{ number_format(($kehadiranTugasKedinasSupervisor / $jumlahSupervisor) * 100, 2) }}%)@endif</strong>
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
                                <strong>{{$kehadiranHadirPegawai}} @if($jumlahPegawai > 0)({{ number_format(($kehadiranHadirPegawai / $jumlahPegawai) * 100, 2) }}%)@endif</strong>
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
                                <strong>{{$kehadiranIzinPegawai}} @if($jumlahPegawai > 0)({{ number_format(($kehadiranIzinPegawai / $jumlahPegawai) * 100, 2) }}%)@endif</strong>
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
                                <strong>{{$kehadiranSakitPegawai}} @if($jumlahPegawai > 0)({{ number_format(($kehadiranSakitPegawai / $jumlahPegawai) * 100, 2) }}%)@endif</strong>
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
                                <strong>{{$kehadiranCutiPegawai}} @if($jumlahPegawai > 0)({{ number_format(($kehadiranCutiPegawai / $jumlahPegawai) * 100, 2) }}%)@endif</strong>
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
                                <strong>{{$kehadiranTugasLuarPegawai}} @if($jumlahPegawai > 0)({{ number_format(($kehadiranTugasLuarPegawai / $jumlahPegawai) * 100, 2) }}%)@endif</strong>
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
                                <strong>{{$kehadiranTugasKedinasPegawai}} @if($jumlahPegawai > 0)({{ number_format(($kehadiranTugasKedinasPegawai / $jumlahPegawai) * 100, 2) }}%)@endif</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>