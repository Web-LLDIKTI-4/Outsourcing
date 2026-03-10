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
    margin-right: 10px;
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
                    Adan belum memiliki pegawai. Anda dapat menambahkannya melalui menu <a href="{{ route('mentoring.index') }}" class="alert-link fw-bold">Kelola Pegawai</a>.
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <x-alert />

    @if (Auth::user()->role == 'admin')
        <x-dashboard-page.admin 
        :data="[
            'kehadiranHadir' => $kehadiranHadir,
            'kehadiranIzin' => $kehadiranIzin,
            'kehadiranSakit' => $kehadiranSakit,
            'kehadiranCuti' => $kehadiranCuti,
            'kehadiranTugasLuar' => $kehadiranTugasLuar,
            'kehadiranTugasKedinasan' => $kehadiranTugasKedinasan,
            'kehadiranHadirSupervisor' => $kehadiranHadirSupervisor,
            'kehadiranIzinSupervisor' => $kehadiranIzinSupervisor,
            'kehadiranSakitSupervisor' => $kehadiranSakitSupervisor,
            'kehadiranCutiSupervisor' => $kehadiranCutiSupervisor,
            'kehadiranTugasLuarSupervisor' => $kehadiranTugasLuarSupervisor,
            'kehadiranTugasKedinasSupervisor' => $kehadiranTugasKedinasSupervisor,
            'kehadiranHadirPegawai' => $kehadiranHadirPegawai,
            'kehadiranIzinPegawai' => $kehadiranIzinPegawai,
            'kehadiranSakitPegawai' => $kehadiranSakitPegawai,
            'kehadiranCutiPegawai' => $kehadiranCutiPegawai,
            'kehadiranTugasLuarPegawai' => $kehadiranTugasLuarPegawai,
            'kehadiranTugasKedinasPegawai' => $kehadiranTugasKedinasPegawai,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahSupervisor' => $jumlahSupervisor,
            'jumlahLogHarian' => $jumlahLogHarian,
            'jumlahLaporanBulanan' => $jumlahLaporanBulanan,
            'pegawaiSudahLogHarian' => $pegawaiSudahLogHarian,
            'sudahIsiLaporanBulanIni' => $sudahIsiLaporanBulanIni
        ]" />
    @elseif (Auth::user()->role == 'supervisor')
        <x-dashboard-page.supervisor 
        :data="[
            'kehadiranHadir' => $kehadiranHadir,
            'kehadiranIzin' => $kehadiranIzin,
            'kehadiranSakit' => $kehadiranSakit,
            'kehadiranCuti' => $kehadiranCuti,
            'kehadiranTugasLuar' => $kehadiranTugasLuar,
            'kehadiranTugasKedinasan' => $kehadiranTugasKedinasan,
            'kehadiranHadirSupervisor' => $kehadiranHadirSupervisor,
            'kehadiranIzinSupervisor' => $kehadiranIzinSupervisor,
            'kehadiranSakitSupervisor' => $kehadiranSakitSupervisor,
            'kehadiranCutiSupervisor' => $kehadiranCutiSupervisor,
            'kehadiranTugasLuarSupervisor' => $kehadiranTugasLuarSupervisor,
            'kehadiranTugasKedinasSupervisor' => $kehadiranTugasKedinasSupervisor,
            'kehadiranHadirPegawai' => $kehadiranHadirPegawai,
            'kehadiranIzinPegawai' => $kehadiranIzinPegawai,
            'kehadiranSakitPegawai' => $kehadiranSakitPegawai,
            'kehadiranCutiPegawai' => $kehadiranCutiPegawai,
            'kehadiranTugasLuarPegawai' => $kehadiranTugasLuarPegawai,
            'kehadiranTugasKedinasPegawai' => $kehadiranTugasKedinasPegawai,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahLogHarian' => $jumlahLogHarian,
            'jumlahLaporanBulanan' => $jumlahLaporanBulanan,
            'pegawaiSudahLogHarian' => $pegawaiSudahLogHarian,
            'sudahIsiLaporanBulanIni' => $sudahIsiLaporanBulanIni,
            'hasMentoring' => $hasMentoring,
            'data' => $data
        ]" />
    @else
        <x-dashboard-page.pegawai 
        :data="[
            'kehadiranHadir' => $kehadiranHadir,
            'kehadiranIzin' => $kehadiranIzin,
            'kehadiranSakit' => $kehadiranSakit,
            'kehadiranCuti' => $kehadiranCuti,
            'kehadiranTugasLuar' => $kehadiranTugasLuar,
            'kehadiranTugasKedinasan' => $kehadiranTugasKedinasan,
            'jumlahPegawai' => $jumlahPegawai,
            'jumlahLogHarian' => $jumlahLogHarian,
            'jumlahLaporanBulanan' => $jumlahLaporanBulanan,
            'pegawaiSudahLogHarian' => $pegawaiSudahLogHarian,
            'sudahIsiLaporanBulanIni' => $sudahIsiLaporanBulanIni,
            'data' => $data
        ]" />
    @endif
