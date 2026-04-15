@props([
    'data' => []
])

@php
    // Data supervisor sendiri (bulan ini)
    $kehadiranHadirSupervisor = $data['kehadiranHadirSupervisor'];
    $kehadiranIzinSupervisor = $data['kehadiranIzinSupervisor'];
    $kehadiranSakitSupervisor = $data['kehadiranSakitSupervisor'];
    $kehadiranCutiSupervisor = $data['kehadiranCutiSupervisor'];
    $kehadiranTugasLuarSupervisor = $data['kehadiranTugasLuarSupervisor'];
    $kehadiranTugasKedinasanSupervisor = $data['kehadiranTugasKedinasanSupervisor'];
    
    // Data pegawai yang di-mentoring (hari ini)
    $kehadiranHadirPegawai = $data['kehadiranHadirPegawai'];
    $kehadiranIzinPegawai = $data['kehadiranIzinPegawai'];
    $kehadiranSakitPegawai = $data['kehadiranSakitPegawai'];
    $kehadiranCutiPegawai = $data['kehadiranCutiPegawai'];
    $kehadiranTugasLuarPegawai = $data['kehadiranTugasLuarPegawai'];
    $kehadiranTugasKedinasanPegawai = $data['kehadiranTugasKedinasanPegawai'];

    $jumlahPegawai = $data['jumlahPegawai'];
    $jumlahLogHarian = $data['jumlahLogHarian'];
    $jumlahLaporanBulanan = $data['jumlahLaporanBulanan'];
    $pegawaiSudahLogHarian = $data['pegawaiSudahLogHarian'];
    $supervisorSudahLaporanBulanan = $data['supervisorSudahLaporanBulanan'];
    $hasMentoring = $data['hasMentoring'] ?? true;
    $dataKehadiran = $data['data'] ?? null;
    
    // Logika disabled untuk tombol supervisor
    $hasStatusIzin = $dataKehadiran && in_array($dataKehadiran->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan', 'libur nasional']);
    $sudahDatang = $dataKehadiran && $dataKehadiran->waktu_masuk;
    
    $disableLaporanIzin = $hasStatusIzin || $sudahDatang;
    $disableTambahLog = $hasStatusIzin;
    $data = $data['data'] ?? null;


    $hariDalamBulan = now()->daysInMonth;
    $isSupervisor = Auth::user()->role === 'supervisor';
    // Kalkulasi total kehadiran supervisor (personal, maksimal = jumlah hari dalam bulan)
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

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.spin-icon {
    display: inline-block;
    margin-right: 10px;
    animation: spin 1s linear infinite;
}
</style>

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
                    <div class="avatar-initial bg-label-{{ $supervisorSudahLaporanBulanan ? 'success' : 'warning' }} rounded">
                        <i class="ri-file-chart-line ri-24px"></i>
                    </div>
                </div>
                <div class="ms-3 d-flex flex-column">
                    <h6 class="mb-1">
                        Laporan Bulanan
                    </h6>
                    <small>
                        {{ $jumlahLaporanBulanan }} total laporan
                        @if($supervisorSudahLaporanBulanan)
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
                            <strong>{{$kehadiranTugasKedinasanSupervisor}}</strong>
                        </div>
                    </div>
                </div>
            </div>
            @if (Auth::check() && Auth::user()->role === 'supervisor')
                <hr />
                <div class="d-flex flex-column flex-md-row gap-3">
                    <x-button class="btn-sm btn-info" modal="modalku" :modalSrc="route('kehadiran.addizin')" title="Tambah Laporan Izin" :disabled="$disableLaporanIzin">
                        <i class="ri-add-line me-3"></i> 
                        Tambah Laporan Izin
                    </x-button>
                </div>
                
                <div class="divider">
                    <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
                </div>
                @if($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan', 'libur nasional']))
                    <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                        <i class="ri-information-line me-2"></i>
                        <div>Anda sudah mengajukan <strong>{{ ucfirst($data->status) }}</strong> untuk hari ini.</div>
                    </div>
                @else
                    <span id="lokasi_status" class="text-info d-flex justify-content-center mb-2"></span>
                @endif
                <div class="d-flex justify-content-center">
                    <div class="row">
                    <div class="col ">
                        <form method="post" action="{{ route('kehadiran.store') }}">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="mode" value="datang">
                            <input type="hidden" name="latitude" id="latitude-datang">
                            <input type="hidden" name="longitude" id="longitude-datang">
                            @php
                                // Logika: disabled jika izin/sakit/cuti atau waktu_masuk sudah ada
                                $disableDatang = ($data && $hasStatusIzin) || 
                                                 ($data && $data->waktu_masuk);
                            @endphp
                            <button type="submit" id="btnSubmit_form-datang" @if($disableDatang) disabled @endif class="btn btn-sm btn-primary">
                                <i class="ri-time-line pe-1"></i> Datang
                            </button>
                        </form>
                    </div>
                    <div class="col">
                        <form method="post" action="{{ route('kehadiran.store') }}">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="mode" value="pulang">
                            <input type="hidden" name="latitude" id="latitude-pulang">
                            <input type="hidden" name="longitude" id="longitude-pulang">
                            @php
                                // Logika: disabled jika izin/sakit/cuti, atau belum absen masuk, atau sudah absen pulang
                                $disablePulang = ($data && $hasStatusIzin) || 
                                                 (!$data || !$data->waktu_masuk) || 
                                                 ($data && $data->waktu_pulang);
                            @endphp
                            <button type="submit" id="btnSubmit_form-pulang" @if($disablePulang) disabled @endif class="btn btn-sm btn-danger">
                                <i class="ri-time-line pe-1"></i> Pulang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            @if(!($data && $hasStatusIzin))
                <!-- Map dan Info Lokasi -->
                <div class="mt-4">
                    <div id="errorMessageAlert" class="alert alert-danger text-center mb-3" style="display:none;">
                        <i class="ri-information-line me-2"></i>
                        <span id="error_message_text"></span>
                    </div>
                    <div id="infoMessageAlert" class="alert alert-info text-center mb-3" style="display:none;">
                        <i class="ri-information-line me-2"></i>
                        <span id="info_message_text"></span>
                    </div>
                    <div id="distanceInfoAlert" class="alert alert-info text-center" style="display:none;">
                        <div class="d-flex flex-column">
                            <small><i class="ri-map-pin-line"></i> <strong id="nearest_office_name"></strong></small>
                            <small>Jarak: <strong id="distance_text"></strong></small>
                            <small id="radius_status"></small>
                        </div>
                    </div>
                    <iframe id="map" style="width: 100%; height: 300px; border: 0; border-radius: 8px; display: none;" allowfullscreen loading="lazy"></iframe>
                </div>
            @endif
        </div>
    </div>
    <div class="card col align-self-start">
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
                                    <strong>{{$kehadiranTugasKedinasanPegawai}} ({{ number_format(($kehadiranTugasKedinasanPegawai / $jumlahPegawai) * 100, 2) }}%)</strong>
                                @else
                                    <strong>{{$kehadiranTugasKedinasanPegawai}}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<x-script />