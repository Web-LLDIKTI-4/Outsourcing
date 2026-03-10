@props([
    'data' => []
])

@php
    // Data supervisor sendiri (bulan ini)
    $kehadiranHadirSupervisor = $data['kehadiranHadirSupervisor'] ?? 0;
    $kehadiranIzinSupervisor = $data['kehadiranIzinSupervisor'] ?? 0;
    $kehadiranSakitSupervisor = $data['kehadiranSakitSupervisor'] ?? 0;
    $kehadiranCutiSupervisor = $data['kehadiranCutiSupervisor'] ?? 0;
    $kehadiranTugasLuarSupervisor = $data['kehadiranTugasLuarSupervisor'] ?? 0;
    $kehadiranTugasKedinasSupervisor = $data['kehadiranTugasKedinasSupervisor'] ?? 0;
    
    // Data pegawai yang di-mentoring (hari ini)
    $kehadiranHadirPegawai = $data['kehadiranHadirPegawai'] ?? 0;
    $kehadiranIzinPegawai = $data['kehadiranIzinPegawai'] ?? 0;
    $kehadiranSakitPegawai = $data['kehadiranSakitPegawai'] ?? 0;
    $kehadiranCutiPegawai = $data['kehadiranCutiPegawai'] ?? 0;
    $kehadiranTugasLuarPegawai = $data['kehadiranTugasLuarPegawai'] ?? 0;
    $kehadiranTugasKedinasPegawai = $data['kehadiranTugasKedinasPegawai'] ?? 0;

    $jumlahPegawai = $data['jumlahPegawai'] ?? 0;
    $jumlahLogHarian = $data['jumlahLogHarian'] ?? 0;
    $jumlahLaporanBulanan = $data['jumlahLaporanBulanan'] ?? 0;
    $pegawaiSudahLogHarian = $data['pegawaiSudahLogHarian'] ?? 0;
    $sudahIsiLaporanBulanIni = $data['sudahIsiLaporanBulanIni'] ?? false;
    $hasMentoring = $data['hasMentoring'] ?? true;
    $dataKehadiran = $data['data'] ?? null;
@endphp

