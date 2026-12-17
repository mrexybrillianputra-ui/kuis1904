<?php
namespace App\Http\Controllers;
use App\Models\Kegiatan;
use App\Models\Petugas;
use Illuminate\Http\Request;

class PublikController extends Controller
{
    public function index()
    {
        return view('publik.index', ['kegiatan'=>Kegiatan::where('is_active',true)->get(), 'petugas'=>Petugas::where('is_active',true)->orderBy('nama')->get()]);
    }
    public function akses(Request $request)
    {
        $data=$request->validate(['kegiatan_id'=>'required|exists:kegiatan,id','petugas_id'=>'required|exists:petugas,id','kode_akses'=>'required|string']);
        $kegiatan=Kegiatan::where('id',$data['kegiatan_id'])->where('is_active',true)->firstOrFail();
        if (!hash_equals($kegiatan->kode_akses, $data['kode_akses'])) return back()->withErrors(['akses'=>'Kode akses kegiatan tidak sesuai.'])->withInput();
        $request->session()->put('publik_kegiatan_id',$kegiatan->id);
        $request->session()->put('publik_petugas_id',$data['petugas_id']);
        return redirect()->route('asesmen.mulai');
    }
}
