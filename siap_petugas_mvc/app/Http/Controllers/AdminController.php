<?php
namespace App\Http\Controllers;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard() { return view('admin.dashboard', ['jumlah'=>Kegiatan::count()]); }
    public function index() { return view('admin.kegiatan', ['kegiatan'=>Kegiatan::latest()->get()]); }
    public function store(Request $request)
    {
        $data=$request->validate(['nama'=>'required|string|max:150','kode_akses'=>'nullable|string|max:100','is_active'=>'required|boolean']);
        $data['kode_akses']=$data['kode_akses'] ?: Str::upper(Str::random(10));
        Kegiatan::create($data);
        return redirect()->route('admin.kegiatan.index')->with('success','Kegiatan berhasil ditambahkan.');
    }
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data=$request->validate(['nama'=>'required|string|max:150','kode_akses'=>'required|string|max:100','is_active'=>'required|boolean']);
        $kegiatan->update($data);
        return redirect()->route('admin.kegiatan.index')->with('success','Kegiatan berhasil diperbarui.');
    }
    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('admin.kegiatan.index')->with('success','Kegiatan berhasil dihapus.');
    }
}
