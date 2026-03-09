<?php

namespace App\Exports;

use App\Models\LogHarian;
use App\Models\User;
use App\Models\Mentoring;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Auth;


class LogHarianExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithEvents
{
    private $index = 0;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $role = Auth::user()->role;
        $userId = Auth::user()->id;

        // Filter berdasarkan role
        if ($role === 'admin') {
            // Admin: tampilkan semua log harian
            return LogHarian::with(['user.jabatan'])
                ->orderBy('tanggal', 'desc')
                ->get();
        } elseif ($role === 'supervisor') {
            // Supervisor: hanya log harian pegawai yang di-mentoring
            $pegawaiIds = Mentoring::where('supervisor_id', $userId)
                ->pluck('pegawai_id')
                ->toArray();
            
            return LogHarian::with(['user.jabatan'])
                ->whereIn('user_id', $pegawaiIds)
                ->orderBy('tanggal', 'desc')
                ->get();
        } else {
            // Pegawai: hanya log harian milik sendiri
            return LogHarian::with(['user.jabatan'])
                ->where('user_id', $userId)
                ->orderBy('tanggal', 'desc')
                ->get();
        }
    }

    /**
     * Menentukan judul kolom pada Excel
     *
     * @return array
     */
    public function headings(): array
    {
        if (in_array(Auth::user()->role, ['admin', 'supervisor'])) {
            return [
                'No',
                'Tanggal',
                'Nama Pegawai',
                'Jabatan',
                'Volume',
                'Satuan',
                'Deskripsi',
            ];
        }

        return [
            'No',
            'Tanggal',
            'Volume',
            'Satuan',
            'Deskripsi',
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
        
        // Jika role admin atau supervisor, tampilkan kolom lengkap dengan nama pegawai
        if (in_array(Auth::user()->role, ['admin', 'supervisor'])) {
            return [
                $this->index,
                $item->tanggal,
                $item->user->name ?? '-',
                $item->user->jabatan->jabatan ?? '-',
                $item->volume,
                $item->satuan,
                $item->deskripsi,
            ];
        }

        // Untuk pegawai, hanya tampilkan tanggal, volume, satuan, deskripsi
        return [
            $this->index,
            $item->tanggal,
            $item->volume,
            $item->satuan,
            $item->deskripsi,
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