<div class="d-flex flex-column flex-md-row gap-5">
    <div class="card col">
        <div class="card-header">
            <h5 class="mb-1">Laporan Saya</h5>
            <p class="mb-0 card-subtitle">
                Laporan Bulanan dan Kehadiran
            </p>
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center mb-6">
                <div class="avatar">
                    <div class="avatar-initial bg-label-{{ $sudahIsiLaporanBulanIni ? 'success' : 'warning' }} rounded">
                        <i class="ri-file-chart-line ri-24px"></i>
                    </div>
                </div>
                <div class="ms-3 d-flex flex-column">
                    <h6 class="mb-1">
                        Laporan Bulanan
                    </h6>
                    <small>
                        {{ $jumlahLaporanBulanan }} total laporan
                        @if($sudahIsiLaporanBulanIni)
                            <span class="badge bg-success ms-1">Bulan ini sudah diisi</span>
                        @else
                            <span class="badge bg-warning ms-1">Bulan ini belum diisi</span>
                        @endif
                    </small>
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
                            <strong>{{$kehadiranHadirSupervisor}}</strong>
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
                            <strong>{{$kehadiranIzinSupervisor}}</strong>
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
                            <strong>{{$kehadiranSakitSupervisor}}</strong>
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
                            <strong>{{$kehadiranCutiSupervisor}}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-danger rounded">
                                <i class="ri-hotel-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Tugas Luar</small>
                            <strong>{{$kehadiranTugasLuarSupervisor}}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-danger rounded">
                                <i class="ri-briefcase-line ri-16px"></i>
                            </div>
                        </div>
                        <div class="ms-2">
                            <small class="text-muted d-block">Tugas Kedinasan</small>
                            <strong>{{$kehadiranTugasKedinasSupervisor}}</strong>
                        </div>
                    </div>
                </div>
            </div>
            @if (Auth::check() && Auth::user()->role === 'supervisor')
                <hr />
                <div class="d-flex flex-column flex-md-row gap-3">
                    @if($dataKehadiran && in_array($dataKehadiran->status, ['hadir', 'izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                        <button class="btn btn-sm btn-secondary" disabled><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</button>
                    @else
                        <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ route('kehadiran.addizin') }}" title="Laporan Izin"><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</a>
                    @endif
                </div>
                
                <div class="divider">
                    <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
                </div>
                @if($dataKehadiran && in_array($dataKehadiran->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                    <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                        <i class="ri-information-line me-2"></i>
                        <div>Anda sudah mengajukan <strong>{{ ucfirst($dataKehadiran->status) }}</strong> untuk hari ini.</div>
                    </div>
                @else
                    <span id="lokasi_status" class="text-info d-flex justify-content-center mb-2"><i class="ri-loader-4-line spin-icon"></i> Mengambil lokasi...</span>
                    <span id="waktu_error" class="text-danger d-flex justify-content-center mb-2"></span>
                    <span id="tanggal_error" class="text-danger d-flex justify-content-center"></span>
                @endif
                <div class="d-flex justify-content-center">
                    <div class="row">
                        <div class="col ">
                            <form id="form-datang" method="post" action="{{ route('kehadiran.store') }}">
                                @csrf

                                <input type="hidden" name="mode" value="datang">
                                <input type="hidden" name="latitude" id="latitude-datang">
                                <input type="hidden" name="longitude" id="longitude-datang">
                                <button type="submit" id="btnSubmit_form-datang" disabled @if($dataKehadiran && $dataKehadiran->waktu_masuk) data-already-filled="true" @endif @if($dataKehadiran && in_array($dataKehadiran->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan'])) data-izin="true" @endif class="btn btn-sm btn-primary"><i class="ri-time-line pe-1"></i> Datang</button>
                            </form>
                        </div>
                        <div class="col">
                            <form id="form-pulang" method="post" action="{{ route('kehadiran.store') }}">
                                @csrf

                                <input type="hidden" name="mode" value="pulang">
                                <input type="hidden" name="latitude" id="latitude-pulang">
                                <input type="hidden" name="longitude" id="longitude-pulang">
                                <button type="submit" id="btnSubmit_form-pulang" disabled @if($dataKehadiran && $dataKehadiran->waktu_pulang) data-already-filled="true" @endif @if(!$dataKehadiran || !$dataKehadiran->waktu_masuk) data-no-checkin="true" @endif @if($dataKehadiran && in_array($dataKehadiran->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan'])) data-izin="true" @endif class="btn btn-sm btn-danger"> <i class="ri-time-line pe-1"></i> Pulang</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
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
                <div class="d-flex align-items-center mb-6">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-info rounded">
                        <i class="ri-book-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="ms-3 d-flex flex-column">
                        <h6 class="mb-1">Log Harian</h6>
                        <small>{{$pegawaiSudahLogHarian}} dari {{$jumlahPegawai}} Pegawai @if($jumlahPegawai > 0)({{ number_format(($pegawaiSudahLogHarian / $jumlahPegawai) * 100, 2) }}%)@endif</small>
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
                                @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
                                    <strong>{{$kehadiranHadirPegawai}} ({{ number_format(($kehadiranHadirPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranHadirPegawai}}</strong>
                                @endif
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
                                @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
                                    <strong>{{$kehadiranIzinPegawai}} ({{ number_format(($kehadiranIzinPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranIzinPegawai}}</strong>
                                @endif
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
                                @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
                                    <strong>{{$kehadiranSakitPegawai}} ({{ number_format(($kehadiranSakitPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranSakitPegawai}}</strong>
                                @endif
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
                                @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
                                    <strong>{{$kehadiranCutiPegawai}} ({{ number_format(($kehadiranCutiPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranCutiPegawai}}</strong>
                                @endif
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
                                @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
                                    <strong>{{$kehadiranTugasLuarPegawai}} ({{ number_format(($kehadiranTugasLuarPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranTugasLuarPegawai}}</strong>
                                @endif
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
                                @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
                                    <strong>{{$kehadiranTugasKedinasPegawai}} ({{ number_format(($kehadiranTugasKedinasPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranTugasKedinasPegawai}}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>