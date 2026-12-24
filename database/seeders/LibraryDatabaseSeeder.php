<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LibraryDatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder database perpustakaan (Urutan: User -> Category -> Book -> Loan).
     */
    public function run(): void
    {
        // 1. Akun Admin / Petugas
        User::create([
            'name'        => 'Petugas Admin',
            'email'       => 'admin@perpus.local',
            'password'    => Hash::make('password123'),
            'role'        => 'admin',
            'member_code' => 'ADM-001',
            'phone'       => '081234567890',
            'address'     => 'Ruang Layanan Perpustakaan Pusat',
        ]);

        // 2. Akun Member Normal (Sesuai Skenario Uji Utama)
        $memberNormal = User::create([
            'name'        => 'Siswa Percobaan',
            'email'       => 'member@perpus.local',
            'password'    => Hash::make('password123'),
            'role'        => 'member',
            'member_code' => 'MBR-2026-001',
            'phone'       => '081298765432',
            'address'     => 'Jl. Pendidikan No. 10',
        ]);

        // 3. Akun Member Tambahan (Untuk Uji Kasus Terlambat / Overdue)
        $memberOverdue = User::create([
            'name'        => 'Budi Santoso',
            'email'       => 'budi@perpus.local',
            'password'    => Hash::make('password123'),
            'role'        => 'member',
            'member_code' => 'MBR-2026-002',
            'phone'       => '081355556666',
            'address'     => 'Jl. Cendekia No. 25',
        ]);

        // 4. Data Kategori Buku
        $catTI = Category::create([
            'name' => 'Teknologi Informasi',
            'slug' => 'teknologi-informasi',
        ]);

        $catSains = Category::create([
            'name' => 'Sains & Matematika',
            'slug' => 'sains-matematika',
        ]);

        // 5. Data Koleksi Buku
        // Buku 1: Stok 2 (Sesuai panduan uji end-to-end)
        $bookWeb = Book::create([
            'category_id' => $catTI->id,
            'title'       => 'Dasar Pemrograman Web Modern',
            'author'      => 'Ahmad Wijaya',
            'publisher'   => 'Informatika Press',
            'year'        => 2024,
            'isbn'        => '978-602-001-1',
            'stock'       => 2,
            'description' => 'Panduan lengkap membuat web dinamis.',
        ]);

        // Buku 2: Stok 3 (Untuk uji pinjam beberapa buku)
        $bookLaravel = Book::create([
            'category_id' => $catTI->id,
            'title'       => 'Rekayasa Sistem Informasi dengan Laravel',
            'author'      => 'Dr. Hendra Kusuma',
            'publisher'   => 'Tekno Media',
            'year'        => 2025,
            'isbn'        => '978-602-001-2',
            'stock'       => 3,
            'description' => 'Implementasi arsitektur MVC, Service Layer, dan pengujian otomatis.',
        ]);

        // Buku 3: Stok 1 (Untuk uji habis stok setelah 1x pinjam)
        Book::create([
            'category_id' => $catSains->id,
            'title'       => 'Metode Numerik & Komputasi Sains',
            'author'      => 'Prof. Bambang Sutrisno',
            'publisher'   => 'Graha Sains',
            'year'        => 2024,
            'isbn'        => '978-602-002-1',
            'stock'       => 1,
            'description' => 'Pengantar pemodelan matematika dan simulasi komputasi.',
        ]);

        // Buku 4: Stok 0 (Untuk uji validasi penolakan stok kosong)
        Book::create([
            'category_id' => $catSains->id,
            'title'       => 'Fisika Kuantum Lanjut',
            'author'      => 'Siti Rahmawati, M.Sc.',
            'publisher'   => 'Sains Nusantara',
            'year'        => 2023,
            'isbn'        => '978-602-002-2',
            'stock'       => 0,
            'description' => 'Buku referensi mekanika kuantum (contoh stok sedang habis).',
        ]);

        // 6. Contoh Transaksi Pinjaman Terlambat (Milik Budi Santoso)
        // Dipinjam 9 hari lalu, jatuh tempo 2 hari lalu -> Denda otomatis Rp 2.000 saat dikembalikan
        Loan::create([
            'user_id'     => $memberOverdue->id,
            'book_id'     => $bookLaravel->id,
            'loan_date'   => Carbon::today()->subDays(9),
            'due_date'    => Carbon::today()->subDays(2),
            'return_date' => null,
            'status'      => 'dipinjam',
            'fine'        => 0,
        ]);
    }
}
