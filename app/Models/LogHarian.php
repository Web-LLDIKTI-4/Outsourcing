<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogHarian extends Model
{
    protected $table = 'log_harian';
    protected $guarded = [];
    protected $fillable = ['user_id', 'tanggal', 'deskripsi', 'volume', 'satuan', 'tautan'];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
