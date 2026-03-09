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
    private $userId;
    private $userLogCounts = [];

    /**
     * Constructor untuk menerima userId (opsional)
     * 
     * @param int|null $userId
     */
    public function __construct($userId = null)
    {
        $this->userId = $userId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $role = Auth::user()->role;
        $currentUserId = Auth::user()->id;

        $data = collect([]);

        // Jika user_id dikirim, export hanya untuk user tersebut
        if ($this->userId) {
            // Validasi akses: pastikan user berhak mengakses data user_id yang diminta
            if ($role === 'pegawai' && $currentUserId != $this->userId) {
                // Pegawai tidak bisa export data pegawai lain
                return collect([]);
            }
            
            if ($role === 'supervisor') {
                // Supervisor hanya bisa export data pegawai yang di-mentoring
                $pegawaiIds = Mentoring::where('supervisor_id', $currentUserId)
                    ->pluck('pegawai_id')
                    ->toArray();
                
                if (!in_array($this->userId, $pegawaiIds)) {
                    // User_id bukan pegawai yang di-mentoring
                    return collect([]);
                }
            }
            
            // Export data user tertentu - sort by tanggal ASC (chronological)
            $data = LogHarian::with(['user.jabatan'])
                ->where('user_id', $this->userId)
                ->orderBy('tanggal', 'asc')
                ->get();
        } else {
            // Jika tidak ada user_id, export summary per user (bukan per log)
            // Filter berdasarkan role
            if ($role === 'admin') {
                // Admin: tampilkan semua pegawai dengan jumlah log
                $data = User::with('jabatan')
                    ->where('role', 'pegawai')
                    ->withCount('logHarian')
                    ->orderBy('name', 'asc')
                    ->get();
            } elseif ($role === 'supervisor') {
                // Supervisor: hanya pegawai yang di-mentoring
                $pegawaiIds = Mentoring::where('supervisor_id', $currentUserId)
                    ->pluck('pegawai_id')
                    ->toArray();
                
                $data = User::with('jabatan')
                    ->whereIn('id', $pegawaiIds)
                    ->withCount('logHarian')
                    ->orderBy('name', 'asc')
                    ->get();
            } else {
                // Pegawai: hanya data milik sendiri
                $data = User::with('jabatan')
                    ->where('id', $currentUserId)
                    ->withCount('logHarian')
                    ->get();
            }
        }

        return $data;
    }

    /**
     * Menentukan judul kolom pada Excel
     *
     * @return array
     */
    public function headings(): array
    {
        // Jika ada user_id (export untuk user tertentu), tampilkan format sederhana
        if ($this->userId) {
            return [
                'No',
                'Tanggal',
                // 'Nama Pegawai',
                'Deskripsi',
                'Volume',
                'Satuan',
            ];
        }

        // Jika tidak ada user_id (export semua), tampilkan dengan nama pegawai dan jumlah
        return [
            'No',
            'Nama Pegawai',
            'Jabatan',
            'Jumlah',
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
        
        // Jika ada user_id (export untuk user tertentu), tampilkan format sederhana
        if ($this->userId) {
            // Strip HTML tapi pertahankan newline untuk Excel wrap text
            $deskripsi = strip_tags($item->deskripsi ?? '');
            $deskripsi = html_entity_decode($deskripsi, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $deskripsi = trim($deskripsi) ?: '-';

            return [
                $this->index,
                $item->tanggal,
                // $item->user->name ?? '-',
                $deskripsi,
                $item->volume,
                $item->satuan,
            ];
        }

        // Jika tidak ada user_id (export semua), tampilkan summary per user
        // $item adalah User model dengan log_harian_count
        return [
            $this->index,
            $item->name ?? '-',
            $item->jabatan->jabatan ?? '-',
            $item->log_harian_count ?? 0,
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

                // Enable wrap text untuk kolom deskripsi (kolom C) agar line break tampil
                if ($this->userId) {
                    $event->sheet->getDelegate()->getStyle('C2:C' . $highestRow)->getAlignment()->setWrapText(true);
                }
            },
        ];
    }
}
