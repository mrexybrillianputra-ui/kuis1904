@extends('layouts.app')
@section('content')<main class="container"><section class="panel"><h1>Hasil asesmen</h1><p>Petugas: {{ $hasil->nama_petugas }}</p><h2>Nilai: {{ $hasil->nilai }}</h2><p>KKM: {{ $hasil->kkm }} · {{ $hasil->nilai >= $hasil->kkm?'Lulus':'Belum lulus' }}</p><a class="btn primary" href="{{ route('home') }}">Kembali ke beranda</a></section></main>@endsection
