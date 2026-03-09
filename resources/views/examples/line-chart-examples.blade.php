{{-- 
    Contoh Penggunaan Komponen Line Chart
    File: resources/views/components/charts/line.blade.php
--}}

{{-- CONTOH 1: Basic Line Chart --}}
<x-charts.line 
    chartId="basicLineChart"
    :series="[
        [
            'name' => 'Sales',
            'data' => [30, 40, 35, 50, 49, 60, 70, 91, 125]
        ]
    ]"
    :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep']"
    title="Monthly Sales"
    xaxisTitle="Month"
    yaxisTitle="Sales (in units)"
/>

{{-- CONTOH 2: Multiple Line Chart with Markers --}}
<x-charts.line 
    chartId="multiLineChart"
    height="400"
    :series="[
        [
            'name' => 'Team A',
            'data' => [28, 29, 33, 36, 32, 32, 33]
        ],
        [
            'name' => 'Team B',
            'data' => [12, 11, 14, 18, 17, 13, 13]
        ]
    ]"
    :categories="['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']"
    title="Team Performance"
    subtitle="Weekly Comparison"
    :markers="true"
    :colors="['#696cff', '#ff3e1d']"
/>

{{-- CONTOH 3: Area Chart Effect (fill = true) --}}
<x-charts.line 
    chartId="areaChart"
    :series="[
        [
            'name' => 'Visitors',
            'data' => [31, 40, 28, 51, 42, 109, 100]
        ]
    ]"
    :categories="['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']"
    :fill="true"
    strokeCurve="smooth"
    :colors="['#71dd37']"
/>

{{-- CONTOH 4: Dengan Data dari Controller --}}
{{-- 
Controller:
public function index()
{
    $data = [
        'series' => [
            [
                'name' => 'Kehadiran',
                'data' => [65, 59, 80, 81, 56, 55, 40]
            ],
            [
                'name' => 'Izin',
                'data' => [28, 48, 40, 19, 86, 27, 90]
            ]
        ],
        'categories' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']
    ];
    
    return view('dashboard', compact('data'));
}

View:
--}}
<x-charts.line 
    chartId="attendanceChart"
    height="350"
    :series="$data['series']"
    :categories="$data['categories']"
    title="Laporan Kehadiran"
    xaxisTitle="Hari"
    yaxisTitle="Jumlah"
    :dataLabelsEnabled="true"
    :markers="true"
    strokeWidth="3"
/>

{{-- CONTOH 5: Stepline Chart --}}
<x-charts.line 
    chartId="steplineChart"
    :series="[
        [
            'name' => 'Status',
            'data' => [34, 44, 54, 21, 12, 43, 33, 23, 66]
        ]
    ]"
    :categories="['Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6', 'Q7', 'Q8', 'Q9']"
    strokeCurve="stepline"
    :markers="true"
/>

{{-- CONTOH 6: Custom Colors dan Legend Position --}}
<x-charts.line 
    chartId="customChart"
    :series="[
        ['name' => 'Product A', 'data' => [44, 55, 57, 56, 61, 58, 63]],
        ['name' => 'Product B', 'data' => [76, 85, 101, 98, 87, 105, 91]],
        ['name' => 'Product C', 'data' => [35, 41, 36, 26, 45, 48, 52]]
    ]"
    :categories="['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7']"
    :colors="['#696cff', '#ff3e1d', '#71dd37']"
    legendPosition="top"
    :gridShow="true"
    :zoomEnabled="false"
/>

{{-- 
PARAMETER YANG TERSEDIA:

chartId         => ID unik untuk chart (default: 'lineChart')
height          => Tinggi chart dalam pixel (default: '350')
series          => Array data series (required)
                   Format: [
                       ['name' => 'Series Name', 'data' => [values]],
                       ...
                   ]
categories      => Array label untuk sumbu X (required)
title           => Judul chart (optional)
subtitle        => Subjudul chart (optional)
xaxisTitle      => Label sumbu X (optional)
yaxisTitle      => Label sumbu Y (optional)
colors          => Array warna untuk series (default: ['#696cff', '#8592a3', '#71dd37', '#ff3e1d'])
strokeWidth     => Ketebalan garis (default: 2)
strokeCurve     => Tipe kurva: 'smooth', 'straight', 'stepline' (default: 'smooth')
dataLabelsEnabled => Tampilkan nilai di titik data (default: false)
legendPosition  => Posisi legend: 'top', 'right', 'bottom', 'left' (default: 'bottom')
gridShow        => Tampilkan grid (default: true)
toolbarShow     => Tampilkan toolbar (download, zoom, etc) (default: true)
zoomEnabled     => Aktifkan zoom (default: true)
markers         => Tampilkan marker di titik data (default: false)
fill            => Area chart effect dengan gradient (default: false)

CATATAN:
- Pastikan ApexCharts sudah di-include di layout utama
- Contoh CDN: <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
- Gunakan @stack('scripts') di layout untuk menampilkan script chart
--}}
