@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detail Peminjaman</h2>
    @if($peminjaman->status === 'dipinjam')
        @if(auth()->user()->isAdmin() || auth()->user()->id === $peminjaman->user_id)
            <a href="{{ route('peminjamans.return', $peminjaman) }}" class="btn btn-success">Kembalikan Barang</a>
        @endif
    @endif
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informasi Peminjaman</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Peminjam</th>
                        <td>{{ $peminjaman->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Barang</th>
                        <td>{{ $peminjaman->item->name }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $peminjaman->quantity }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kembali Rencana</th>
                        <td>{{ $peminjaman->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                    </tr>
                    @if($peminjaman->tanggal_kembali_aktual)
                        <tr>
                            <th>Tanggal Kembali Aktual</th>
                            <td>{{ $peminjaman->tanggal_kembali_aktual->format('d/m/Y') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $peminjaman->status === 'dipinjam' ? 'warning' : ($peminjaman->status === 'dikembalikan' ? 'success' : 'danger') }}">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </td>
                    </tr>
                    @if($peminjaman->catatan)
                        <tr>
                            <th>Catatan</th>
                            <td>{{ $peminjaman->catatan }}</td>
                        </tr>
                    @endif
                    @if($peminjaman->catatan_pengembalian)
                        <tr>
                            <th>Catatan Pengembalian</th>
                            <td>{{ $peminjaman->catatan_pengembalian }}</td>
                        </tr>
                    @endif
                    @if($peminjaman->approver)
                        <tr>
                            <th>Disetujui Oleh</th>
                            <td>{{ $peminjaman->approver->name }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('peminjamans.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
