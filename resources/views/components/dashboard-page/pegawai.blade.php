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

    $jumlahLogHarian = $data['jumlahLogHarian'] ?? 0;
    $data = $data['data'] ?? null;
@endphp

<div class="d-flex flex-column flex-md-row gap-5">
    <div class="card col">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row gap-3">
                @if($data && in_array($data->status, ['hadir', 'izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                    <button class="btn btn-sm btn-secondary" disabled><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</button>
                @else
                    <a class="btn btn-sm btn-info modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ route('kehadiran.addizin') }}" title="Laporan Izin"><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</a>
                @endif
                
                @if ($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                    <button class="btn btn-sm btn-secondary" disabled>
                        <i class="ri-add-line me-3"></i> 
                        Tambah Log Harian Pegawai
                    </button>
                @else
                    <x-button class="btn-sm" modal="modalku" style="background-color: #000000; color: white;" modalSrc="{{ route('log-harian.add') }}" title="Tambah Log Harian Pegawai">
                        <i class="ri-add-line me-3"></i> 
                        Tambah Log Harian Pegawai
                    </x-button>
                @endif
            </div>
            
            <div class="divider">
                <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
            </div>
            
            @if($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                    <i class="ri-information-line me-2"></i>
                    <div>Anda sudah mengajukan <strong>{{ ucfirst($data->status) }}</strong> untuk hari ini.</div>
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
                            <button type="submit" id="btnSubmit_form-datang" disabled @if($data && $data->waktu_masuk) data-already-filled="true" @endif @if($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan'])) data-izin="true" @endif class="btn btn-sm btn-primary"><i class="ri-time-line pe-1"></i> Datang</button>
                        </form>
                    </div>
                    <div class="col">
                        <form id="form-pulang" method="post" action="{{ route('kehadiran.store') }}">
                            @csrf

                            <input type="hidden" name="mode" value="pulang">
                            <input type="hidden" name="latitude" id="latitude-pulang">
                            <input type="hidden" name="longitude" id="longitude-pulang">
                            <button type="submit" id="btnSubmit_form-pulang" disabled @if($data && $data->waktu_pulang) data-already-filled="true" @endif @if(!$data || !$data->waktu_masuk) data-no-checkin="true" @endif @if($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan'])) data-izin="true" @endif class="btn btn-sm btn-danger"> <i class="ri-time-line pe-1"></i> Pulang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card col">
        <div class="card-header">
            <h5 class="mb-1">Laporan Pegawai</h5>
            <p class="mb-0 card-subtitle">Log Harian dan Kehadiran</p>
        </div>
        <div class="card-body">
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
                            <strong>{{$kehadiranHadir}}</strong>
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
                            <strong>{{$kehadiranIzin}}</strong>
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
                            <strong>{{$kehadiranSakit}}</strong>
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
                            <strong>{{$kehadiranCuti}}</strong>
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
                            <strong>{{$kehadiranTugasLuar}}</strong>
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
                            <strong>{{$kehadiranTugasKedinasan}}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>