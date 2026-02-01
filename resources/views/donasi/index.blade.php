@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Riwayat Donasi Terbaru</h2>
        <a href="{{ route('donasi.create') }}" class="btn btn-primary">
            Donasi Sekarang
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Donatur</th>
                            <th>Kategori</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th class="pe-4">Pesan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $key => $item)
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->donatur->nama_donatur }}
                                <br>
                                <small class="text-muted">{{ $item->donatur->email }}</small>
                            </td>
                            <td>{{ $item->kategori->nama_kategori }}</td>
                            <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_donasi)->translatedFormat('d F Y') }}</td>
                            <td class="pe-4">{{ $item->pesan ?: '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-2x mb-3"></i>
                                    <p class="mb-0">Belum ada data donasi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection