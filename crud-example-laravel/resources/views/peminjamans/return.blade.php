@extends('layouts.app')

@section('title', 'Kembalikan Barang')

@section('content')
<h2 class="mb-4">Kembalikan Barang</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informasi Peminjaman</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Barang</th>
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
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Pengembalian</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('peminjamans.storeReturn', $peminjaman) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="status_item" class="form-label">Kondisi Barang</label>
                        <select class="form-control @error('status_item') is-invalid @enderror" id="status_item" name="status_item" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                            <option value="hilang">Hilang</option>
                        </select>
                        @error('status_item')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="catatan_pengembalian" class="form-label">Catatan Pengembalian</label>
                        <textarea class="form-control @error('catatan_pengembalian') is-invalid @enderror" id="catatan_pengembalian" name="catatan_pengembalian" rows="4">{{ old('catatan_pengembalian') }}</textarea>
                        @error('catatan_pengembalian')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Konfirmasi Pengembalian</button>
                        <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
