<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimKerja extends Model
{
    protected $table = "tim_kerja";
    protected $fillable = [
        'timkerja',
    ];

    public function jabatan () {
        return $this->hasMany(Jabatan::class, 'tim_kerja_id', 'id');
    }
}
