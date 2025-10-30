@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Barang</h2>
    @auth
        @if(auth()->user()->isAdmin())
            <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Barang</a>
        @endif
    @endauth
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Tersedia</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td><strong>{{ $item->code }}</strong></td>
                        <td>{{ $item->name }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($item->category) }}</span></td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->available_quantity }}</td>
                        <td>{{ $item->location ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status === 'tersedia' ? 'success' : ($item->status === 'rusak' ? 'warning' : 'danger') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-info">Detail</a>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('items.destroy', $item) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Tidak ada barang tersedia</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
