<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Soal extends Model
{
    protected $fillable = ['kuis_id','pertanyaan','opsi','jawaban_benar','pembahasan','urutan'];
    protected $casts = ['opsi' => 'array','jawaban_benar' => 'integer'];
    public function kuis() { return $this->belongsTo(Kuis::class); }
}
