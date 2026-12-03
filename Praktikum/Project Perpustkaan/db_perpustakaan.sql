-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2026 pada 03.58
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `year` year(4) NOT NULL,
  `isbn` varchar(30) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `cover` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id`, `category_id`, `title`, `author`, `publisher`, `year`, `isbn`, `stock`, `cover`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dasar Pemrograman Web Modern', 'Ahmad Wijaya', 'Informatika Press', '2024', '978-602-001-1', 2, NULL, 'Panduan lengkap membuat web dinamis.', '2026-11-19 18:07:14', '2026-11-19 18:07:14'),
(2, 1, 'Rekayasa Sistem Informasi dengan Laravel', 'Dr. Hendra Kusuma', 'Tekno Media', '2025', '978-602-001-2', 3, NULL, 'Implementasi arsitektur MVC, Service Layer, dan pengujian otomatis.', '2026-11-19 18:07:14', '2026-11-19 18:07:14'),
(3, 2, 'Metode Numerik & Komputasi Sains', 'Prof. Bambang Sutrisno', 'Graha Sains', '2024', '978-602-002-1', 1, NULL, 'Pengantar pemodelan matematika dan simulasi komputasi.', '2026-11-19 18:07:14', '2026-11-19 18:07:14'),
(4, 2, 'Fisika Kuantum Lanjut', 'Siti Rahmawati, M.Sc.', 'Sains Nusantara', '2023', '978-602-002-2', 0, NULL, 'Buku referensi mekanika kuantum (contoh stok sedang habis).', '2026-11-19 18:07:14', '2026-11-19 18:07:14'),
(5, 1, 'Pengantar Teknologi dan Informasi', 'Surya Hendraputra, Janner Simarmata, Fatimah Nur Arifah, Yo Ceng Giap, Sabrina Aulia Rahmah, Herlinah, Zelvi Gustiana, Oris Krianto Sulaiman, Dewa Putu Yudhi Ardiana, LM. Fajar Israwan, Ilham Djufri', 'Yayasan Kita Menulis', '2021', '978-623-342-306-9', 1, 'covers/gCtRg4z7Fkn5M8tgaWcinducvVbqOIEJujOgPdfC.png', 'Buku Pengantar Teknologi dan Informasi merupakan buku ajar dan referensi komprehensif yang membahas fundamental teknologi informasi, mulai dari sejarah perkembangan hingga penerapannya di era modern. Disusun secara sistematis ke dalam 11 bab, buku ini mengulas konsep dasar teknologi informasi, elemen sistem komputer (hardware, software, brainware), ragam perangkat input dan output (termasuk perangkat multimedia), representasi data dan sistem bilangan, serta penyusunan diagram alir (flowchart). Selain itu, pembahasan juga mencakup dasar-dasar jaringan komputer, arsitektur internet dan World Wide Web (WWW), konsep e-commerce (B2B, B2C, C2C, C2B, B2G, G2C), hingga ruang lingkup serta peran teknologi informasi di berbagai sektor masyarakat seperti pendidikan, bisnis, pemerintahan, dan kesehatan. Buku ini sangat relevan digunakan sebagai bahan ajar mahasiswa maupun referensi umum bagi siapa saja yang ingin memahami dasar-dasar teknologi informasi.', '2026-11-26 17:59:25', '2026-11-26 18:19:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Teknologi Informasi', 'teknologi-informasi', '2026-11-19 18:07:14', '2026-11-19 18:07:14'),
(2, 'Sains & Matematika', 'sains-matematika', '2026-11-19 18:07:14', '2026-11-19 18:07:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam',
  `fine` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `loan_date`, `due_date`, `return_date`, `status`, `fine`, `created_at`, `updated_at`) VALUES
(1, 4, 2, '2026-11-11', '2026-11-18', NULL, 'dipinjam', 0, '2026-11-19 18:07:14', '2026-11-19 18:07:14'),
(2, 3, 5, '2026-11-27', '2026-12-04', NULL, 'dipinjam', 0, '2026-11-26 18:19:02', '2026-11-26 18:19:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_11_19_145317_add_library_fields_to_users_table', 1),
(3, '2026_11_19_145430_create_categories_table', 1),
(4, '2026_11_19_145436_create_books_table', 1),
(5, '2026_11_19_145443_create_loans_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','member') NOT NULL DEFAULT 'member',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `member_code` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `member_code`, `phone`, `address`) VALUES
(1, 'Test User', 'test@example.com', '2026-11-19 18:07:12', '$2y$12$yKFQtBWFKYiIbvm2tQASNef3Wgr7T3.BGygISzslsx2o3Ph6lmj5y', 'member', 'hsyUMmDQjR', '2026-11-19 18:07:13', '2026-11-19 18:07:13', NULL, NULL, NULL),
(2, 'Petugas Admin', 'admin@perpus.local', NULL, '$2y$12$glE14FufYIkXRjCgrQYJ4.WP8Dj3ZxWr.2uPsBcWZU6cnsR6t0MzW', 'admin', 'CMaDQFiWbFwnstkswurGdEgvrWYWI0rN7D6NOSMN6PF4RVhqSvC2NPwRKMjG', '2026-11-19 18:07:13', '2026-11-19 18:07:13', 'ADM-001', '081234567890', 'Ruang Layanan Perpustakaan Pusat'),
(3, 'Siswa Percobaan', 'member@perpus.local', NULL, '$2y$12$qIiB7B6it9qbN7Eer/PMWO8sQoHHBsPJS8A61bCoIUtqP81bhrDgK', 'member', 'W0NdEsagNeJc8kExFjWw1TuhPMQs9c4nhGBn8xISo6EytRyLdTWKiigBr8lB', '2026-11-19 18:07:13', '2026-11-19 18:49:31', 'MBR-2026-001', '081298765432', 'Jl. Pendidikan No. 10'),
(4, 'Budi Santoso', 'budi@perpus.local', NULL, '$2y$12$KjgoEqRdyKf1O.ucEDEuROA5FJj2OqlfpuXcxqkpnNULpjdncIZxW', 'member', NULL, '2026-11-19 18:07:14', '2026-11-19 18:07:14', 'MBR-2026-002', '081355556666', 'Jl. Cendekia No. 25');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `books_isbn_unique` (`isbn`),
  ADD KEY `books_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_user_id_foreign` (`user_id`),
  ADD KEY `loans_book_id_foreign` (`book_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_member_code_unique` (`member_code`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
