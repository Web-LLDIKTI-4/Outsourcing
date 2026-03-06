<?php

namespace App\Exports;

use App\Models\LogHarian;
use App\Models\User;
use App\Models\Mentoring;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Auth;
use DB;

class LogHarianExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $isPegawai = Auth::user()->role == 'pegawai';

        // Jika id diberikan, export log harian detail untuk mahasiswa tersebut
        if ($isPegawai) {
            $logharian = LogHarian::where('user_id', Auth::id())
                ->orderBy('tanggal', 'asc')
                ->get();
            
            $user = User::where('id', Auth::id())->first();
            
            $data = $logharian->map(function ($item, $key) use ($user) {
                // Strip HTML tags dan decode HTML entities dari deskripsi
                $deskripsi = $item->deskripsi ?? '-';
                if ($deskripsi !== '-') {
                    $deskripsi = html_entity_decode(strip_tags($deskripsi));
                    $deskripsi = preg_replace('/\s+/', ' ', trim($deskripsi));
                }

                return [
                    'No' => $key + 1,
                    'Nama Pegawai' => $user ? $user->name : '-',
                    'Email' => $user ? $user->email : '-',
                    'Nomor Telepon' => $user ? $user->phone : '-',
                    'Tanggal' => $item->tanggal,
                    'Deskripsi' => $deskripsi,
                    'Volume' => $item->volume,
                    'Satuan' => $item->satuan,
                    'Tautan' => $item->tautan
                ];
            });

            return $data;
        }

        // Jika tidak ada id, export semua pegawai dengan jumlah hari
        $pegawaiIds = Mentoring::where('supervisor_id', Auth::id())
            ->pluck('pegawai_id')
            ->toArray();
        $logharian = User::whereIn('id', $pegawaiIds)->get();
        
        $data = $logharian->map(function ($item, $key) {
            return [
                'No' => $key + 1, 
                'Nama Pegawai' => $item->name, 
                'Email' => $item->email ?? '-',
                'Nomor Telepon' => $item->phone ?? '-',
                'Jumlah Log' => LogHarian::where('user_id', $item->id)
                    ->select(DB::raw('count(distinct tanggal) as count'))
                    ->value('count') ?? 0,
            ];
        });

        return $data;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Jika export per pegawai, gunakan heading detail
        if (Auth::user()->role == 'pegawai') {
            return [
                'No',
                'Nama Pegawai',
                'Email',
                'Nomor Telepon',
                'Tanggal',
                'Deskripsi',
                'Volume',
                'Satuan',
                'Tautan',
            ];
        }

        // Heading untuk export semua pegawai
        return [
            'No',
            'Nama Pegawai',
            'Email',
            'Nomor Telepon',
            'Jumlah Log',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        if (Auth::user()->role == 'pegawai') {
            $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getColumnDimension('F')->setAutosize(false);
            $sheet->getColumnDimension('F')->setWidth(150); // Set lebar kolom F untuk deskripsi
            $sheet->getColumnDimension('G')->setAutosize(false);
            $sheet->getColumnDimension('G')->setWidth(100); // Set lebar kolom G untuk KPI
            $sheet->getColumnDimension('H')->setAutosize(false);
            $sheet->getColumnDimension('H')->setWidth(100); // Set lebar kolom G untuk KPI
            $sheet->getColumnDimension('I')->setAutosize(false);
            $sheet->getColumnDimension('I')->setWidth(100); // Set lebar kolom G untuk KPI
        } else {
            $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('D')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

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
                
                // Format kolom NIM (C) sebagai teks agar tidak menjadi scientific notation
                $event->sheet->getDelegate()->getStyle('C' . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
                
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
