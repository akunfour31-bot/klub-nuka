-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jun 2026 pada 13.58
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klub_nuka`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `health_metrics`
--

CREATE TABLE `health_metrics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `weight` decimal(5,2) NOT NULL COMMENT 'Berat badan dalam kg',
  `body_fat_percentage` decimal(5,2) DEFAULT NULL COMMENT 'Persentase lemak tubuh',
  `visceral_fat` int(11) DEFAULT NULL COMMENT 'Level lemak visceral (1-12)',
  `bone_mass` decimal(5,2) DEFAULT NULL COMMENT 'Massa tulang dalam kg',
  `muscle_mass` decimal(5,2) DEFAULT NULL COMMENT 'Massa otot dalam kg',
  `water_percentage` decimal(5,2) DEFAULT NULL COMMENT 'Kadar air tubuh dalam persen',
  `metabolic_age` int(11) DEFAULT NULL COMMENT 'Usia metabolisme dalam tahun',
  `physical_rating` enum('sangat_baik','baik','cukup','perlu_perbaikan') DEFAULT NULL COMMENT 'Penilaian fisik oleh Coach',
  `bmi` decimal(5,2) DEFAULT NULL COMMENT 'Body Mass Index — dihitung otomatis',
  `bmi_status` enum('kurus','normal','overweight','obesitas') DEFAULT NULL COMMENT 'Status BMI berdasarkan klasifikasi Asia',
  `bmr` decimal(7,2) DEFAULT NULL COMMENT 'Basal Metabolic Rate (Mifflin-St Jeor) dalam kkal',
  `notes` text DEFAULT NULL COMMENT 'Catatan / rekomendasi dari Coach',
  `checked_at` date NOT NULL COMMENT 'Tanggal pengecekan dilakukan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `health_metrics`
--

