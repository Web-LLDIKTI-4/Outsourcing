(function() {
    // ==========================================
    // 1. DEKLARASI VARIABEL & KONFIGURASI
    // ==========================================
    
    // Elemen DOM
    var btnTambahLog = document.getElementById('btnTambahLog');
    var lokasiStatus = document.getElementById('lokasi_status');
    var waktuError = document.getElementById('waktu_error');
    var btnDatang = document.getElementById('btnSubmit_form-datang');
    var btnPulang = document.getElementById('btnSubmit_form-pulang');
    
    // Exit early jika elemen tidak ada (misalnya untuk admin atau sudah izin)
    if (!btnDatang || !btnPulang || !lokasiStatus) {
        return;
    }
    
    // Data user dari backend
    var userId = window.appConfig.userId;
    var userRole = window.appConfig.userRole;
    var userJabatan = window.appConfig.userJabatan;
    var userHariKerja = window.appConfig.userHariKerja;
    
    // Cek apakah user dikecualikan dari validasi 
    // User ID 12: dikecualikan dari validasi lokasi DAN waktu
    // Petugas Keamanan: dikecualikan dari validasi waktu saja, TETAP validasi lokasi
    var isExemptFromTimeValidation = userId === 12 || (userRole === 'pegawai' && userJabatan === 'petugas keamanan');
    var isExemptFromLocationValidation = userId === 12 || userHariKerja !== 'BDK';
    
    // Status aplikasi
    var isWithinRadius = false;          // Status apakah dalam radius kantor
    var radiusChecked = false;           // Status apakah sudah dicek radius
    var isAccuracyValid = true;          // Status apakah akurasi GPS valid
    var currentAccuracy = 0;             // Nilai akurasi GPS saat ini
    var originalDatangDisabled = btnDatang.disabled;  // Status awal tombol datang
    var originalPulangDisabled = btnPulang.disabled;  // Status awal tombol pulang
    var originalTambahLogDisabled = btnTambahLog ? btnTambahLog.disabled : false;  // Status awal tombol tambah log
    
    // Koordinat kantor (harus sama dengan LogkehadiranController)
    var officeLocations = [
        {
            name: 'LLDIKTI Wilayah IV',
            latitude: -6.899229922496319,
            longitude: 107.63771966096516
        },
        {
            name: 'Gedung Diklat LLDIKTI Wilayah IV',
            latitude: -6.933264174923097,
            longitude: 107.7706340116194
        },
        // {
        //     name: 'Kantor Lainnya (Testing)',
        //     latitude: -6.764732851485779,
        //     longitude: 108.27309700304878
        // }
    ];
    
    var RADIUS_MAX = 100; // Radius maksimal dalam meter
    var MAX_ACCURACY = 100; // Batas maksimal akurasi lokasi dalam meter untuk dianggap valid
    
    
    // ==========================================
    // 2. FUNGSI UTILITY (Perhitungan Jarak)
    // ==========================================
    
    /**
     * Menghitung jarak antara dua koordinat menggunakan Haversine formula
     * @returns {number} Jarak dalam meter
     */
    function calculateDistance(lat1, lng1, lat2, lng2) {
        var earthRadius = 6371000; // Radius bumi dalam meter
        var latFrom = lat1 * Math.PI / 180;
        var lngFrom = lng1 * Math.PI / 180;
        var latTo = lat2 * Math.PI / 180;
        var lngTo = lng2 * Math.PI / 180;
        
        var latDelta = latTo - latFrom;
        var lngDelta = lngTo - lngFrom;
        
        var a = Math.sin(latDelta / 2) * Math.sin(latDelta / 2) +
                Math.cos(latFrom) * Math.cos(latTo) *
                Math.sin(lngDelta / 2) * Math.sin(lngDelta / 2);
        
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        
        return earthRadius * c;
    }
    
    /**
     * Mencari kantor terdekat dari lokasi user
     * @returns {object} {office: {...}, distance: number} atau null
     */
    function findNearestOffice(userLat, userLng) {
        var nearest = null;
        var minDistance = Infinity;
        
        officeLocations.forEach(function(office) {
            var distance = calculateDistance(userLat, userLng, office.latitude, office.longitude);
            if (distance < minDistance) {
                minDistance = distance;
                nearest = {
                    office: office,
                    distance: distance
                };
            }
        });
        
        return nearest;
    }
    
    /**
     * Format jarak untuk ditampilkan
     * @returns {string} Contoh: "50 meter" atau "1.25 km"
     */
    function formatDistance(meters) {
        if (meters < 1000) {
            return Math.round(meters) + ' meter';
        } else {
            return (meters / 1000).toFixed(2) + ' km';
        }
    }
    
    
    // ==========================================
    // 3. FUNGSI VALIDASI
    // ==========================================
    
    /**
     * Cek apakah waktu saat ini dalam jam kerja (06:00 - 20:00 WIB)
     * @returns {boolean} true jika dalam jam kerja atau dikecualikan
     */
    function checkWorkingHours() {
        // Jika user dikecualikan dari validasi WAKTU (User ID 12 atau Petugas Keamanan)
        if (isExemptFromTimeValidation) {
            return true;
        }
        
        if (['pegawai'].indexOf(userRole) !== -1) {
            var now = new Date();
            var currentHour = now.getHours();
            var currentMinute = now.getMinutes();
            var currentTime = currentHour + (currentMinute / 60);
            
            // Waktu kerja: 06:00 sampai 20:00
            if (currentTime < 6 || currentTime > 20) {
                return false;
            }
            return true;
        } else {
            return true;
        }
    }
    
    /**
     * Cek apakah user dalam radius kantor
     * @returns {boolean} true jika dalam radius atau dikecualikan
     */
    function isLocationValid() {
        // Jika user dikecualikan dari validasi LOKASI (HANYA User ID 12)
        if (isExemptFromLocationValidation) {
            return true;
        }
        
        if (!radiusChecked) {
            return false; // Belum dicek, anggap tidak valid
        }
        return isWithinRadius;
    }
    
    
    // ==========================================
    // 4. FUNGSI UPDATE UI
    // ==========================================
    
    /**
     * Update status tombol berdasarkan semua kondisi
     */
    function updateButtonStates() {
        var canUseButtons = true;
        var errorMessage = '';
        
        // Prioritas 1: Cek jam kerja
        if (!checkWorkingHours()) {
            canUseButtons = false;
            errorMessage = '<i class="ri-time-line"></i> Absensi hanya dapat dilakukan antara jam 06:00 - 20:00 WIB';
        }
        // Prioritas 2: Cek akurasi
        else if (!isAccuracyValid) {
            return; // Biarkan tombol tetap disabled dengan pesan akurasi yang sudah ditampilkan di info jarak
            // canUseButtons = false;
            // errorMessage = '<i class="ri-radar-line"></i> Sinyal GPS lemah / Akurasi rendah (' + Math.round(currentAccuracy) + 'm). Cari ruang terbuka.';
        }
        // Prioritas 3: Cek radius (hanya jika jam kerja valid)
        else if (!isLocationValid()) {
            canUseButtons = false;
            if (radiusChecked) {
                errorMessage = '<i class="ri-map-pin-line"></i> Anda berada di luar radius kantor (maksimal ' + RADIUS_MAX + ' meter)';
            } else {
                errorMessage = '<i class="ri-loader-line"></i> Sedang memeriksa lokasi...';
            }
        }

        // Update pesan error
        if (waktuError) {
            waktuError.innerHTML = errorMessage;
            if (errorMessage) {
                waktuError.classList.add('text-danger');
            } else {
                waktuError.classList.remove('text-danger');
            }
        }
        
        // Update status tombol
        if (!canUseButtons) {
            // Disable semua tombol jika tidak memenuhi syarat
            btnDatang.disabled = true;
            btnPulang.disabled = true;
            btnDatang.title = errorMessage.replace(/<[^>]*>/g, ''); // Strip HTML untuk tooltip
            btnPulang.title = errorMessage.replace(/<[^>]*>/g, '');
            
            // Disable tombol tambah log jika ada
            if (btnTambahLog) {
                btnTambahLog.disabled = true;
                btnTambahLog.title = errorMessage.replace(/<[^>]*>/g, '');
            }
        } else {
            // Enable tombol sesuai status awal (logic izin/sakit/cuti & waktu absen)
            if (!originalDatangDisabled) {
                btnDatang.disabled = false;
                btnDatang.title = '';
            }
            if (!originalPulangDisabled) {
                btnPulang.disabled = false;
                btnPulang.title = '';
            }
            
            // Enable tombol tambah log jika ada dan sesuai status awal
            if (btnTambahLog && !originalTambahLogDisabled) {
                btnTambahLog.disabled = false;
                btnTambahLog.title = '';
            }
        }
    }
    
    /**
     * Update informasi jarak dan tampilan peta
     */
    function updateMapAndDistance(userLat, userLng) {
        var mapFrame = document.getElementById('map');
        var sistemKerjaInfo = document.getElementById('sistem_kerja_info');
        var distanceInfo = document.getElementById('distance_info');
        
        if (!mapFrame) {
            return;
        }
        
        // Jika user dikecualikan dari validasi LOKASI (HANYA user ID 12), langsung tampilkan peta tanpa validasi jarak
        if (isExemptFromLocationValidation) {
            radiusChecked = true;
            isWithinRadius = true;
            
            if (distanceInfo || sistemKerjaInfo) {
                if (userHariKerja === 'BDH') {
                    sistemKerjaInfo.innerHTML = '<i class="ri-home-2-line me-2"></i> Anda bekerja dari rumah (BDH)';
                } else if (userHariKerja === 'BDS') {
                    sistemKerjaInfo.innerHTML = '<i class="ri-global-line me-2"></i> Anda bekerja dari mana saja (BDS)';
                }
                sistemKerjaInfo.style.display = 'block';
                sistemKerjaInfo.classList.remove('alert-danger', 'alert-success');
                sistemKerjaInfo.classList.add('alert-info');
                distanceInfo.innerHTML = '<div class="d-flex flex-column"><small><i class="ri-information-line"></i> Anda dikecualikan dari validasi lokasi</small></div>';
                distanceInfo.style.display = 'block';
                distanceInfo.classList.remove('alert-danger', 'alert-success');
                distanceInfo.classList.add('alert-info');
            }
            
            var nearestForRoute = findNearestOffice(userLat, userLng);
            var destinationLat = nearestForRoute ? nearestForRoute.office.latitude : officeLocations[0].latitude;
            var destinationLng = nearestForRoute ? nearestForRoute.office.longitude : officeLocations[0].longitude;
            var mapUrl = 'https://maps.google.com/maps?saddr=' + userLat + ',' + userLng + '&daddr=' + destinationLat + ',' + destinationLng + '&ll=' + destinationLat + ',' + destinationLng + '&center=' + destinationLat + ',' + destinationLng + '&z=15&output=embed&travelmode=walking';
            mapFrame.src = mapUrl;
            mapFrame.style.display = 'block';
            return;
        }
        
        // Cari kantor terdekat
        var nearestData = findNearestOffice(userLat, userLng);
        
        if (nearestData && distanceInfo) {
            var distanceText = formatDistance(nearestData.distance);
            
            // Update status radius
            isWithinRadius = (nearestData.distance <= RADIUS_MAX);
            radiusChecked = true;
            
            // Update tampilan info jarak
            var nearestOfficeNameEl = document.getElementById('nearest_office_name');
            if (nearestOfficeNameEl) nearestOfficeNameEl.textContent = nearestData?.office?.name;
            
            var distanceTextEl = document.getElementById('distance_text');
            if (distanceTextEl) distanceTextEl.textContent = distanceText;
            
            var radiusStatus = document.getElementById('radius_status');
            
            if (radiusStatus) {
                if (isWithinRadius) {
                    radiusStatus.innerHTML = '<span class="badge bg-success"><i class="ri-check-line"></i> Dalam Radius</span>';
                    distanceInfo.classList.remove('alert-danger');
                    distanceInfo.classList.add('alert-success');
                } else {
                    radiusStatus.innerHTML = '<span class="badge bg-danger"><i class="ri-close-line"></i> Di Luar Radius (Maks. ' + RADIUS_MAX + 'm)</span>';
                    distanceInfo.classList.remove('alert-success');
                    distanceInfo.classList.add('alert-danger');
                }
            }
            
            distanceInfo.style.display = 'block';
        }
        
        // Tampilkan peta
        var mapUrl = 'https://maps.google.com/maps?saddr=' + userLat + ',' + userLng + '&daddr=' + nearestData.office.latitude + ',' + nearestData.office.longitude + '&ll=' + nearestData.office.latitude + ',' + nearestData.office.longitude + '&center=' + nearestData.office.latitude + ',' + nearestData.office.longitude + '&z=15&output=embed&travelmode=walking';
        mapFrame.src = mapUrl;
        mapFrame.style.display = 'block';
    }
    
    /**
     * Update status lokasi di UI
     */
    function updateLocationStatus(status, message, isError) {
        if (!lokasiStatus) return;
        
        lokasiStatus.innerHTML = message;
        lokasiStatus.classList.remove('text-info', 'text-success', 'text-danger');
        
        if (isError) {
            lokasiStatus.classList.add('text-danger');
        } else if (status === 'success') {
            lokasiStatus.classList.add('text-success');
        } else {
            lokasiStatus.classList.add('text-info');
        }
    }
    
    
    // ==========================================
    // 5. VALIDASI FORM SUBMIT
    // ==========================================
    
    /**
     * Validasi sebelum form di-submit
     * @returns {boolean} true jika valid, false jika tidak
     */
    function validateBeforeSubmit(btnElement) {
        // Validasi 1: Cek jam kerja
        if (!checkWorkingHours()) {
            alert('Absensi hanya dapat dilakukan antara jam 06:00 - 20:00 WIB');
            return false;
        }

        // Validasi 2: Cek akurasi
        // if (!isAccuracyValid) {
        //     alert('Sinyal GPS lemah / Akurasi rendah (' + Math.round(currentAccuracy) + ' meter). Silakan cari lokasi yang lebih terbuka agar GPS lebih akurat maksimal 100 meter.');
        //     return false;
        // }
        
        // Validasi 3: Cek radius
        if (!isLocationValid()) {
            alert('Anda berada di luar radius kantor (maksimal ' + RADIUS_MAX + ' meter dari kantor terdekat).');
            return false;
        }
        
        // Validasi 3: Cek koordinat sudah terisi
        var form = btnElement.closest('form');
        var lat = form.querySelector('[name="latitude"]').value;
        var lng = form.querySelector('[name="longitude"]').value;
        
        if (!lat || !lng) {
            alert('Lokasi belum terdeteksi. Pastikan GPS aktif dan izinkan akses lokasi.');
            return false;
        }
        
        return true;
    }
    
    // ==========================================
    // 7. INISIALISASI (Get User Location)
    // ==========================================
    
    // Disable tombol sementara saat mengambil lokasi
    if (!originalDatangDisabled) {
        btnDatang.disabled = true;
        btnDatang.title = 'Sedang mengambil lokasi...';
    }
    if (!originalPulangDisabled) {
        btnPulang.disabled = true;
        btnPulang.title = 'Sedang mengambil lokasi...';
    }
    if (btnTambahLog && !originalTambahLogDisabled) {
        btnTambahLog.disabled = true;
        btnTambahLog.title = 'Sedang mengambil lokasi...';
    }
    updateLocationStatus('loading', '<i class="ri-loader-line spin-icon"></i> Mengambil lokasi...', false);
    
    // Cek dukungan geolocation
    if (!navigator.geolocation) {
        btnDatang.disabled = true;
        btnPulang.disabled = true;
        updateLocationStatus('error', '<i class="ri-error-warning-line"></i> Browser tidak mendukung geolocation.', true);
        return;
    }
    
    // Ambil lokasi user
    navigator.geolocation.getCurrentPosition(
        // Success callback
        function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;
            var mapFrame = document.getElementById('map');
            var distanceInfo = document.getElementById('distance_info');

            // console.log("Lat:", position.coords.latitude);
            // console.log("Lng:", position.coords.longitude);
            // console.log("Accuracy (meter):", position.coords.accuracy);
            
            // Set koordinat ke hidden input
            var latDatang = document.getElementById('latitude-datang');
            var lngDatang = document.getElementById('longitude-datang');
            var latPulang = document.getElementById('latitude-pulang');
            var lngPulang = document.getElementById('longitude-pulang');
            
            if (latDatang) latDatang.value = userLat;
            if (lngDatang) lngDatang.value = userLng;
            if (latPulang) latPulang.value = userLat;
            if (lngPulang) lngPulang.value = userLng;
            
            // Simpan akurasi
            currentAccuracy = position.coords.accuracy;

            if (!isExemptFromLocationValidation) {
                if (currentAccuracy > MAX_ACCURACY) {
                    isAccuracyValid = false;
                    if (distanceInfo) {
                        distanceInfo.innerHTML = '<div class="d-flex flex-column"><small><i class="ri-alert-line"></i> Akurasi lokasi rendah (' + Math.round(currentAccuracy) + 'm). Pastikan lokasi GPS Anda memiliki sinyal yang baik, coba lakukan absensi di ruang yang lebih terbuka atau coba refresh halaman sampai keakuratan tercapai.</small></div>';
                        distanceInfo.style.display = 'block';
                        distanceInfo.classList.remove('alert-danger', 'alert-success', 'alert-info');
                        distanceInfo.classList.add('alert-warning');
                    }

                    var nearestForRoute = findNearestOffice(userLat, userLng);
                    var destinationLat = nearestForRoute ? nearestForRoute.office.latitude : officeLocations[0].latitude;
                    var destinationLng = nearestForRoute ? nearestForRoute.office.longitude : officeLocations[0].longitude;
                    var mapUrl = 'https://maps.google.com/maps?saddr=' + userLat + ',' + userLng + '&daddr=' + destinationLat + ',' + destinationLng + '&ll=' + destinationLat + ',' + destinationLng + '&center=' + destinationLat + ',' + destinationLng + '&z=15&output=embed&travelmode=walking';
                    if (mapFrame) {
                        mapFrame.src = mapUrl;
                        mapFrame.style.display = 'block';
                    }
                } else {
                    isAccuracyValid = true;
                }
            } else {
                isAccuracyValid = true;
            }
            
            // Update UI
            updateLocationStatus('success', '<i class="ri-map-pin-line text-success"></i> Lokasi terdeteksi', false);
            updateMapAndDistance(userLat, userLng);
            
            // Update status tombol berdasarkan semua validasi
            updateButtonStates();
        },
        // Error callback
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
            
            btnDatang.disabled = true;
            btnPulang.disabled = true;
            if (btnTambahLog) {
                btnTambahLog.disabled = true;
            }
            updateLocationStatus('error', '<i class="ri-error-warning-line"></i> ' + errorMsg, true);
        },
        // Options
        {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        }
    );
})();