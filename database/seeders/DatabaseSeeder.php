<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Log::info('DatabaseSeeder@run called', [
            'trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10),
        ]);
        // Seed Admin
        Admin::firstOrCreate(
            ['username' => 'aura'],
            [
                'nama_admin' => 'Aura',
                'email' => 'diennistyaurazhira@gmail.com',
                'password' => 'aura031808',
                'role' => 'admin',
            ]
        );

        // Seed User (for Auth)
        User::firstOrCreate(
            ['username' => 'aura'],
            [
                'name' => 'Aura',
                'email' => 'diennistyaurazhira@gmail.com',
                'password' => bcrypt('aura031808'),
                'role' => 'admin',
            ]
        );

        // Seed Kategori
        $katTeknologi = Kategori::firstOrCreate(['nama_kategori' => 'Teknologi']);
        $katRomantis = Kategori::firstOrCreate(['nama_kategori' => 'Romantis/Remaja']);
        $katHoror = Kategori::firstOrCreate(['nama_kategori' => 'Horor']);
        $katFiksi = Kategori::firstOrCreate(['nama_kategori' => 'Fiksi']);
        $katKomedi = Kategori::firstOrCreate(['nama_kategori' => 'Komedi/Lucu']);

        // Seed Buku (15+ Books)
        
        // Teknologi
        Buku::firstOrCreate(['judul_buku' => 'Belajar Laravel 11'], [
            'id_kategori' => $katTeknologi->id_kategori,
            'pengarang' => 'Taylor Otwell',
            'penerbit' => 'Laravel Media',
            'tahun_terbit' => 2024,
            'stok' => 10,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Mastering React'], [
            'id_kategori' => $katTeknologi->id_kategori,
            'pengarang' => 'Kent C. Dodds',
            'penerbit' => 'O\'Reilly',
            'tahun_terbit' => 2023,
            'stok' => 5,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Clean Code'], [
            'id_kategori' => $katTeknologi->id_kategori,
            'pengarang' => 'Robert C. Martin',
            'penerbit' => 'Pearson',
            'tahun_terbit' => 2008,
            'stok' => 8,
        ]);

        // Romantis/Remaja
        Buku::firstOrCreate(['judul_buku' => 'Dilan 1990'], [
            'id_kategori' => $katRomantis->id_kategori,
            'pengarang' => 'Pidi Baiq',
            'penerbit' => 'Pastel Books',
            'tahun_terbit' => 2014,
            'stok' => 15,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Mariposa'], [
            'id_kategori' => $katRomantis->id_kategori,
            'pengarang' => 'Luluk HF',
            'penerbit' => 'Coconut Books',
            'tahun_terbit' => 2018,
            'stok' => 12,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Dear Nathan'], [
            'id_kategori' => $katRomantis->id_kategori,
            'pengarang' => 'Erisca Febriani',
            'penerbit' => 'Best Media',
            'tahun_terbit' => 2016,
            'stok' => 10,
        ]);

        // Horor
        Buku::firstOrCreate(['judul_buku' => 'Danur'], [
            'id_kategori' => $katHoror->id_kategori,
            'pengarang' => 'Risa Saraswati',
            'penerbit' => 'Bukune',
            'tahun_terbit' => 2011,
            'stok' => 8,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Sewu Dino'], [
            'id_kategori' => $katHoror->id_kategori,
            'pengarang' => 'Simpleman',
            'penerbit' => 'Bukune',
            'tahun_terbit' => 2019,
            'stok' => 7,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'KKN di Desa Penari'], [
            'id_kategori' => $katHoror->id_kategori,
            'pengarang' => 'Simpleman',
            'penerbit' => 'Bukune',
            'tahun_terbit' => 2019,
            'stok' => 9,
        ]);

        // Fiksi
        Buku::firstOrCreate(['judul_buku' => 'Laskar Pelangi'], [
            'id_kategori' => $katFiksi->id_kategori,
            'pengarang' => 'Andrea Hirata',
            'penerbit' => 'Bentang Pustaka',
            'tahun_terbit' => 2005,
            'stok' => 20,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Bumi Manusia'], [
            'id_kategori' => $katFiksi->id_kategori,
            'pengarang' => 'Pramoedya Ananta Toer',
            'penerbit' => 'Hasta Mitra',
            'tahun_terbit' => 1980,
            'stok' => 6,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Pulang'], [
            'id_kategori' => $katFiksi->id_kategori,
            'pengarang' => 'Leila S. Chudori',
            'penerbit' => 'KPG',
            'tahun_terbit' => 2012,
            'stok' => 5,
        ]);

        // Komedi/Lucu
        Buku::firstOrCreate(['judul_buku' => 'Kambing Jantan'], [
            'id_kategori' => $katKomedi->id_kategori,
            'pengarang' => 'Raditya Dika',
            'penerbit' => 'Gagas Media',
            'tahun_terbit' => 2005,
            'stok' => 11,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Koala Kumal'], [
            'id_kategori' => $katKomedi->id_kategori,
            'pengarang' => 'Raditya Dika',
            'penerbit' => 'Gagas Media',
            'tahun_terbit' => 2015,
            'stok' => 14,
        ]);
        Buku::firstOrCreate(['judul_buku' => 'Bajaj Bajuri'], [
            'id_kategori' => $katKomedi->id_kategori,
            'pengarang' => 'Tim Bajaj',
            'penerbit' => 'Media Cetak',
            'tahun_terbit' => 2004,
            'stok' => 4,
        ]);

        // Seed Siswa
        $siswa = Siswa::firstOrCreate(
            ['nis' => '12345'],
            [
                'nama_siswa' => 'Siswa Contoh',
                'kelas' => 'XII',
                'jurusan' => 'RPL',
                'password' => 'password123',
            ]
        );

        // Seed Sample Transactions
        $peminjaman1 = \App\Models\Peminjaman::firstOrCreate(
            ['id_siswa' => $siswa->id_siswa, 'tanggal_pinjam' => '2026-02-20'],
            [
                'tanggal_kembali' => '2026-02-27',
                'status' => 'Dipinjam',
            ]
        );

        if ($peminjaman1->wasRecentlyCreated) {
            \App\Models\DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman1->id_peminjaman,
                'id_buku' => 1, // Belajar Laravel
                'jumlah' => 1,
            ]);
            \App\Models\Buku::find(1)->decrement('stok');

            \App\Models\DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman1->id_peminjaman,
                'id_buku' => 4, // Dilan 1990
                'jumlah' => 1,
            ]);
            \App\Models\Buku::find(4)->decrement('stok');
        }

        $peminjaman2 = \App\Models\Peminjaman::firstOrCreate(
            ['id_siswa' => $siswa->id_siswa, 'tanggal_pinjam' => '2026-02-10'],
            [
                'tanggal_kembali' => '2026-02-17',
                'status' => 'Dikembalikan',
            ]
        );

        if ($peminjaman2->wasRecentlyCreated) {
            \App\Models\DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman2->id_peminjaman,
                'id_buku' => 10, // Danur
                'jumlah' => 1,
            ]);
        }
    }
}
