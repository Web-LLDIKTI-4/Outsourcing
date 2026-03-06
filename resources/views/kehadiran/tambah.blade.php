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
<div class="divider">
    <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
</div>
<span id="lokasi_status" class="text-info d-flex justify-content-center mb-2"><i class="ri-loader-4-line spin-icon"></i> Mengambil lokasi...</span>
<span id="waktu_error" class="text-danger d-flex justify-content-center mb-2"></span>
<span id="tanggal_error" class="text-danger d-flex justify-content-center"></span>
<div class="d-flex justify-content-center">
    <div class="row">
        <div class="col ">
            <form class="ajax-form" id="form-datang" method="post" action="{{ route('kehadiran.store') }}">
                @csrf
                @method('POST')

                <input type="hidden" name="mode" value="datang">
                <input type="hidden" name="latitude" id="latitude-datang">
                <input type="hidden" name="longitude" id="longitude-datang">
                <button type="submit" id="btnSubmit_form-datang" disabled @if($data && $data->waktu_masuk) data-already-filled="true" @endif class="btn btn-sm btn-primary"><i class="ri-time-line pe-1"></i> Datang</button>
            </form>
        </div>
        <div class="col">
            <form class="ajax-form" id="form-pulang" method="post" action="{{ route('kehadiran.store') }}">
                @csrf
                @method('POST')

                <input type="hidden" name="mode" value="pulang">
                <input type="hidden" name="latitude" id="latitude-pulang">
                <input type="hidden" name="longitude" id="longitude-pulang">
                <button type="submit" id="btnSubmit_form-pulang" disabled @if($data && $data->waktu_pulang) data-already-filled="true" @endif @if(!$data || !$data->waktu_masuk) data-no-checkin="true" @endif class="btn btn-sm btn-danger"> <i class="ri-time-line pe-1"></i> Pulang</button>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    var lokasiStatus = document.getElementById('lokasi_status');
    var btnDatang = document.getElementById('btnSubmit_form-datang');
    var btnPulang = document.getElementById('btnSubmit_form-pulang');
    
    // Fungsi untuk mengecek apakah tombol bisa dienable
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
                
                // Enable buttons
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
            // Clear previous errors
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