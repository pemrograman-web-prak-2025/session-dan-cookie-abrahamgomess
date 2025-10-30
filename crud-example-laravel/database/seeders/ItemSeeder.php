<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Elektronik
            [
                'name' => 'Laptop Dell XPS 13',
                'description' => 'Laptop gaming dengan spesifikasi tinggi',
                'code' => 'ELKT-001',
                'category' => 'elektronik',
                'quantity' => 5,
                'available_quantity' => 3,
                'location' => 'Ruang IT',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Proyektor Epson',
                'description' => 'Proyektor untuk presentasi',
                'code' => 'ELKT-002',
                'category' => 'elektronik',
                'quantity' => 3,
                'available_quantity' => 2,
                'location' => 'Ruang Meeting',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Kamera Canon EOS',
                'description' => 'Kamera DSLR profesional',
                'code' => 'ELKT-003',
                'category' => 'elektronik',
                'quantity' => 2,
                'available_quantity' => 1,
                'location' => 'Ruang Fotografi',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Speaker Bluetooth JBL',
                'description' => 'Speaker portabel dengan kualitas suara bagus',
                'code' => 'ELKT-004',
                'category' => 'elektronik',
                'quantity' => 4,
                'available_quantity' => 2,
                'location' => 'Ruang Audio',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            // Furniture
            [
                'name' => 'Meja Kerja Minimalis',
                'description' => 'Meja kerja dengan desain modern',
                'code' => 'FURN-001',
                'category' => 'furniture',
                'quantity' => 10,
                'available_quantity' => 7,
                'location' => 'Gudang Furniture',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Kursi Ergonomis',
                'description' => 'Kursi kantor dengan sandaran punggung',
                'code' => 'FURN-002',
                'category' => 'furniture',
                'quantity' => 15,
                'available_quantity' => 10,
                'location' => 'Gudang Furniture',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Lemari Arsip',
                'description' => 'Lemari untuk menyimpan dokumen',
                'code' => 'FURN-003',
                'category' => 'furniture',
                'quantity' => 5,
                'available_quantity' => 3,
                'location' => 'Gudang Furniture',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Rak Buku Kayu',
                'description' => 'Rak buku dengan 5 tingkat',
                'code' => 'FURN-004',
                'category' => 'furniture',
                'quantity' => 8,
                'available_quantity' => 5,
                'location' => 'Gudang Furniture',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            // Alat Tulis
            [
                'name' => 'Printer HP LaserJet',
                'description' => 'Printer laser untuk kantor',
                'code' => 'ALAT-001',
                'category' => 'alat_tulis',
                'quantity' => 3,
                'available_quantity' => 2,
                'location' => 'Ruang Administrasi',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Scanner Dokumen',
                'description' => 'Scanner untuk digitalisasi dokumen',
                'code' => 'ALAT-002',
                'category' => 'alat_tulis',
                'quantity' => 2,
                'available_quantity' => 1,
                'location' => 'Ruang Administrasi',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Mesin Fotokopi',
                'description' => 'Mesin fotokopi warna',
                'code' => 'ALAT-003',
                'category' => 'alat_tulis',
                'quantity' => 1,
                'available_quantity' => 1,
                'location' => 'Ruang Fotokopi',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Stapler Besar',
                'description' => 'Stapler untuk dokumen tebal',
                'code' => 'ALAT-004',
                'category' => 'alat_tulis',
                'quantity' => 20,
                'available_quantity' => 15,
                'location' => 'Ruang Administrasi',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            // Lainnya
            [
                'name' => 'Whiteboard Besar',
                'description' => 'Whiteboard untuk brainstorming',
                'code' => 'LAIN-001',
                'category' => 'lainnya',
                'quantity' => 6,
                'available_quantity' => 4,
                'location' => 'Ruang Meeting',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
            [
                'name' => 'Flip Chart Stand',
                'description' => 'Stand untuk flip chart',
                'code' => 'LAIN-002',
                'category' => 'lainnya',
                'quantity' => 4,
                'available_quantity' => 3,
                'location' => 'Ruang Meeting',
                'status' => 'tersedia',
                'created_by' => 1,
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
