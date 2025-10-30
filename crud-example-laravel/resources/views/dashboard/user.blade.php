@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Dashboard Saya</h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Peminjaman</h6>
                <h2 class="text-primary">{{ $myPeminjamans->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Peminjaman Aktif</h6>
                <h2 class="text-info">{{ $activePeminjamans->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Peminjaman Overdue</h6>
                <h2 class="text-danger">{{ $overduePeminjamans->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Riwayat Peminjaman Saya</h5>
        <a href="{{ route('peminjamans.create') }}" class="btn btn-sm btn-primary">Buat Peminjaman Baru</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myPeminjamans as $peminjaman)
                    <tr>
                        <td>{{ $peminjaman->item->name }}</td>
                        <td>{{ $peminjaman->quantity }}</td>
                        <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $peminjaman->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $peminjaman->status === 'dipinjam' ? 'warning' : ($peminjaman->status === 'dikembalikan' ? 'success' : 'danger') }}">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('peminjamans.show', $peminjaman) }}" class="btn btn-sm btn-info">Detail</a>
                            @if($peminjaman->status === 'dipinjam')
                                <a href="{{ route('peminjamans.return', $peminjaman) }}" class="btn btn-sm btn-success">Kembalikan</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Anda belum memiliki peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
