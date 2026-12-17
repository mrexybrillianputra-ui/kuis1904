<?php
namespace App\Http\Controllers;
use App\Models\Kuis;
use App\Models\Soal;
use App\Models\Petugas;
use App\Models\HasilAsesmen;
use Illuminate\Http\Request;

class AsesmenController extends Controller
{
    public function mulai(Request $request)
    {
        $kegiatanId=$request->session()->get('publik_kegiatan_id');
        $petugasId=$request->session()->get('publik_petugas_id');
        abort_unless($kegiatanId && $petugasId, 403, 'Silakan validasi kode akses terlebih dahulu.');
        $kuis=Kuis::where('kegiatan_id',$kegiatanId)->where('is_active',true)->where('deadline','>=',now())->with('soal')->get();
        return view('asesmen.mulai', ['kuis'=>$kuis,'petugas'=>Petugas::findOrFail($petugasId)]);
    }
    public function submit(Request $request)
    {
        $data=$request->validate(['kuis_id'=>'required|exists:kuis,id','jawaban'=>'array','jawaban.*'=>'nullable|integer','submit_otomatis'=>'nullable|boolean']);
        $kuis=Kuis::with('soal')->findOrFail($data['kuis_id']);
        abort_unless($request->session()->get('publik_kegiatan_id')===$kuis->kegiatan_id,403);
        $petugas=Petugas::findOrFail($request->session()->get('publik_petugas_id'));
        abort_if(!$kuis->is_active || $kuis->deadline < now(), 403, 'Kuis sudah tidak aktif atau melewati deadline.');
        $jawaban=$data['jawaban']??[]; $benar=0;
        foreach($kuis->soal as $i=>$soal) if(($jawaban[$soal->id]??null)===$soal->jawaban_benar) $benar++;
        $nilai=$kuis->soal->count() ? (int)round($benar/$kuis->soal->count()*100) : 0;
        $hasil=HasilAsesmen::create(['kegiatan_id'=>$kuis->kegiatan_id,'kuis_id'=>$kuis->id,'petugas_id'=>$petugas->id,'nama_petugas'=>$petugas->nama,'nilai'=>$nilai,'kkm'=>$kuis->kkm,'jawaban'=>$jawaban,'attempt'=>1,'submit_otomatis'=>(bool)($data['submit_otomatis']??false)]);
        return redirect()->route('asesmen.hasil',$hasil);
    }
    public function hasil(HasilAsesmen $hasil) { return view('asesmen.hasil',['hasil'=>$hasil->load('kuis.soal')]); }
}
