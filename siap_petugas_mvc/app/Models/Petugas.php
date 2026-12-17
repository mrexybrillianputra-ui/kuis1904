<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Petugas extends Model
{
    protected $fillable = ['nama','unit','is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
