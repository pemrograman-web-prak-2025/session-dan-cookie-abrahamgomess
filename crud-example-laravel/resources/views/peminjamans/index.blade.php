@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Peminjaman</h2>
    <a href="{{ route('peminjamans.create') }}" class="btn btn-primary">Buat Peminjaman Baru</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $peminjaman)
                    <tr>
                        <td>{{ $peminjaman->user->name }}</td>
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
                                @if(auth()->user()->isAdmin() || auth()->user()->id === $peminjaman->user_id)
                                    <!-- Tambah tombol Edit untuk peminjaman yang masih dipinjam -->
                                    <a href="{{ route('peminjamans.edit', $peminjaman) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="{{ route('peminjamans.return', $peminjaman) }}" class="btn btn-sm btn-success">Kembalikan</a>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $peminjamans->links() }}
        </div>
    </div>
</div>
@endsection
