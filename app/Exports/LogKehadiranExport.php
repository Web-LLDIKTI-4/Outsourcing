<?php

namespace App\Exports;

use App\Models\Kehadiran;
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

class LogKehadiranExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithEvents
{
    private $index = 0;
    private $userId;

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
     * Mengambil koleksi data dari model Kehadiran
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $role = Auth::user()->role;
        $currentUserId = Auth::user()->id;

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
            
            // Export data user tertentu
            return Kehadiran::with('user')
                ->where('user_id', $this->userId)
                ->orderBy('tanggal', 'desc')
                ->get();
        }

        // Jika tidak ada user_id, gunakan filter role seperti biasa
        // Filter berdasarkan role
        if ($role === 'admin') {
            // Admin: tampilkan semua kehadiran
            return Kehadiran::join('users', 'kehadiran.user_id', '=', 'users.id')
                ->select('kehadiran.*')
                ->with('user')
                ->orderBy('kehadiran.tanggal', 'desc')
                ->orderBy('users.name', 'asc')
                ->get();
        } elseif ($role === 'supervisor') {
            // Supervisor: hanya kehadiran pegawai yang di-mentoring
            $pegawaiIds = Mentoring::where('supervisor_id', $currentUserId)
                ->pluck('pegawai_id')
                ->toArray();
            
            return Kehadiran::join('users', 'kehadiran.user_id', '=', 'users.id')
                ->select('kehadiran.*')
                ->whereIn('kehadiran.user_id', $pegawaiIds)
                ->with('user')
                ->orderBy('kehadiran.tanggal', 'desc')
                ->orderBy('users.name', 'asc')
                ->get();
        } else {
            // Pegawai: hanya kehadiran milik sendiri
            return Kehadiran::with('user')
                ->where('user_id', $currentUserId)
                ->orderBy('tanggal', 'desc')->get();
        }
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
                'Status Kehadiran',
                'Jam Masuk',
                'Jam Pulang',
            ];
        }

        // Jika tidak ada user_id (export semua), tampilkan dengan nama pegawai
        return [
            'No',
            'Tanggal',
            'Nama Pegawai',
            'Status Kehadiran',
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
        
        // Format waktu
        $waktuMasuk = $item->waktu_masuk ? date("H:i:s", strtotime($item->waktu_masuk)) : '-';
        $waktuPulang = $item->waktu_pulang ? date("H:i:s", strtotime($item->waktu_pulang)) : '-';
        
        // Format status
        $status = ucfirst($item->status ?? '-');
        
        // Jika ada user_id (export untuk user tertentu), tampilkan format sederhana
        if ($this->userId) {
            return [
                $this->index,
                date("d-m-Y", strtotime($item->tanggal)),
                $status,
                $waktuMasuk,
                $waktuPulang,
            ];
        }

        // Jika tidak ada user_id (export semua), tampilkan dengan nama pegawai
        return [
            $this->index,
            date("d-m-Y", strtotime($item->tanggal)),
            $item->user->name ?? '-',
            $status,
            $waktuMasuk,
            $waktuPulang,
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
