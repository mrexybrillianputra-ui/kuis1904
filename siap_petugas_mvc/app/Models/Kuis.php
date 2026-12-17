<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kuis extends Model
{
    protected $fillable = ['kegiatan_id','jenis','kkm','durasi_menit','deadline','is_active'];
    protected $casts = ['deadline' => 'datetime','is_active' => 'boolean'];
    public function kegiatan() { return $this->belongsTo(Kegiatan::class); }
    public function soal() { return $this->hasMany(Soal::class); }
}
