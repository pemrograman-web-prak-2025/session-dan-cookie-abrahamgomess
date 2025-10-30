@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $item->name }}</h2>
    @auth
        @if(auth()->user()->isAdmin())
            <div>
                <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('items.destroy', $item) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </div>
        @endif
    @endauth
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informasi Barang</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Kode Barang</th>
                        <td>{{ $item->code }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><span class="badge bg-secondary">{{ ucfirst($item->category) }}</span></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $item->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Total</th>
                        <td>{{ $item->quantity }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Tersedia</th>
                        <td>{{ $item->available_quantity }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $item->location ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $item->status === 'tersedia' ? 'success' : ($item->status === 'rusak' ? 'warning' : 'danger') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat Oleh</th>
                        <td>{{ $item->creator->name }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