</div>

<script>
(function() {
    var lokasiStatus = document.getElementById('lokasi_status');
    var waktuError = document.getElementById('waktu_error');
    var btnDatang = document.getElementById('btnSubmit_form-datang');
    var btnPulang = document.getElementById('btnSubmit_form-pulang');
    
    // Exit early jika elemen tidak ada (misalnya untuk admin atau sudah izin)
    if (!btnDatang || !btnPulang) {
        return;
    }
    
    // Cek jika user sudah izin/sakit/cuti/tugas luar, tombol tetap disable
    var hasIzin = btnDatang.hasAttribute('data-izin') || btnPulang.hasAttribute('data-izin');
    
    if (hasIzin) {
        btnDatang.disabled = true;
        btnDatang.title = 'Anda sudah mengajukan izin/sakit/cuti/tugas luar hari ini';
        btnPulang.disabled = true;
        btnPulang.title = 'Anda sudah mengajukan izin/sakit/cuti/tugas luar hari ini';
        return;
    }
    
    // Exit jika lokasi status tidak ada
    if (!lokasiStatus) {
        return;
    }
    
    // Cek waktu untuk pegawai selain petugas keamanan
    function checkWorkingHours() {
        @php
            $user = Auth::user();
            $jabatan = $user && $user->jabatan ? strtolower($user->jabatan->jabatan) : '';
            $isPetugasKeamanan = $jabatan === 'petugas keamanan';
            $isSupervisor = $user && $user->role === 'supervisor';
        @endphp
        
        @if($user->role === 'pegawai' && !$isPetugasKeamanan && Auth::id() !== 12)
            var now = new Date();
            var currentHour = now.getHours();
            var currentMinute = now.getMinutes();
            var currentTime = currentHour + (currentMinute / 60);
            
            // Waktu kerja: 06:00 sampai 20:00
            if (currentTime < 6 || currentTime > 20) {
                if (waktuError) {
                    waktuError.innerHTML = '<i class="ri-time-line"></i> Absensi hanya dapat dilakukan antara jam 06:00 - 20:00 WIB';
                }
                return false;
            } else {
                if (waktuError) {
                    waktuError.innerHTML = '';
                }
                return true;
            }
        @else
            return true; // Supervisor dan petugas keamanan bisa absen kapan saja
        @endif
    }
    
    // Fungsi untuk enable tombol setelah lokasi didapat
    function checkAndEnableButton() {
        // Cek waktu terlebih dahulu
        if (!checkWorkingHours()) {
            btnDatang.disabled = true;
            btnPulang.disabled = true;
            btnDatang.title = 'Absensi hanya dapat dilakukan antara jam 06:00 - 20:00 WIB';
            btnPulang.title = 'Absensi hanya dapat dilakukan antara jam 06:00 - 20:00 WIB';
            return;
        }
        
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
})();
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
});
</script>
@endpush
@stop 