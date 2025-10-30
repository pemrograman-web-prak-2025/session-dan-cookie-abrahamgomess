@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<h2 class="mb-4">Edit Peminjaman</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Barang</label>
                    <input type="text" class="form-control" value="{{ $peminjaman->item->name }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Peminjam</label>
                    <input type="text" class="form-control" value="{{ $peminjaman->user->name }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="text" class="form-control" value="{{ $peminjaman->quantity }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="text" class="form-control" value="{{ $peminjaman->tanggal_pinjam }}" disabled>
                </div>

                <form action="{{ route('peminjamans.update', $peminjaman) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="tanggal_kembali_rencana" class="form-label">Tanggal Kembali Rencana</label>
                        <input type="date" class="form-control @error('tanggal_kembali_rencana') is-invalid @enderror" id="tanggal_kembali_rencana" name="tanggal_kembali_rencana" value="{{ old('tanggal_kembali_rencana', $peminjaman->tanggal_kembali_rencana) }}" required>
                        @error('tanggal_kembali_rencana')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="4">{{ old('catatan', $peminjaman->catatan) }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
