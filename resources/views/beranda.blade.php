@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <div class="hero-section bg-success text-white rounded-3 shadow p-5 mb-5">
            <h1 class="display-4 fw-bold">Bantu Sesama, Ubah Dunia</h1>
            <p class="lead">Platform donasi digital yang aman, transparan, dan terpercaya untuk menyalurkan kebaikan Anda.</p>
            <a href="{{ route('donasi.create') }}" class="btn btn-light btn-lg px-5 mt-3 fw-bold text-success">Donasi Sekarang</a>
        </div>
        
        <div class="row text-start mt-5">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h3 class="text-success">Mudah</h3>
                    <p>Isi data singkat, pilih kategori, dan kirim donasi Anda dalam hitungan menit.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h3 class="text-success">Transparan</h3>
                    <p>Setiap donasi yang masuk tercatat secara sistematis dalam laporan riwayat donasi.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h3 class="text-success">Bermanfaat</h3>
                    <p>Pilih kategori yang tepat untuk memastikan donasi Anda sampai ke pihak yang membutuhkan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection