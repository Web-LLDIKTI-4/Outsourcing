<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = "jabatan";
    protected $fillable = [
        'tim_kerja_id',
        'jabatan',
    ];

    public function timKerja () {
        return $this->hasOne(TimKerja::class, 'id', 'tim_kerja_id');
    }
}
