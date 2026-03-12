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
    
    // Cek apakah ini shift malam (data dari kemarin yang belum pulang)
    $isShiftMalam = false;
    if ($data && $data->tanggal !== date('Y-m-d') && $data->waktu_masuk && !$data->waktu_pulang) {
        $isShiftMalam = true;
    }
    
    // Logika disabled untuk tombol
    $hasStatusIzin = $data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']);
    $sudahDatang = $data && $data->waktu_masuk;
    
    // Untuk shift malam, jangan disable laporan izin dan tambah log hari ini
    $disableLaporanIzin = $isShiftMalam ? false : ($hasStatusIzin || $sudahDatang);
    $disableTambahLog = $isShiftMalam ? false : $hasStatusIzin;
@endphp

<div class="d-flex flex-column flex-md-row gap-5">
    <div class="card col">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row gap-3">
                <x-button class="btn-sm btn-info" modal="modalku" :modalSrc="route('kehadiran.addizin')" title="Tambah Laporan Izin" :disabled="$disableLaporanIzin">
                    <i class="ri-add-line me-3"></i> 
                    Tambah Laporan Izin
                </x-button>

                <x-button id="btnTambahLog" class="btn-sm" style="background-color: black; color: white;" modal="modalku" :modalSrc="route('log-harian.add')" title="Tambah Log Harian Pegawai" :disabled="$disableTambahLog">
                    <i class="ri-add-line me-3"></i> 
                    Tambah Log Harian Pegawai
                </x-button>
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
                @php
                    // Cek apakah ini shift malam (data dari kemarin yang belum pulang)
                    $isShiftMalam = false;
                    if ($data && $data->tanggal !== date('Y-m-d') && $data->waktu_masuk && !$data->waktu_pulang) {
                        $isShiftMalam = true;
                    }
                @endphp
                
                @if($isShiftMalam)
                    <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                        <i class="ri-moon-line me-2"></i>
                        <div>
                            <strong>Shift Malam</strong> - Anda masuk pada {{ date('d/m/Y H:i', strtotime($data->waktu_masuk)) }}. 
                            Silakan absen pulang setelah shift selesai.
                        </div>
                    </div>
                @endif
                
                <span id="lokasi_status" class="text-info d-flex justify-content-center mb-2"><i class="ri-loader-4-line spin-icon"></i> Mengambil lokasi...</span>
                <span id="waktu_error" class="text-danger d-flex justify-content-center mb-2"></span>
                <span id="tanggal_error" class="text-danger d-flex justify-content-center"></span>
            @endif
            <div class="d-flex justify-content-center">
                <div class="row">
                    <div class="col ">
                        <form method="post" action="{{ route('kehadiran.store') }}" id="form-datang">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="mode" value="datang">
                            <input type="hidden" name="latitude" id="latitude-datang">
                            <input type="hidden" name="longitude" id="longitude-datang">
                            @php
                                // Logika: disabled jika izin/sakit/cuti atau waktu_masuk sudah ada
                                // Untuk shift malam, tetap disable karena sudah absen masuk kemarin
                                $disableDatang = ($data && $hasStatusIzin) || 
                                                 ($data && $data->waktu_masuk);
                            @endphp
                            <button type="submit" id="btnSubmit_form-datang" @if($disableDatang) disabled @endif class="btn btn-sm btn-primary">
                                <i class="ri-time-line pe-1"></i> Datang
                            </button>
                        </form>
                    </div>
                    <div class="col">
                        <form method="post" action="{{ route('kehadiran.store') }}" id="form-pulang">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="mode" value="pulang">
                            <input type="hidden" name="latitude" id="latitude-pulang">
                            <input type="hidden" name="longitude" id="longitude-pulang">
                            @php
                                // Logika: disabled jika izin/sakit/cuti, atau belum absen masuk, atau sudah absen pulang
                                // Untuk shift malam ($isShiftMalam = true), enable tombol pulang karena data sudah ada dari kemarin
                                if ($isShiftMalam) {
                                    // Shift malam: hanya disable jika sudah pulang
                                    $disablePulang = ($data && $data->waktu_pulang);
                                } else {
                                    // Normal: disable jika belum masuk atau sudah pulang atau ada status izin
                                    $disablePulang = ($data && $hasStatusIzin) || 
                                                     (!$data || !$data->waktu_masuk) || 
                                                     ($data && $data->waktu_pulang);
                                }
                            @endphp
                            <button type="submit" id="btnSubmit_form-pulang" @if($disablePulang) disabled @endif class="btn btn-sm btn-danger">
                                <i class="ri-time-line pe-1"></i> Pulang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if(!($data && $hasStatusIzin) && (Auth::id() != 12))
            <!-- Map dan Info Lokasi -->
            <div class="mt-4">
                <div id="distance_info" class="alert alert-info text-center" style="display:none;">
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