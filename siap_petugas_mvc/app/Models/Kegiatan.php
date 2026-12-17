<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $fillable = ['nama', 'kode_akses', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function kuis() { return $this->hasMany(Kuis::class); }
}
