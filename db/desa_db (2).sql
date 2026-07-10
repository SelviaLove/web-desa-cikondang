-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 04:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `desa_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(2, 'admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `aparatur_desa`
--

CREATE TABLE `aparatur_desa` (
  `id_aparatur` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aparatur_desa`
--

INSERT INTO `aparatur_desa` (`id_aparatur`, `nama`, `jabatan`, `nip`, `alamat`, `email`, `foto`, `created_at`, `updated_at`) VALUES
(4, 'EROS ROSITA', 'Kepala Desa', NULL, 'Dusun Mekarjaya RT. 007/002', 'ossyrosietha@gmail.com', '../assets/images/kades1.png', '2025-09-05 22:10:34', '2025-09-05 22:58:36'),
(6, 'DENDI IRAWAN, S.Pd.I', 'Sekretaris Desa', '19810109 06202002 0001', 'Dusun Campaka RT.021/005', 'dendiirawan251@gmail.com', '../assets/images/sekdes.png', '2025-09-05 22:13:29', '2025-09-05 22:24:41'),
(7, 'DEDI ABDULAH, S.Sy', 'Kepala Seksi Kesejahteraan', '19790810 06202002 0002', 'Dusun Mekarjaya RT.007/002', 'dediabdullah79@gmail.com', '../assets/images/kasi kesejh.png', '2025-09-05 22:53:36', '2025-09-05 22:53:36'),
(8, 'AGUS JUMENA', 'Kepala Urusan Perencanaan', '19910808 06202002 0006', 'Dusun Mekarjaya RT.007/002', 'agusjoe1010@gmail.com', '../assets/images/agus.png', '2025-09-08 13:39:45', '2025-09-08 13:39:45'),
(9, 'LIA DAHLIA', 'Kepala Seksi Pemerintahan', '19911028 06202002 0004', 'Dusun Margamulya RT.006/001', 'liadahlia326@gmail.com', '../assets/images/Lia.png', '2025-09-08 13:41:42', '2025-09-08 13:41:42'),
(10, 'TOPANI RUSNENDI', 'Kepala Seksi Pelayanan', '19860505 06202002 0008', 'Dusun Margamulya RT.003/003', 'topanirusnendy@gmail.com', '../assets/images/topan.png', '2025-09-08 13:44:17', '2025-09-08 13:44:17'),
(11, 'DEWI NOPIANTI', 'Kepala Urusan Keuangan', '19930510 06202002 0005', 'Dusun Margamulya RT.005/001', 'dewinopianti23664@gmail.com', '../assets/images/dewi.png', '2025-09-08 13:47:00', '2025-09-08 13:47:00'),
(12, 'HENDI SUTISNA MUNGGARAN', 'Kepala Wilayah Mekarjaya', '19790725 06202002 0009', 'Dusun Margamulya RT 002/001', 'hendisutiana094@gmail.com', '../assets/images/Hendi.png', '2025-09-08 13:51:27', '2025-09-08 13:51:27'),
(13, 'ARI WAHARU', 'Kepala Wilayah Sukahurip', '19880714 06202002 0010', 'Dusun Sukahurip RT.013/003', 'ariwaharu8@gmail.com', '../assets/images/Ari.png', '2025-09-08 13:54:48', '2025-09-08 13:54:48'),
(14, 'BULOH', 'Kepala Wilayah Cigalagah', '19830718 06202002 0011', 'Dusun Cigalagah RT.016/004', 'teabuloh11@gmail.com', '../assets/images/buloh.png', '2025-09-08 13:57:04', '2025-09-08 13:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `apbdes`
--

CREATE TABLE `apbdes` (
  `id` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `pendapatan` bigint(20) DEFAULT 0,
  `belanja` bigint(20) DEFAULT 0,
  `penerimaan` bigint(20) DEFAULT 0,
  `pengeluaran` bigint(20) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `apbdes_rincian`
--

CREATE TABLE `apbdes_rincian` (
  `id` int(11) NOT NULL,
  `apbdes_id` int(11) DEFAULT NULL,
  `kategori` enum('pendapatan','belanja') NOT NULL,
  `uraian` varchar(255) DEFAULT NULL,
  `jumlah` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `penulis`, `tanggal`) VALUES
(6, 'Sosialisasi Tagap Bencana di Desa Cikondang', 'Rabu (06/08), mahasiswa KKN PMM Universitas Perjuangan Tasikmalaya mengadakan kegiatan Sosialisasi Tanggap Bencana di aula balai desa. Kegiatan ini diikuti oleh perangkat desa, Karang Taruna, PKK, dan perwakilan warga dari tiap dusun.\r\nDalam kegiatan ini, warga diberikan edukasi tentang langkah-langkah menghadapi keadaan darurat, seperti gempa dan banjir, serta simulasi evakuasi sederhana. Suasana berjalan aktif karena warga ikut terlibat langsung dalam praktik tanggap darurat.\r\nKepala Desa Cikondang menyampaikan apresiasi atas kegiatan ini. Harapannya, masyarakat semakin sadar akan pentingnya kesiapsiagaan bencana dan bisa lebih sigap jika suatu saat terjadi keadaan darurat.\r\n\r\nTerima kasih untuk adik-adik mahasiswa KKN PMM Unper Tasikmalaya 🙏 Semoga ilmu yang diberikan bermanfaat bagi seluruh warga Desa Cikondang 💪🌱\r\n#Cikondang #KKNPMM #MitigasiBencana #TanggapBencana', '1757744313_sosialisasi.jpeg', 'Admin', '2025-08-06'),
(8, 'Semarak HUT RI ke-80: Paskibra Desa Cikondang Tampilkan Aksi Terbaik', 'Dalam rangka memperingati Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-80, Desa Cikondang menyelenggarakan upacara pengibaran bendera yang berlangsung khidmat dan penuh semangat.\r\nAcara ini dimeriahkan oleh Pasukan Pengibar Bendera (Paskibra) Desa Cikondang Tahun 2025, yang telah melalui proses latihan intensif untuk memberikan penampilan terbaik pada upacara kemerdekaan. Usai upacara, para anggota paskibra berfoto bersama masyarakat dan perangkat desa sebagai bentuk apresiasi serta kebanggaan atas pengabdian mereka.\r\nMomentum ini tidak hanya menjadi ajang penghormatan terhadap jasa para pahlawan, tetapi juga menumbuhkan semangat persatuan, nasionalisme, dan kebersamaan di tengah masyarakat Desa Cikondang.', 'WhatsApp Image 2025-09-13 at 13.13.16 (1).jpeg', 'Admin', '2025-09-13'),
(9, 'Mahasiswa KKN PMM Unper Tasikmalaya Kenalkan Mitigasi Bencana kepada Siswa SD di Desa Cikondang dan Kertajaya', 'Cikondang – Mahasiswa Kuliah Kerja Nyata (KKN) Pengabdian Masyarakat oleh Mahasiswa (PMM) Universitas Perjuangan Tasikmalaya (Unper) Tasikmalaya melaksanakan kegiatan edukasi pengenalan mitigasi bencana kepada siswa-siswi SD Cikondang dan SD Kertajaya.\r\nKegiatan ini bertujuan untuk memberikan pemahaman sejak dini tentang pentingnya kesiapsiagaan menghadapi potensi bencana, baik gempa bumi, banjir, maupun kebakaran. Para mahasiswa KKN menjelaskan materi secara interaktif, disertai simulasi sederhana agar mudah dipahami oleh anak-anak.\r\nAntusiasme terlihat jelas dari para siswa yang aktif bertanya dan mengikuti setiap sesi pembelajaran. Dengan adanya kegiatan ini, diharapkan siswa-siswi dapat lebih siap dan sigap apabila suatu saat menghadapi situasi darurat.\r\nProgram ini menjadi bagian dari pengabdian masyarakat yang dilakukan mahasiswa Unper Tasikmalaya di Desa Cikondang, sekaligus sebagai upaya mendukung terwujudnya desa tangguh bencana melalui edukasi dan pemberdayaan generasi muda.', 'WhatsApp Image 2025-09-13 at 13.13.16.jpeg', 'Admin', '2025-09-13'),
(10, 'Mahasiswa KKN PMM Unper Tasikmalaya Sosialisasikan Inovasi Paving Block dari Sampah untuk Warga Desa Cikondang', 'Cikondang – Mahasiswa Kuliah Kerja Nyata (KKN) Pengabdian Masyarakat oleh Mahasiswa (PMM) Universitas Perjuangan Tasikmalaya (Unper) Tasikmalaya melaksanakan kegiatan sosialisasi pembuatan paving block dari sampah plastik kepada masyarakat Desa Cikondang.\r\nKegiatan ini bertujuan untuk memberikan solusi kreatif dalam mengurangi permasalahan sampah, sekaligus menghadirkan produk ramah lingkungan yang memiliki nilai ekonomis. Dalam sosialisasi tersebut, mahasiswa memperkenalkan metode sederhana mengolah sampah plastik menjadi bahan campuran paving block yang kuat dan bermanfaat.\r\nMasyarakat yang hadir terlihat antusias mengikuti penjelasan dan praktik langsung yang dipandu oleh mahasiswa. Harapannya, inovasi ini dapat menjadi alternatif pemanfaatan sampah di desa, sekaligus membuka peluang usaha baru yang mendukung ekonomi warga.\r\nProgram ini menjadi bagian dari kontribusi mahasiswa Unper Tasikmalaya dalam pengabdian masyarakat, dengan mengusung tema keberlanjutan lingkungan melalui inovasi berbasis kearifan lokal dan pemberdayaan masyarakat.', 'WhatsApp Image 2025-09-13 at 13.49.44.jpeg', 'Admin', '2025-09-13'),
(11, 'Meriah dan Penuh Tawa, Lomba Ibu PKK Desa Cikondang Sambut Hari Kemerdekaan', 'Dalam rangka memperingati Hari Ulang Tahun Republik Indonesia yang ke-80, Ibu-Ibu PKK Desa Cikondang turut serta memeriahkan berbagai perlombaan yang digelar di tingkat desa. Suasana penuh semangat dan keceriaan tampak dari antusiasme peserta yang mengikuti lomba dengan penuh kekompakan.\r\nKegiatan ini tidak hanya menjadi ajang hiburan, tetapi juga mempererat silaturahmi antarwarga serta menumbuhkan semangat gotong royong. Dengan semangat kemerdekaan, para ibu PKK menunjukkan bahwa peringatan HUT RI bukan hanya milik generasi muda, tetapi juga seluruh lapisan masyarakat.', 'pkk.jpeg', 'Admin', '2025-09-13');

-- --------------------------------------------------------

--
-- Table structure for table `data_penduduk`
--

CREATE TABLE `data_penduduk` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_penduduk`
--

INSERT INTO `data_penduduk` (`id`, `nik`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `pekerjaan`, `created_at`) VALUES
(8, '3205010101010002', 'Fani Intan Nuraini', 'Perempuan', '2005-09-24', 'Cikondang', 'Petani', '2025-09-13 07:53:18');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_desa`
--

CREATE TABLE `fasilitas_desa` (
  `id_fasilitas` int(11) NOT NULL,
  `nama_fasilitas` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas_desa`
--

INSERT INTO `fasilitas_desa` (`id_fasilitas`, `nama_fasilitas`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(4, 'Kantor Desa', 'Pusat pelayanan administrasi masyarakat.', '1757640970_WhatsApp Image 2025-08-12 at 9.13.15 AM.jpeg', '2025-09-12 01:36:10', '2025-09-12 01:36:10'),
(5, 'Kantor Koperasi', 'Tempat layanan simpan pinjam dan kegiatan ekonomi desa.', '1757645032_koperasi.jpeg', '2025-09-12 02:43:53', '2025-09-12 02:43:53'),
(6, 'Lapangan', 'Fasilitas umum untuk kegiatan olahraga dan acara masyarakat.', '1757645071_lapangan.jpeg', '2025-09-12 02:44:31', '2025-09-12 02:44:31'),
(7, 'Sekolah ', 'Sarana pendidikan bagi anak-anak di lingkungan desa.', '1757645234_sekolah (2).jpeg', '2025-09-12 02:47:14', '2025-09-12 02:47:14');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `foto`, `created_at`) VALUES
(1, 'Memperingati HUT RI ke 80', '1756453375_2cda0748-6993-40ba-a0c9-55f1496b181d.jpg', '2025-09-06 17:13:13'),
(2, 'Sosialisasi Tagap Bencana di Desa Cikondang', 'sosialisasi.jpeg', '2025-09-13 13:18:28'),
(3, 'Sosialisasi Paving Blok', 'WhatsApp Image 2025-09-13 at 13.49.44.jpeg', '2025-09-13 13:51:46'),
(4, 'PKK Desa Cikondang', 'WhatsApp Image 2025-09-08 at 11.55.31 AM.jpeg', '2025-09-13 13:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `pertanian`
--

CREATE TABLE `pertanian` (
  `id` int(11) NOT NULL,
  `jenis_tanaman` varchar(100) DEFAULT NULL,
  `luas_lahan` float DEFAULT NULL,
  `hasil_panen` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pertanian`
--

INSERT INTO `pertanian` (`id`, `jenis_tanaman`, `luas_lahan`, `hasil_panen`) VALUES
(1, 'Kopi', 2, 20);

-- --------------------------------------------------------

--
-- Table structure for table `potensi_desa`
--

CREATE TABLE `potensi_desa` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `potensi_desa`
--

INSERT INTO `potensi_desa` (`id`, `judul`, `gambar`, `deskripsi`) VALUES
(1, 'Padi', 'women-9114238_1280.jpg', 'Padi merupakan komoditas utama di Desa Cikondang. Sebagian besar lahan pertanian digunakan sebagai sawah dengan sistem irigasi sederhana. Rata-rata panen bisa dilakukan 2–3 kali setahun dengan produktivitas mencapai 6 ton/ha.');

-- --------------------------------------------------------

--
-- Table structure for table `profile_desa`
--

CREATE TABLE `profile_desa` (
  `id` int(11) NOT NULL,
  `nama_desa` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `kepala_desa` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sejarah_desa`
--

CREATE TABLE `sejarah_desa` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sejarah_desa`
--

INSERT INTO `sejarah_desa` (`id`, `judul`, `deskripsi`, `gambar`, `created_at`) VALUES
(1, 'Sejarah Desa Cikondang', 'Sejarah Desa Cikondang', '1757765823_WhatsApp Image 2025-08-12 at 9.13.15 AM.jpeg', '2025-09-13 11:35:02');

-- --------------------------------------------------------

--
-- Table structure for table `statistik_dusun`
--

CREATE TABLE `statistik_dusun` (
  `id` int(11) NOT NULL,
  `dusun` varchar(50) NOT NULL,
  `belum_sekolah` int(11) DEFAULT 0,
  `tamat_sd` int(11) DEFAULT 0,
  `tamat_smp` int(11) DEFAULT 0,
  `tamat_sma` int(11) DEFAULT 0,
  `diploma_ii` int(11) DEFAULT 0,
  `diploma_iii` int(11) DEFAULT 0,
  `s1` int(11) DEFAULT 0,
  `s2` int(11) DEFAULT 0,
  `s3` int(11) DEFAULT 0,
  `pns` int(11) DEFAULT 0,
  `karyawan` int(11) DEFAULT 0,
  `buruh` int(11) DEFAULT 0,
  `petani` int(11) DEFAULT 0,
  `peternak` int(11) DEFAULT 0,
  `wiraswasta` int(11) DEFAULT 0,
  `pelajar` int(11) DEFAULT 0,
  `tidak_bekerja` int(11) DEFAULT 0,
  `islam` int(11) DEFAULT 0,
  `kristen` int(11) DEFAULT 0,
  `hindu` int(11) DEFAULT 0,
  `budha` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statistik_dusun`
--

INSERT INTO `statistik_dusun` (`id`, `dusun`, `belum_sekolah`, `tamat_sd`, `tamat_smp`, `tamat_sma`, `diploma_ii`, `diploma_iii`, `s1`, `s2`, `s3`, `pns`, `karyawan`, `buruh`, `petani`, `peternak`, `wiraswasta`, `pelajar`, `tidak_bekerja`, `islam`, `kristen`, `hindu`, `budha`, `created_at`) VALUES
(9, 'Margamulya', 106, 428, 190, 113, 1, 8, 17, 0, 0, 5, 52, 90, 53, 13, 121, 176, 151, 956, 0, 0, 0, '2025-09-13 09:11:46'),
(10, 'Mekarjaya', 51, 222, 118, 87, 0, 9, 42, 1, 0, 25, 29, 56, 30, 7, 69, 121, 79, 583, 0, 0, 0, '2025-09-13 09:28:34');

-- --------------------------------------------------------

--
-- Table structure for table `sumberdaya`
--

CREATE TABLE `sumberdaya` (
  `id` int(11) NOT NULL,
  `nama_sumber` varchar(100) DEFAULT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `potensi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `umkm`
--

CREATE TABLE `umkm` (
  `id` int(11) NOT NULL,
  `nama_umkm` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `umkm`
--

INSERT INTO `umkm` (`id`, `nama_umkm`, `deskripsi`, `alamat`, `foto`) VALUES
(2, 'Maringopi Kopi Praboe', 'Maringopi Praboee merupakan salah satu UMKM lokal yang bergerak di bidang pertanian dan olahan hasil tani. Dikelola oleh Kelompok Tani Praboee di bawah kepemimpinan Faisal Rizki Gunady, usaha ini tidak hanya memproduksi hasil tani berkualitas, tetapi juga mengolahnya menjadi produk bernilai tambah. Maringopi Praboee berfokus pada pemberdayaan masyarakat kampung Mekarjaya melalui pertanian berkelanjutan dan inovasi produk berbasis lokal.', 'Dusun Mekarjaya RT.007/002', '1757550206_WhatsApp Image 2025-09-10 at 7.33.01 PM.jpeg'),
(3, 'Wajit Legit', 'Wajit Legit adalah UMKM yang mengusung warisan kuliner tradisional khas Sunda, yaitu wajit. Dengan cita rasa manis dan tekstur yang legit, produk ini menjadi salah satu oleh-oleh khas yang digemari masyarakat. Dikelola oleh Reni Sundari, UMKM ini tetap menjaga resep turun-temurun dengan sentuhan modern dari segi kemasan dan pemasaran. Lokasinya yang berada di Kampung Campaka menjadikan Wajit Legit sebagai ikon kuliner lokal di daerah tersebut.', 'RT.21/RW.5, Kp.campaka', '1757609685_wajit.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `kk` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('warga','admin','petugas') DEFAULT 'warga',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `nik`, `kk`, `email`, `no_hp`, `password`, `role`, `created_at`) VALUES
(6, 'Admin Desa', '3201010101010001', '3201010101010001', 'admin@cikondang.go.id', '081234567890', '0192023a7bbd73250516f069df18b500', 'admin', '2025-09-06 16:40:05'),
(7, 'Petugas Layanan', '3201010101010002', '3201010101010002', 'petugas@cikondang.go.id', '081234567891', '570c396b3fc856eceb8aa7357f32af1a', 'petugas', '2025-09-06 16:40:05'),
(8, 'Budi Santoso', '3201010101010003', '3201010101010009', 'budi@gmail.com', '081234567892', '9c5fa085ce256c7c598f6710584ab25d', 'warga', '2025-09-06 16:40:05'),
(9, 'Siti Aminah', '3201010101010004', '3201010101010010', 'siti@gmail.com', '081234567893', '5c2e4a2563f9f4427955422fe1402762', 'warga', '2025-09-06 16:40:05'),
(10, 'Agus Wijaya', '3201010101010005', '3201010101010011', 'agus@gmail.com', '081234567894', '01c3c766ce47082b1b130daedd347ffd', 'warga', '2025-09-06 16:40:05');

-- --------------------------------------------------------

--
-- Table structure for table `visi_misi`
--

CREATE TABLE `visi_misi` (
  `id` int(11) NOT NULL,
  `type` enum('visi','misi') NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visi_misi`
--

INSERT INTO `visi_misi` (`id`, `type`, `isi`, `created_at`) VALUES
(14, 'visi', 'Mewujudkan masyarakat Desa Cikondang yang adil, makmur berwawasan ilmu pengetahuan dan teknologi serta berakhlak mulia.', '2025-09-13 12:56:10'),
(15, 'misi', 'Meningkatkan pelaksanaan nilai keimanan dan ketaqwaan terhadap Tuhan Yang  Maha Esa.', '2025-09-13 12:56:10'),
(16, 'misi', 'Mewujudkan kesadaran terhadap hukum, norma dan tatakrama dalam masyarakat.', '2025-09-13 12:56:10'),
(17, 'misi', 'Membangun ekonomi kerakyatan sebagai upaya daya saing dengan Desa lain.', '2025-09-13 12:56:10'),
(18, 'misi', 'Mengembangkan potensi budaya lokal, olahraga dan seni budaya.', '2025-09-13 12:56:10'),
(19, 'misi', 'Memanfaatkan teknologi informasi dalam peningkatan wawasan keilmuan dan keterampilan masyarakat.', '2025-09-13 12:56:10'),
(20, 'misi', 'Menjadikan lingkungan yang sehat dalam peningkatan kualitas hidup.', '2025-09-13 12:56:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aparatur_desa`
--
ALTER TABLE `aparatur_desa`
  ADD PRIMARY KEY (`id_aparatur`);

--
-- Indexes for table `apbdes`
--
ALTER TABLE `apbdes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `apbdes_rincian`
--
ALTER TABLE `apbdes_rincian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `apbdes_id` (`apbdes_id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_penduduk`
--
ALTER TABLE `data_penduduk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `fasilitas_desa`
--
ALTER TABLE `fasilitas_desa`
  ADD PRIMARY KEY (`id_fasilitas`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pertanian`
--
ALTER TABLE `pertanian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `potensi_desa`
--
ALTER TABLE `potensi_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile_desa`
--
ALTER TABLE `profile_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sejarah_desa`
--
ALTER TABLE `sejarah_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statistik_dusun`
--
ALTER TABLE `statistik_dusun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sumberdaya`
--
ALTER TABLE `sumberdaya`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `umkm`
--
ALTER TABLE `umkm`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `visi_misi`
--
ALTER TABLE `visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `aparatur_desa`
--
ALTER TABLE `aparatur_desa`
  MODIFY `id_aparatur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `apbdes`
--
ALTER TABLE `apbdes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `apbdes_rincian`
--
ALTER TABLE `apbdes_rincian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `data_penduduk`
--
ALTER TABLE `data_penduduk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `fasilitas_desa`
--
ALTER TABLE `fasilitas_desa`
  MODIFY `id_fasilitas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pertanian`
--
ALTER TABLE `pertanian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `potensi_desa`
--
ALTER TABLE `potensi_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profile_desa`
--
ALTER TABLE `profile_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sejarah_desa`
--
ALTER TABLE `sejarah_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `statistik_dusun`
--
ALTER TABLE `statistik_dusun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sumberdaya`
--
ALTER TABLE `sumberdaya`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `umkm`
--
ALTER TABLE `umkm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `visi_misi`
--
ALTER TABLE `visi_misi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `apbdes_rincian`
--
ALTER TABLE `apbdes_rincian`
  ADD CONSTRAINT `apbdes_rincian_ibfk_1` FOREIGN KEY (`apbdes_id`) REFERENCES `apbdes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
