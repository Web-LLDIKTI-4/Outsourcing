# Line Chart Component - Dokumentasi

Komponen Blade reusable untuk membuat line chart menggunakan ApexCharts.

## Lokasi File
- Komponen: `resources/views/components/charts/line.blade.php`
- Contoh Penggunaan: `resources/views/examples/line-chart-examples.blade.php`

## Instalasi

ApexCharts sudah ditambahkan ke layout template (`resources/views/layouts/template.blade.php`):
```html
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
```

## Cara Penggunaan Dasar

### 1. Simple Line Chart

```blade
<x-charts.line 
    chartId="salesChart"
    :series="[
        [
            'name' => 'Penjualan',
            'data' => [30, 40, 35, 50, 49, 60, 70, 91, 125]
        ]
    ]"
    :categories="['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep']"
    title="Grafik Penjualan Bulanan"
    xaxisTitle="Bulan"
    yaxisTitle="Penjualan (Unit)"
/>
```

### 2. Multiple Lines Chart

```blade
<x-charts.line 
    chartId="comparisonChart"
    :series="[
        [
            'name' => 'Tim A',
            'data' => [28, 29, 33, 36, 32, 32, 33]
        ],
        [
            'name' => 'Tim B',
            'data' => [12, 11, 14, 18, 17, 13, 13]
        ]
    ]"
    :categories="['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']"
    title="Perbandingan Performa Tim"
    :markers="true"
/>
```

### 3. Area Chart (dengan fill)

```blade
<x-charts.line 
    chartId="areaChart"
    :series="[
        [
            'name' => 'Pengunjung',
            'data' => [31, 40, 28, 51, 42, 109, 100]
        ]
    ]"
    :categories="['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']"
    :fill="true"
    strokeCurve="smooth"
    :colors="['#71dd37']"
/>
```

## Penggunaan dengan Data dari Controller

### Controller:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kehadiran;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data dari database
        $kehadiran = Kehadiran::selectRaw('DATE(tanggal) as tanggal, COUNT(*) as jumlah')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->limit(7)
            ->get();
        
        $chartData = [
            'series' => [
                [
                    'name' => 'Kehadiran',
                    'data' => $kehadiran->pluck('jumlah')->toArray()
                ]
            ],
            'categories' => $kehadiran->pluck('tanggal')->toArray()
        ];
        
        return view('dashboard', compact('chartData'));
    }
}
```

### View (dashboard.blade.php):

```blade
@extends('layouts.template')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <x-charts.line 
                    chartId="attendanceChart"
                    height="400"
                    :series="$chartData['series']"
                    :categories="$chartData['categories']"
                    title="Grafik Kehadiran 7 Hari Terakhir"
                    xaxisTitle="Tanggal"
                    yaxisTitle="Jumlah Kehadiran"
                    :markers="true"
                    :colors="['#696cff']"
                />
            </div>
        </div>
    </div>
</div>
@endsection
```

## Parameter Lengkap

| Parameter | Tipe | Default | Deskripsi |
|-----------|------|---------|-----------|
| `chartId` | string | 'lineChart' | ID unik untuk chart |
| `height` | string | '350' | Tinggi chart dalam pixel |
| `series` | array | [] | **Required**. Data series chart |
| `categories` | array | [] | **Required**. Label sumbu X |
| `title` | string | null | Judul chart |
| `subtitle` | string | null | Subjudul chart |
| `xaxisTitle` | string | null | Label sumbu X |
| `yaxisTitle` | string | null | Label sumbu Y |
| `colors` | array | ['#696cff', '#8592a3', '#71dd37', '#ff3e1d'] | Warna untuk setiap series |
| `strokeWidth` | integer | 2 | Ketebalan garis |
| `strokeCurve` | string | 'smooth' | Tipe kurva: 'smooth', 'straight', 'stepline' |
| `dataLabelsEnabled` | boolean | false | Tampilkan nilai di setiap titik |
| `legendPosition` | string | 'bottom' | Posisi legend: 'top', 'right', 'bottom', 'left' |
| `gridShow` | boolean | true | Tampilkan grid |
| `toolbarShow` | boolean | true | Tampilkan toolbar (download, zoom, dll) |
| `zoomEnabled` | boolean | true | Aktifkan fitur zoom |
| `markers` | boolean | false | Tampilkan marker di setiap titik |
| `fill` | boolean | false | Aktifkan area fill untuk efek area chart |

## Format Data Series

Data series harus dalam format array dengan struktur:

```php
[
    [
        'name' => 'Nama Series 1',  // Label untuk series
        'data' => [10, 20, 30, 40]  // Array nilai data
    ],
    [
        'name' => 'Nama Series 2',
        'data' => [15, 25, 35, 45]
    ]
]
```

## Contoh Kustomisasi

### Custom Colors

```blade
<x-charts.line 
    chartId="customColorChart"
    :series="$data"
    :categories="$labels"
    :colors="['#696cff', '#ff3e1d', '#71dd37', '#ffab00']"
/>
```

### Stepline Chart (untuk data bertingkat)

```blade
<x-charts.line 
    chartId="stepChart"
    :series="$data"
    :categories="$labels"
    strokeCurve="stepline"
    :markers="true"
/>
```

### Dengan Data Labels dan tanpa Grid

```blade
<x-charts.line 
    chartId="cleanChart"
    :series="$data"
    :categories="$labels"
    :dataLabelsEnabled="true"
    :gridShow="false"
/>
```

### Legend di Atas

```blade
<x-charts.line 
    chartId="topLegendChart"
    :series="$data"
    :categories="$labels"
    legendPosition="top"
/>
```

## Update Data Dinamis

Setiap chart instance disimpan dalam `window`, sehingga Anda bisa update data secara dinamis:

```javascript
// Contoh update data via AJAX
$.ajax({
    url: '/api/chart-data',
    success: function(response) {
        window['myChart_instance'].updateSeries(response.series);
        window['myChart_instance'].updateOptions({
            xaxis: {
                categories: response.categories
            }
        });
    }
});
```

## Tips & Best Practices

1. **Unique Chart ID**: Selalu gunakan `chartId` yang unik jika ada multiple chart di satu halaman
2. **Responsive**: Chart akan otomatis menyesuaikan dengan ukuran container
3. **Performance**: Untuk data besar (>1000 points), pertimbangkan pagination atau data aggregation
4. **Colors**: Gunakan color palette yang konsisten dengan brand/theme aplikasi
5. **Labels**: Berikan label yang jelas dan deskriptif untuk sumbu X dan Y

## Troubleshooting

### Chart tidak muncul?
- Pastikan ApexCharts library sudah di-load
- Cek console browser untuk error JavaScript
- Pastikan `@stack('scripts')` ada di layout template

### Data tidak muncul?
- Validasi format data series dan categories
- Pastikan array tidak kosong
- Cek tipe data (harus array, bukan collection)

### Chart terpotong?
- Tambahkan padding di container
- Sesuaikan `height` parameter
- Cek CSS container parent

## Lihat Juga

- [ApexCharts Documentation](https://apexcharts.com/docs/)
- [ApexCharts Demos](https://apexcharts.com/javascript-chart-demos/)

---

Dibuat untuk project: LLDIKTI IV - Outsourcing  
Terakhir diupdate: Maret 2026
