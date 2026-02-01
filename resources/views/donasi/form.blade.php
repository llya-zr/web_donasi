@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-success">Lengkapi Form Donasi</h5>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Tampilkan pesan error validasi -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('donasi.store') }}" method="POST">
                        @csrf

                        <!-- Bagian Data Donatur -->
                        <h6 class="text-muted mb-3 fw-bold text-uppercase" style="font-size: 0.8rem;">Informasi Donatur</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama_donatur" 
                                   class="form-control @error('nama_donatur') is-invalid @enderror" 
                                   placeholder="Contoh: Budi Sudarsono" 
                                   value="{{ old('nama_donatur') }}" 
                                   required>
                            @error('nama_donatur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="email@contoh.com" 
                                       value="{{ old('email') }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Telepon *</label>
                                <input type="text" name="no_hp" 
                                       class="form-control @error('no_hp') is-invalid @enderror" 
                                       placeholder="08xxxxxxxxxx" 
                                       value="{{ old('no_hp') }}" 
                                       required>
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Bagian Data Donasi -->
                        <h6 class="text-muted mb-3 fw-bold text-uppercase mt-4" style="font-size: 0.8rem;">Informasi Donasi</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Kategori Donasi *</label>
                            <select name="kategori_id" 
                                    class="form-select @error('kategori_id') is-invalid @enderror" 
                                    required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('kategori_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nominal Donasi (Rp) *</label>
                            <input type="number" name="nominal" 
                                   class="form-control @error('nominal') is-invalid @enderror" 
                                   placeholder="100000" 
                                   min="1" 
                                   value="{{ old('nominal') }}" 
                                   required>
                            @error('nominal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum donasi: Rp 1</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tanggal Donasi *</label>
                            <input type="date" name="tanggal_donasi" 
                                   class="form-control @error('tanggal_donasi') is-invalid @enderror" 
                                   value="{{ old('tanggal_donasi', date('Y-m-d')) }}" 
                                   required>
                            @error('tanggal_donasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Pesan/Doa (Opsional)</label>
                            <textarea name="pesan" 
                                      class="form-control @error('pesan') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Tuliskan pesan atau doa Anda...">{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Kirim Donasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection