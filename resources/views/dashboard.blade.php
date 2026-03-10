@extends('layouts/template')
@section('title','Home')
@section('container')
<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.spin-icon {
    display: inline-block;
    animation: spin 1s linear infinite;
}
</style>

<div class="container-xxl container-p-y">
    {{-- Alert untuk Supervisor yang belum ada pegawai mentoring --}}
    @if (Auth::user()->role === 'supervisor' && !$hasMentoring)
        <div class="alert alert-warning alert-dismissible d-flex align-items-center mb-4" role="alert">
            <i class="ri-alert-line ri-22px me-2"></i>
            <div class="flex-grow-1">
                <p class="mb-0">
                    Anda belum memiliki pegawai yang di-mentoring. Silakan hubungi administrator untuk menambahkan pegawai ke dalam mentoring Anda, 
                    atau Anda dapat menambahkannya sendiri melalui menu <a href="{{ route('mentoring.index') }}" class="alert-link fw-bold">Mentoring</a>.
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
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
                                <small>{{ $jumlahLaporanBulanan }} dari {{ $jumlahSupervisor }} Supervisor ({{ number_format(($jumlahLaporanBulanan / $jumlahSupervisor) * 100, 2) }}%)</small>
                            @endif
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
                                        <strong>{{$kehadiranHadir}} ({{ number_format(($kehadiranHadir / $jumlahPegawai) * 100, 2) }}%)</strong>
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
                                        <strong>{{$kehadiranIzin}} ({{ number_format(($kehadiranIzin / $jumlahPegawai) * 100, 2) }}%)</strong>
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
                                        <strong>{{$kehadiranSakit}} ({{ number_format(($kehadiranSakit / $jumlahPegawai) * 100, 2) }}%)</strong>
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
                                        <strong>{{$kehadiranCuti}} ({{ number_format(($kehadiranCuti / $jumlahPegawai) * 100, 2) }}%)</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="d-flex flex-column flex-md-row gap-5">
            <div class="card col">
                <div class="card-body">
                    @if($data && in_array($data->status, ['hadir', 'izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                        <button class="btn btn-sm btn-secondary" disabled><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</button>
                    @else
                        <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ route('kehadiran.addizin') }}" title="Laporan Izin"><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</a>
                    @endif
                    
                    @if ($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan']))
                        <button class="btn btn-sm btn-secondary" disabled>
                            <i class="ri-add-line me-3"></i> 
                            Tambah Log Harian Pegawai
                        </button>
                    @else
                        <x-button class="btn-sm btn-success" modal="modalku" modalSrc="{{ route('log-harian.add') }}" title="Tambah Log Harian Pegawai">
                            <i class="ri-add-line me-3"></i> 
                            Tambah Log Harian Pegawai
                        </x-button>
                    @endif
                    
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
                                <form class="ajax-form" id="form-datang" method="post" action="{{ route('kehadiran.store') }}">
                                    @csrf
                                    @method('POST')

                                    <input type="hidden" name="mode" value="datang">
                                    <input type="hidden" name="latitude" id="latitude-datang">
                                    <input type="hidden" name="longitude" id="longitude-datang">
                                    <button type="submit" id="btnSubmit_form-datang" disabled @if($data && $data->waktu_masuk) data-already-filled="true" @endif @if($data && in_array($data->status, ['izin', 'sakit', 'cuti', 'tugas luar', 'tugas kedinasan'])) data-izin="true" @endif class="btn btn-sm btn-primary"><i class="ri-time-line pe-1"></i> Datang</button>
                                </form>
                            </div>
                            <div class="col">
                                <form class="ajax-form" id="form-pulang" method="post" action="{{ route('kehadiran.store') }}">
                                    @csrf
                                    @method('POST')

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
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
(function() {
    var lokasiStatus = document.getElementById('lokasi_status');
    var btnDatang = document.getElementById('btnSubmit_form-datang');
    var btnPulang = document.getElementById('btnSubmit_form-pulang');
    
    // Cek jika user sudah izin/sakit/cuti/tugas luar, tombol tetap disable
    var hasIzin = btnDatang.hasAttribute('data-izin') || btnPulang.hasAttribute('data-izin');
    
    if (hasIzin) {
        btnDatang.disabled = true;
        btnDatang.title = 'Anda sudah mengajukan izin/sakit/cuti/tugas luar hari ini';
        btnPulang.disabled = true;
        btnPulang.title = 'Anda sudah mengajukan izin/sakit/cuti/tugas luar hari ini';
        return;
    }
    
    // Fungsi untuk enable tombol setelah lokasi didapat
    function checkAndEnableButton() {
        // Enable tombol datang jika belum terisi
        if (!btnDatang.hasAttribute('data-already-filled')) {
            btnDatang.disabled = false;
            btnDatang.title = '';
        }
        
        // Enable tombol pulang jika sudah absen masuk dan belum absen pulang
        if (btnPulang.hasAttribute('data-no-checkin')) {
            btnPulang.disabled = true;
            btnPulang.title = 'Anda harus absen masuk terlebih dahulu';
        } else if (!btnPulang.hasAttribute('data-already-filled')) {
            btnPulang.disabled = false;
            btnPulang.title = '';
        }
    }
    
    // Get user location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                // Set latitude dan longitude ke semua form
                document.getElementById('latitude-datang').value = position.coords.latitude;
                document.getElementById('longitude-datang').value = position.coords.longitude;
                document.getElementById('latitude-pulang').value = position.coords.latitude;
                document.getElementById('longitude-pulang').value = position.coords.longitude;
                
                lokasiStatus.innerHTML = '<i class="ri-map-pin-line text-success"></i> Lokasi terdeteksi';
                lokasiStatus.classList.remove('text-info');
                lokasiStatus.classList.add('text-success');
                
                checkAndEnableButton();
            },
            function(error) {
                var errorMsg = '';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMsg = 'Akses lokasi ditolak. Izinkan akses lokasi di browser.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMsg = 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMsg = 'Waktu permintaan lokasi habis.';
                        break;
                    default:
                        errorMsg = 'Gagal mendapatkan lokasi.';
                }
                lokasiStatus.innerHTML = '<i class="ri-error-warning-line"></i> ' + errorMsg;
                lokasiStatus.classList.remove('text-info');
                lokasiStatus.classList.add('text-danger');
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    } else {
        lokasiStatus.innerHTML = '<i class="ri-error-warning-line"></i> Browser tidak mendukung geolocation.';
        lokasiStatus.classList.remove('text-info');
        lokasiStatus.classList.add('text-danger');
    }

    // Handle ajax form response errors
    document.querySelectorAll('.ajax-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            document.getElementById('waktu_error').textContent = '';
            document.getElementById('tanggal_error').textContent = '';
        });
    });
})();

// Function to display errors (call this from your ajax response handler)
function displayKehadiranErrors(errors) {
    if (errors.waktu) {
        document.getElementById('waktu_error').textContent = errors.waktu[0];
    }
    if (errors.tanggal) {
        document.getElementById('tanggal_error').textContent = errors.tanggal[0];
    }
}
</script>

@push('scripts')
<script>
// Modal button handler for loading content via AJAX
$(document).ready(function() {
    $('body').on("click", "a.modalButton, button.modalButton", function() {
        var src = $(this).attr('data-src');
        var title = $(this).attr("title");
        if (!title) {
            title = $(this).attr("data-original-title");
        }
        if (!src || src.length == 0) {
            return false;
        }
        $(".modal-title").html(title);
        $('#modalisi').html('<div class="text-center"><i class="ri-loader-4-line spin-icon"></i> Loading...</div>');
        $('#modalisi').load(src, function() {
            // Auto-initialize select2 inside modal after content loads
            $('#modalisi .select2').each(function() {
                $(this).select2({
                    dropdownParent: $('#modalku'),
                    placeholder: $(this).find('option:first').text() || '-- Pilih --',
                    allowClear: true
                });
            });
        });
    });

    // Handle ajax form submit inside modal
    $('body').on('submit', '#modalisi form.ajax-form', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var method = form.attr('method') || 'POST';
        var submitBtn = form.find('[type="submit"]');
        var originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="ri-loader-4-line spin-icon"></i> Processing...');
        
        $.ajax({
            url: url,
            method: method,
            data: form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Data berhasil disimpan');
                    $('#modalku').modal('hide');
                    // Reload page to refresh data
                    location.reload();
                } else {
                    toastr.error(response.message || 'Terjadi kesalahan');
                }
            },
            error: function(xhr) {
                var message = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                toastr.error(message);
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

    // Handle form datang/pulang submit via AJAX
    $('#form-datang, #form-pulang').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var submitBtn = form.find('[type="submit"]');
        var originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="ri-loader-4-line spin-icon"></i>');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Data berhasil disimpan');
                    // Reload page to refresh data
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message || 'Terjadi kesalahan');
                    submitBtn.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                var message = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                toastr.error(message);
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
});
</script>
@endpush
@stop 