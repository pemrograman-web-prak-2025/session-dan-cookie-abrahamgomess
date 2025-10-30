<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $peminjamans = [
            // Peminjaman aktif
            [
                'user_id' => 2,
                'item_id' => 1,
                'quantity' => 1,
                'tanggal_pinjam' => Carbon::now()->subDays(5),
                'tanggal_kembali_rencana' => Carbon::now()->addDays(5),
                'tanggal_kembali_aktual' => null,
                'status' => 'dipinjam',
                'catatan' => 'Untuk project client',
                'catatan_pengembalian' => null,
                'approved_by' => 1,
            ],
            [
                'user_id' => 3,
                'item_id' => 2,
                'quantity' => 1,
                'tanggal_pinjam' => Carbon::now()->subDays(3),
                'tanggal_kembali_rencana' => Carbon::now()->addDays(7),
                'tanggal_kembali_aktual' => null,
                'status' => 'dipinjam',
                'catatan' => 'Untuk presentasi',
                'catatan_pengembalian' => null,
                'approved_by' => 1,
            ],
            [
                'user_id' => 4,
                'item_id' => 5,
                'quantity' => 2,
                'tanggal_pinjam' => Carbon::now()->subDays(2),
                'tanggal_kembali_rencana' => Carbon::now()->addDays(10),
                'tanggal_kembali_aktual' => null,
                'status' => 'dipinjam',
                'catatan' => 'Untuk ruang meeting baru',
                'catatan_pengembalian' => null,
                'approved_by' => 1,
            ],
            // Peminjaman yang sudah dikembalikan
            [
                'user_id' => 2,
                'item_id' => 6,
                'quantity' => 1,
                'tanggal_pinjam' => Carbon::now()->subDays(20),
                'tanggal_kembali_rencana' => Carbon::now()->subDays(10),
                'tanggal_kembali_aktual' => Carbon::now()->subDays(9),
                'status' => 'dikembalikan',
                'catatan' => 'Untuk ruang kerja',
                'catatan_pengembalian' => 'Barang dalam kondisi baik',
                'approved_by' => 1,
            ],
            [
                'user_id' => 5,
                'item_id' => 9,
                'quantity' => 1,
                'tanggal_pinjam' => Carbon::now()->subDays(15),
                'tanggal_kembali_rencana' => Carbon::now()->subDays(5),
                'tanggal_kembali_aktual' => Carbon::now()->subDays(4),
                'status' => 'dikembalikan',
                'catatan' => 'Untuk print dokumen',
                'catatan_pengembalian' => 'Barang dalam kondisi baik',
                'approved_by' => 1,
            ],
            // Peminjaman hilang
            [
                'user_id' => 3,
                'item_id' => 3,
                'quantity' => 1,
                'tanggal_pinjam' => Carbon::now()->subDays(30),
                'tanggal_kembali_rencana' => Carbon::now()->subDays(20),
                'tanggal_kembali_aktual' => null,
                'status' => 'hilang',
                'catatan' => 'Untuk dokumentasi event',
                'catatan_pengembalian' => 'Barang hilang saat pengiriman',
                'approved_by' => 1,
            ],
        ];

        foreach ($peminjamans as $peminjaman) {
            Peminjaman::create($peminjaman);
        }
    }
}
