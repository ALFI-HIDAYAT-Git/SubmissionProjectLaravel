<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Anggota::create([
            'nama' => 'Ani',
        ]);

        Anggota::create([
            'nama' => 'Budi',
        ]);

        Anggota::create([
            'nama' => 'Citra',
        ]);

        Buku::create([
            'judul' => 'Pemrograman Web',
        ]);

        Buku::create([
            'judul' => 'Basis Data',
        ]);

        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 1,
            'tanggal_pinjam' => '2026-12-01',
        ]);

        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 2,
            'tanggal_pinjam' => '2026-12-02',
        ]);

        Peminjaman::create([
            'anggota_id' => 2,
            'buku_id' => 2,
            'tanggal_pinjam' => '2026-12-03',
        ]);
    }
}
// ```[cite: 2]

// ### Perintah Menjalankan di Terminal
// Setelah menyimpan file di atas, jalankan perintah berikut di folder proyek:

// ```bash
// php artisan migrate:fresh --seed
// ```[cite: 2]

// *(Pastikan nama tabel pada migrasi, model `Anggota`/`Buku`/`Peminjaman`, dan query di `PeminjamanController` sudah seragam—misalnya memakai `anggota`, `buku`, dan `peminjaman` seperti pada modul, atau `anggotas`, `bukus`, dan `peminjamen` sesuai migrasi yang Anda buat sebelumnya)*[cite: 2].

// Jika setelah menjalankan perintah ini data di `/inner` masih belum tampil atau muncul error lain, beri tahu saja beserta pesan error atau isi `PeminjamanController.php` Anda.