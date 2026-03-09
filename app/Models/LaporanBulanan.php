<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanBulanan extends Model
{
    protected $table = 'laporan_bulanan';
    protected $guarded = [];
    protected $fillable = [
        'user_id',
        'tahun',
        'bulan',
        'deskripsi',
        'tautan'
    ];

    public function user () {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
