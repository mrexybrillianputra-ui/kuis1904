<?php
namespace App\Http\Controllers;
use App\Models\Kuis;
use App\Models\Petugas;
use App\Models\HasilAsesmen;
class ControlController extends Controller
{
    public function dashboard()
    {
        return view('control.dashboard', [
            'kuis'=>Kuis::count(), 'petugas'=>Petugas::where('is_active',true)->count(),
            'hasil'=>HasilAsesmen::count(),
        ]);
    }
}
