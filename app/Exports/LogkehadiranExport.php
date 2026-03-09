<?php

namespace App\Exports;

use App\Models\Kehadiran;
use App\Models\Dplmentoring;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Auth;

class LogKehadiranExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithEvents
{
    private $index = 0;
    private $email;

    public function __construct($email = null)
    {
        $this->email = $email;
    }

    /**
     * Mengambil koleksi data dari model Kehadiran
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Jika email diberikan, filter berdasarkan email tersebut (untuk mahasiswa)
        if (Auth::check() && Auth::user()->role == 'pegawai') {
            return Kehadiran::where("user_id", Auth::user()->id)
                        ->orderBy('tanggal', 'desc')->get();
        } elseif (Auth::check() && Auth::user()->role == 'supervisor') {
            return Kehadiran::with('mentoring')
                        ->whereHas('mentoring', function ($query) {
                            $query->where('supervisor_id', Auth::user()->id);
                        })
                        ->orderBy('tanggal', 'desc')->get();
        } else {
            return Kehadiran::orderBy('tanggal', 'desc')->get();
        }
    }

    /**
     * Menentukan judul kolom pada Excel
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Mahasiswa',
            'Perguruan Tinggi',
            'Jam Masuk',
            'Jam Pulang',
        ];
    }

    /**
     * Memetakan data untuk setiap baris
     *
     * @param $item
     * @return array
     */
    public function map($item): array
    {
        $this->index++; // Increment index setiap kali map dipanggil
        return [
            $this->index,
            $item->tanggal,
            $item->mahasiswa->nama ?? '-',
            $item->mahasiswa->sp->nm_lemb ?? '-',
            $item->waktu_masuk,
            $item->waktu_pulang,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getRowDimension(1)->setRowHeight(20);
                
                // Add borders to all cells
                $highestRow = $event->sheet->getDelegate()->getHighestRow();
                $highestColumn = $event->sheet->getDelegate()->getHighestColumn();
                $range = 'A1:' . $highestColumn . $highestRow;
                
                $event->sheet->getDelegate()->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }
}
