<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HasilAsesmen extends Model
{
    protected $fillable = ['kegiatan_id','kuis_id','petugas_id','nama_petugas','nilai','kkm','jawaban','attempt','submit_otomatis'];
    protected $casts = ['jawaban' => 'array','submit_otomatis' => 'boolean'];
    public function kuis() { return $this->belongsTo(Kuis::class); }
    public function kegiatan() { return $this->belongsTo(Kegiatan::class); }
}
