<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; 
class Kehadiran extends Model
{
    protected $table = 'kehadiran';

    protected $guarded = [];
    protected $with = ['user'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mentoring()
    {
        return $this->hasOne(Mentoring::class, 'pegawai_id', 'user_id');
    }
}