INSERT INTO `health_metrics` (`id`, `user_id`, `weight`, `body_fat_percentage`, `visceral_fat`, `bone_mass`, `muscle_mass`, `water_percentage`, `metabolic_age`, `physical_rating`, `bmi`, `bmi_status`, `bmr`, `notes`, `checked_at`, `created_at`, `updated_at`) VALUES
(27, 13, 78.50, 32.40, 9, 2.60, 43.10, 48.20, 38, 'perlu_perbaikan', 27.81, 'obesitas', 1740.00, '\"Fokus awal pada defisit kalori harian dan pengenalan olahraga kardio ringan 3x seminggu. Kurangi konsumsi gorengan dan penuhi target hidrasi minimal 3 liter air per hari.\"', '2026-06-09', '2026-06-09 03:24:05', '2026-06-09 03:24:05'),
(28, 13, 74.20, 28.10, 7, 2.60, 43.50, 51.50, 32, 'cukup', 26.29, 'overweight', 1697.00, '\"Progres sangat bagus! Lemak tubuh turun signifikan dan massa otot berhasil dipertahankan. Mulai kombinasikan latihan beban ringan (strength training) untuk mengencangkan otot.\"', '2026-06-09', '2026-06-09 03:27:25', '2026-06-09 03:27:25'),
(29, 13, 69.80, 23.50, 4, 2.70, 45.20, 55.80, 24, 'baik', 24.73, 'overweight', 1653.00, '\"Luar biasa, komposisi tubuh sudah masuk kategori ideal. Usia metabolisme bahkan lebih muda dari usia asli. Pertahankan pola makan tinggi protein dan lanjutkan program latihan beban intensif.\"', '2026-06-09', '2026-06-09 03:29:40', '2026-06-09 03:29:40'),
(30, 14, 48.00, 16.20, 1, 1.90, 33.50, 46.10, 18, 'perlu_perbaikan', 15.73, 'kurus', 1476.88, '\"Fokus pada surplus kalori sehat (clean bulking). Naikkan porsi protein dan karbohidrat kompleks. Targetkan latihan beban 3-4 kali seminggu untuk memicu pertumbuhan massa otot, batasi latihan kardio durasi lama.\"', '2026-06-09', '2026-06-09 03:36:36', '2026-06-09 03:36:36'),
(31, 14, 74.00, 28.00, 7, 2.60, 43.40, 51.60, 32, 'cukup', 24.25, 'overweight', 1736.88, 'Progres bulan ini mengalami fase plateau (stagnan). Perlu evaluasi kembali jurnal makanan harian (food diary) dan pastikan tidak ada kalori tersembunyi. Kita akan ubah variasi program latihan beban minggu depan untuk mengejutkan otot', '2026-06-09', '2026-06-09 03:38:42', '2026-06-09 03:38:42'),
(32, 14, 62.50, 18.50, 2, 2.40, 46.00, 58.20, 19, 'baik', 20.48, 'normal', 1621.88, '\"Kondisi fisik sangat prima dan atletis! Massa otot sangat baik dan kadar air optimal. Pertahankan pola makan seimbang saat ini (kalori maintenance) dan fokus pada peningkatan performa/kekuatan angkatan saat latihan.\"', '2026-06-09', '2026-06-09 03:41:04', '2026-06-09 03:41:04'),
(33, 15, 72.50, 26.80, 6, 2.50, 44.00, 49.50, 29, 'cukup', 21.89, 'normal', 1772.50, '\"Terjadi kenaikan lemak tubuh sebesar 3% akibat surplus kalori. Jangan berkecil hati, kita kembali ke jalur (back on track). Mulai minggu ini batasi \'cheat meal\' seminggu sekali dan naikkan intensitas latihan kardio pasca latihan beban.\"', '2026-06-09', '2026-06-09 03:43:28', '2026-06-09 03:43:28'),
(34, 15, 70.20, 26.50, 6, 2.40, 42.80, 45.20, 29, 'cukup', 21.19, 'normal', 1749.50, '\"Penurunan berat badan bulan ini semu karena yang turun adalah kadar air dan massa otot akibat dehidrasi kronis. Sangat disarankan memperbaiki waktu tidur (minimal 7 jam) dan wajib minum air putih minimal 3,5 liter per hari sebelum latihan.\"', '2026-06-09', '2026-06-09 03:45:43', '2026-06-09 03:45:43'),
(35, 15, 69.50, 28.20, 7, 2.40, 41.00, 47.00, 34, 'baik', 20.98, 'normal', 1742.50, '\"Selamat datang kembali pasca pemulihan! Penurunan massa otot adalah hal wajar karena sebulan penuh tidak ada stimulasi beban. Bulan ini kita fokus ke gerakan rehabilitatif dan pemulihan kekuatan (strength) menggunakan beban ringan atau resistance band terlebih dahulu.\"', '2026-06-09', '2026-06-09 03:47:35', '2026-06-09 03:47:35'),
(36, 16, 56.50, 31.20, 5, 2.00, 34.80, 46.50, 35, 'perlu_perbaikan', 17.06, 'kurus', 1597.50, '\"Kondisi tergolong skinny fat. Fokus utama bukan memotong porsi makan (defisit kalori ekstrem), melainkan rekomposisi tubuh (body recomposition). Naikkan asupan protein secara disiplin dan mulai rutin latihan beban untuk membentuk otot.\"', '2026-06-09', '2026-06-09 03:50:20', '2026-06-09 03:50:20'),
(37, 16, 68.20, 33.50, 6, 2.20, 40.50, 48.00, 33, 'cukup', 20.59, 'normal', 1714.50, NULL, '2026-06-09', '2026-06-09 03:51:54', '2026-06-09 03:51:54'),
(38, 16, 71.00, 24.20, 5, 2.50, 44.20, 51.00, 28, 'cukup', 21.43, 'normal', 1742.50, '\"Terdeteksi gejala over-training. Penurunan massa otot bulan ini disebabkan oleh kurangnya waktu istirahat (recovery). Wajib mengambil 2 hari istirahat total (rest day) dalam seminggu. Ingat, otot tumbuh saat kita tidur dan beristirahat, bukan saat berlatih tanpa henti.\"', '2026-06-09', '2026-06-09 03:53:37', '2026-06-09 03:53:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `recipient_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_02_171320_create_health_metrics_table', 1),
(5, '2026_06_05_065534_create_news_table', 1),
(6, '2026_06_05_082022_add_image_to_news_table', 2),
(7, '2026_06_07_072236_create_questionnaires_table', 3),
(8, '2026_06_07_072237_create_questionnaire_responses_table', 3),
(9, '2026_06_07_072237_create_questions_table', 3),
(10, '2026_06_07_072238_create_question_answers_table', 3),
(11, '2026_06_08_000000_create_messages_table', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `news`
--

CREATE TABLE `news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL COMMENT 'Path to news image/poster',
  `content` text NOT NULL,
  `category` enum('info','promo','event','tips') NOT NULL DEFAULT 'info',
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `news`
--

INSERT INTO `news` (`id`, `user_id`, `title`, `slug`, `image`, `content`, `category`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(24, 1, 'Pengumuman: Penyesuaian Jam Operasional Klub Nuka Selama Libur Nasional', 'pengumuman-penyesuaian-jam-operasional-klub-nuka-selama-libur-nasional', 'news/news_1781005898_6a27fe4a9b920.jpg', 'Halo member Klub Nuka yang berbahagia!\r\n\r\nKami dengan bangga mengumumkan bahwa Klub Nuka akan tetap mendampingi perjalanan sehat Anda selama periode libur nasional besok. Namun, terdapat sedikit penyesuaian pada jam operasional kami.\r\n\r\nPelayanan tatap muka dan konsultasi langsung di klub akan dibuka mulai pukul 08.00 hingga 16.00 WIB. Bagi Anda yang ingin melakukan restock menu sehat atau melakukan pengecekan kebugaran rutin, harap menyesuaikan dengan jadwal tersebut ya.\r\n\r\nTerima kasih atas perhatiannya, dan selamat menikmati waktu berkumpul bersama keluarga!', 'info', 1, '2026-06-09 04:09:17', '2026-06-09 04:09:17', '2026-06-09 04:51:39'),
(25, 1, 'Rahasia Tetap Bugar: Pentingnya Hidrasi dan Konsumsi Nutrisi Setelah Beraktivitas', 'rahasia-tetap-bugar-pentingnya-hidrasi-dan-konsumsi-nutrisi-setelah-beraktivitas', 'news/news_1781005878_6a27fe368ea59.jpg', 'Halo member Klub Nuka yang berbahagia!\r\n\r\nSering merasa lemas atau kurang fokus setelah beraktivitas seharian? Bisa jadi tubuh Anda kekurangan cairan daHalo member Klub Nuka yang berbahagia!\r\n\r\nSering merasa lemas atau kurang fokus setelah beraktivitas seharian? Bisa jadi tubuh Anda kekurangan cairan dan nutrisi penting. Menjaga hidrasi bukan hanya tentang minum air yang cukup, tetapi juga memastikan tubuh mendapatkan asupan mikro dan makro nutrisi yang seimbang.\r\n\r\nBerikut adalah tips sederhana yang bisa Anda terapkan mulai hari ini:\r\n\r\nMinum segelas air putih hangat saat bangun tidur untuk mengaktifkan metabolisme.\r\n\r\nKonsumsi minuman kaya protein atau teh herbal setelah berolahraga untuk membantu pemulihan otot.\r\n\r\nBatasi konsumsi gula berlebih di sore hari agar kualitas tidur malam Anda tetap terjaga.\r\n\r\nYuk, jaga investasi terbaik kita—yaitu kesehatan tubuh—bersama Klub Nuka!n nutrisi penting. Menjaga hidrasi bukan hanya tentang minum air yang cukup, tetapi juga memastikan tubuh mendapatkan asupan mikro dan makro nutrisi yang seimbang.\r\n\r\nBerikut adalah tips sederhana yang bisa Anda terapkan mulai hari ini:', 'tips', 1, '2026-06-09 04:10:21', '2026-06-09 04:10:21', '2026-06-09 04:51:19'),
(26, 1, 'Promo Sehat Hemat: Diskon 15% untuk Bundling Menu Nutrisi Kebutuhan Bulanan Anda', 'promo-sehat-hemat-diskon-15-untuk-bundling-menu-nutrisi-kebutuhan-bulanan-anda', 'news/news_1781005850_6a27fe1a87234.jpg', 'Halo member Klub Nuka yang berbahagia!\r\n\r\nKabar gembira untuk Anda yang ingin terus konsisten menjaga pola hidup sehat tanpa boncos! Bulan ini, Klub Nuka menghadirkan promo \"Healthy Routine Bundling\" khusus untuk seluruh member resmi kami.\r\n\r\nDapatkan potongan harga langsung sebesar 15% untuk setiap pembelian paket kombinasi minuman nutrisi harian dan suplemen kebugaran. Promo ini sangat cocok untuk mengamankan stok nutrisi Anda selama satu bulan penuh.\r\n\r\nSegera kunjungi dasbor member Anda atau hubungi admin klub untuk klaim promonya sebelum kehabisan!', 'promo', 1, '2026-06-09 04:10:59', '2026-06-09 04:10:59', '2026-06-09 04:50:51'),
(27, 1, 'Ikuti \"Nuka Healthy Sunday\": Sesi Senam Bersama dan Cek Komposisi Tubuh Gratis!', 'ikuti-nuka-healthy-sunday-sesi-senam-bersama-dan-cek-komposisi-tubuh-gratis', 'news/news_1781005073_6a27fb11ad553.jpg', 'Halo member Klub Nuka yang berbahagia!\r\n\r\nMari isi akhir pekan Anda dengan kegiatan yang produktif dan menyehatkan! Kami mengundang seluruh member untuk hadir dalam acara \"Nuka Healthy Sunday\" yang akan dilaksanakan pada:\r\n\r\nHari/Tanggal: Minggu besok\r\n\r\nWaktu: Pukul 06.30 WIB - Selesai\r\n\r\nLokasi: Area Terbuka Klub Nuka\r\n\r\nSelain sesi senam bugar bersama, Anda juga bisa menikmati fasilitas pengecekan komposisi tubuh (kadar lemak, massa otot, dan usia sel) secara Gratis selama acara berlangsung. Pastikan memakai pakaian olahraga terbaik Anda dan ajak juga keluarga tercinta!', 'event', 1, '2026-06-09 04:11:31', '2026-06-09 04:11:31', '2026-06-09 04:37:54');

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
-- Struktur dari tabel `questionnaires`
--

CREATE TABLE `questionnaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `closes_at` timestamp NULL DEFAULT NULL COMMENT 'Batas waktu pengisian, null = tidak terbatas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `questionnaires`
--

INSERT INTO `questionnaires` (`id`, `user_id`, `title`, `description`, `is_active`, `closes_at`, `created_at`, `updated_at`) VALUES
(2, 1, 'Kuesioner Kepuasan Layanan Member Juni 2026', 'Mohon luangkan waktu sejenak untuk mengisi kuesioner ini guna membantu kami meningkatkan kualitas layanan dan fasilitas bagi seluruh member.', 1, '2026-06-14 11:14:00', '2026-06-09 04:24:01', '2026-06-09 04:24:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `questionnaire_responses`
--

CREATE TABLE `questionnaire_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `questionnaire_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `questionnaire_responses`
--

INSERT INTO `questionnaire_responses` (`id`, `questionnaire_id`, `user_id`, `completed_at`, `created_at`, `updated_at`) VALUES
(3, 2, 13, '2026-06-09 04:27:36', '2026-06-09 04:27:36', '2026-06-09 04:27:36'),
(4, 2, 15, '2026-06-09 04:29:14', '2026-06-09 04:29:14', '2026-06-09 04:29:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `questionnaire_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `type` enum('text','radio','checkbox','scale') NOT NULL DEFAULT 'text' COMMENT 'text=isian, radio=pilihan tunggal, checkbox=pilihan ganda, scale=skala 1-5',
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Pilihan jawaban untuk tipe radio & checkbox' CHECK (json_valid(`options`)),
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `questions`
--

INSERT INTO `questions` (`id`, `questionnaire_id`, `question_text`, `type`, `options`, `is_required`, `order`, `created_at`, `updated_at`) VALUES
(4, 2, 'Apa saran atau masukan Anda agar fasilitas kami bisa menjadi lebih baik lagi di masa mendatang?', 'text', NULL, 1, 0, '2026-06-09 04:24:01', '2026-06-09 04:24:01'),
(5, 2, 'Fasilitas apa saja yang paling sering Anda gunakan? (Anda boleh memilih lebih dari satu)', 'checkbox', '[\"Area Kerja (Coworking Space)\",\"Koneksi Wi-Fi \\/ Internet\",\"Ruang Meeting\",\"Kafetaria \\/ Lounge\",\"Area Parkir\"]', 1, 1, '2026-06-09 04:24:01', '2026-06-09 04:24:01'),
(6, 2, 'Seberapa sering Anda menggunakan fasilitas atau layanan kami dalam satu minggu terakhir?', 'radio', '[\"Setiap hari\",\"2\\u20133 kali seminggu\",\"1 kali seminggu\",\"Jarang \\/ Tidak pernah\"]', 1, 2, '2026-06-09 04:24:01', '2026-06-09 04:24:01'),
(7, 2, 'Seberapa puas Anda dengan keramahan dan kesigapan tim pelayanan pelanggan (Customer Service) kami?', 'scale', NULL, 1, 3, '2026-06-09 04:24:01', '2026-06-09 04:24:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `question_answers`
--

CREATE TABLE `question_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `response_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` text DEFAULT NULL COMMENT 'Untuk tipe text dan scale',
  `answer_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Untuk tipe checkbox (array pilihan yang dipilih)' CHECK (json_valid(`answer_options`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `question_answers`
--

INSERT INTO `question_answers` (`id`, `response_id`, `question_id`, `answer_text`, `answer_options`, `created_at`, `updated_at`) VALUES
(7, 3, 4, '\"Secara keseluruhan fasilitas sudah sangat bagus dan bersih, pertahankan performanya!\"', NULL, '2026-06-09 04:27:36', '2026-06-09 04:27:36'),
(8, 3, 5, NULL, '[\"Koneksi Wi-Fi \\/ Internet\",\"Area Parkir\"]', '2026-06-09 04:27:36', '2026-06-09 04:27:36'),
(9, 3, 6, '1 kali seminggu', NULL, '2026-06-09 04:27:36', '2026-06-09 04:27:36'),
(10, 3, 7, '5', NULL, '2026-06-09 04:27:37', '2026-06-09 04:27:37'),
(11, 4, 4, '\"Secara keseluruhan fasilitas sudah sangat bagus dan bersih, pertahankan performanya!\"', NULL, '2026-06-09 04:29:14', '2026-06-09 04:29:14'),
(12, 4, 5, NULL, '[\"Area Kerja (Coworking Space)\",\"Area Parkir\"]', '2026-06-09 04:29:14', '2026-06-09 04:29:14'),
(13, 4, 6, '1 kali seminggu', NULL, '2026-06-09 04:29:14', '2026-06-09 04:29:14'),
(14, 4, 7, '5', NULL, '2026-06-09 04:29:14', '2026-06-09 04:29:14');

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

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('EWxFLL7ghbBP6tiWhrnB66amJLjTYfVGrhgsTcg2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT21ramNKNU5HRk4ycTJCRjJnR1c5MG50RGgyMkRNV0RTOFdLRDJETSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1781006138);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('male','female') DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL COMMENT 'Tinggi badan dalam cm (konstanta BMI)',
  `profile_photo` varchar(255) DEFAULT NULL,
  `role` enum('coach','member') NOT NULL DEFAULT 'member',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `birth_date`, `gender`, `height`, `profile_photo`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Coach Karina', 'coach@klubnuka.id', '0811-2233-4455', '1990-03-15', 'female', 163.00, NULL, 'coach', NULL, '$2y$12$lbNmskgUGbz5AaJAYL6mUu5YQy0dE93XXgBuXd8M1EC0g9zlaqfVW', NULL, '2026-06-05 00:54:55', '2026-06-05 00:54:55'),
(13, 'Farras Al Faraby', 'farras@gmail.com', '082223467536', '2006-05-25', 'male', 168.00, NULL, 'member', NULL, '$2y$12$.6R.e7tgHA8dtI.4XyMwYOifsH47Upmc8shxTFZ780g.rKmpmeSyW', NULL, '2026-06-09 03:09:49', '2026-06-09 03:09:49'),
(14, 'Bayu Andika Pratama', 'bayu@gmail.com', '082351222500', '2005-07-15', 'male', 174.70, NULL, 'member', NULL, '$2y$12$moBR40I9Pf7.ZXnu0aTmhOi7qjTj9VNpWh//j5T4BZRMii2gAQ1uG', NULL, '2026-06-09 03:10:59', '2026-06-09 03:10:59'),
(15, 'Mu\'ammar Rafi', 'rafi@gmail.com', '081947379260', '2006-08-30', 'male', 182.00, NULL, 'member', NULL, '$2y$12$LAB/Cxftd2LgxYkA//PLE.FV9ZjwaehIv9S/eihvzmjtQ85X5eAb.', NULL, '2026-06-09 03:12:26', '2026-06-09 03:12:26'),
(16, 'Edo Rizky Febryanda', 'edo@gmail.com', '085789098117', '2004-02-20', 'male', 182.00, NULL, 'member', NULL, '$2y$12$eAxfwXbFciL6a1SnBztsGOgsYMhy1.lGSWGTKP4o2fLmY9.3Kg6zG', NULL, '2026-06-09 03:16:07', '2026-06-09 03:16:07');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `health_metrics`
--
ALTER TABLE `health_metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `health_metrics_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_id_recipient_id_index` (`sender_id`,`recipient_id`),
  ADD KEY `messages_recipient_id_is_read_index` (`recipient_id`,`is_read`),
  ADD KEY `messages_created_at_index` (`created_at`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_slug_unique` (`slug`),
  ADD KEY `news_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `questionnaires`
--
ALTER TABLE `questionnaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questionnaires_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `questionnaire_responses`
--
ALTER TABLE `questionnaire_responses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `questionnaire_responses_questionnaire_id_user_id_unique` (`questionnaire_id`,`user_id`),
  ADD KEY `questionnaire_responses_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_questionnaire_id_foreign` (`questionnaire_id`);

--
-- Indeks untuk tabel `question_answers`
--
ALTER TABLE `question_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_answers_response_id_foreign` (`response_id`),
  ADD KEY `question_answers_question_id_foreign` (`question_id`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `health_metrics`
--
ALTER TABLE `health_metrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `questionnaires`
--
ALTER TABLE `questionnaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `questionnaire_responses`
--
ALTER TABLE `questionnaire_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `question_answers`
--
ALTER TABLE `question_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `health_metrics`
--
ALTER TABLE `health_metrics`
  ADD CONSTRAINT `health_metrics_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `questionnaires`
--
ALTER TABLE `questionnaires`
  ADD CONSTRAINT `questionnaires_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `questionnaire_responses`
--
ALTER TABLE `questionnaire_responses`
  ADD CONSTRAINT `questionnaire_responses_questionnaire_id_foreign` FOREIGN KEY (`questionnaire_id`) REFERENCES `questionnaires` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `questionnaire_responses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_questionnaire_id_foreign` FOREIGN KEY (`questionnaire_id`) REFERENCES `questionnaires` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `question_answers`
--
ALTER TABLE `question_answers`
  ADD CONSTRAINT `question_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_answers_response_id_foreign` FOREIGN KEY (`response_id`) REFERENCES `questionnaire_responses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
