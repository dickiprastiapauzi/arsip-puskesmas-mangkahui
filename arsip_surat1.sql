-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 08, 2026 at 01:55 PM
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
-- Database: `arsip_surat`
--

-- --------------------------------------------------------

--
-- Table structure for table `disposisi`
--

CREATE TABLE `disposisi` (
  `id_disposisi` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `tujuan_disposisi` varchar(150) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('Diproses','Selesai') DEFAULT 'Diproses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_surat`
--

CREATE TABLE `kategori_surat` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_surat`
--

INSERT INTO `kategori_surat` (`id_kategori`, `nama_kategori`) VALUES
(3, 'Surat Undangan'),
(4, 'Surat Pemberitahuan'),
(5, 'Surat Edaran'),
(6, 'Surat Pengantar'),
(7, 'Surat Permohonan'),
(8, 'Surat Keterangan'),
(9, 'Surat Tugas'),
(10, 'Surat Cuti'),
(11, 'Surat Rujukan Pasien'),
(12, 'Surat Keterangan Sehat'),
(13, 'Surat Keterangan Sakit'),
(14, 'Surat Laporan Kesehatan'),
(15, 'Surat Pengadaan Barang'),
(16, 'Surat Kerja Sama');

-- --------------------------------------------------------

--
-- Table structure for table `lampiran`
--

CREATE TABLE `lampiran` (
  `id_lampiran` int(11) NOT NULL,
  `id_suratm` int(11) NOT NULL,
  `id_suratk` int(11) NOT NULL,
  `nama_file` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lampiran`
--

INSERT INTO `lampiran` (`id_lampiran`, `id_suratm`, `id_suratk`, `nama_file`) VALUES
(1, 4, 0, '1765811266_263-1037-1-PB.pdf'),
(2, 5, 0, '1765812744_263-1037-1-PB.pdf'),
(3, 0, 1, '1765855878_263-1037-1-PB.pdf'),
(4, 6, 0, '1766235952_263-1037-1-PB.pdf'),
(5, 0, 2, '1766237248_263-1037-1-PB.pdf'),
(6, 0, 3, '1766582884_Final Petunjuk Teknis Pemeriksaan Mikroskopis 2022.pdf'),
(7, 7, 0, '1766583049_Final Petunjuk Teknis Pemeriksaan Mikroskopis 2022.pdf'),
(8, 8, 0, '1766583500_20250102180047V15_SuratPenyampaianTargetDanEstimasiKasusP2PM2025-31122024.pdf'),
(9, 9, 0, '1766583726_KMK No. HK.01.07-MENKES-33-2025 ttg Juknis Pemeriksaan Kesehatan Gratis Hari Ulang Tahun-signed.pdf'),
(10, 10, 0, '1767001787_pedoman skp.pdf'),
(11, 11, 0, '1767001934_pemberitahuan kasus Diare.pdf'),
(12, 12, 0, '1767002035_Petunjuk Teknis Pemberian Antivirus pada Ibu Hamil untuk Pencegahan Penularan Virus Hepatitis B dari Ibu ke Anak.pdf'),
(13, 13, 0, '1767002221_SE Kewaspadaan & kesiapsiagaan Flu Burung dan ISPA.pdf'),
(14, 14, 0, '1767002291_Surat Edaran 348 tentang Arahan Strategis Penanggulangan TBC dalam Kerangka PHTC.pdf'),
(15, 15, 0, '1767002384_Surat Edaran Kewaspadaan dan Kesiapsiagaan flu burung dan Ispa.pdf'),
(16, 16, 0, '1767002439_Surat Pemberitahuan Dosis OAT Tuberkulosis Sensitif Obat (KDT).pdf'),
(17, 17, 0, '1767002528_undangan zoom SITASIA .pdf'),
(18, 18, 0, '1767002634_Validasi data bulan Januari 2025.pdf'),
(19, 19, 0, '1767002680_Verbal 3460 Tindaklanjut Pembiayaan Pengemasan Pengiriman dan Pemeriksaan.pdf'),
(20, 0, 4, '1767273736_SURAT PKM LAPOR.doc'),
(21, 0, 5, '1767273941_4. SRT UNDANGAN MMD_BATU PUTIH.docx'),
(22, 0, 6, '1767273977_4. SRT UNDANGAN MMD_DIRUNG.docx'),
(23, 0, 7, '1767274014_4. SRT UNDANGAN MMD_MALASAN.docx'),
(24, 0, 8, '1767274055_4. SRT UNDANGAN MMD_PENYANG.docx'),
(25, 0, 9, '1767791319_SPT MANGKAHUI TRIPLE 1.docx'),
(26, 0, 10, '1767791374_SPT TRIPLE Batu Putih.docx'),
(27, 0, 11, '1767791697_SPT TRIPLE Dirung- Copy.docx'),
(28, 0, 12, '1767791767_SPT TRIPLE Malasan.docx'),
(29, 0, 13, '1767791806_SPT TRIPLE Panuut - Copy.docx'),
(30, 0, 14, '1767791837_SPT TRIPLE Penyang - Copy.docx'),
(31, 0, 15, '1767791944_FORMAT SPT DESA - SPPD TAHUN 2022 - Copy.docx'),
(32, 0, 16, '1767791981_FORMAT SPT PUSKESMAS- SPPD TAHUN 2022.docx'),
(33, 0, 17, '1767792193_SPPD BELAKANG  BATU PUTIH- Copy.xlsx'),
(34, 0, 18, '1767792231_SPPD BELAKANG DIRUNG- Copy.xlsx'),
(35, 0, 19, '1767792256_SPPD BELAKANG MALASAN - Copy.xlsx'),
(36, 0, 20, '1767792283_SPPD BELAKANG PANUUT - Copy.xlsx'),
(37, 0, 21, '1767792303_SPPD BELAKANG PENYANG- Copy.xlsx'),
(38, 0, 22, '1767792394_SPPD DEPAN.xlsx'),
(39, 0, 23, '1767792429_PUSTU KE DESA SPPD BELAKANG.xlsx'),
(40, 0, 24, '1767792464_sppd belakang dinas.xlsx'),
(41, 0, 25, '1767792496_sppd belakang pkm.xlsx'),
(42, 0, 26, '1767792575_sppd depann.xlsx');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_surat`
--

CREATE TABLE `laporan_surat` (
  `id_laporan` int(11) NOT NULL,
  `jenis_laporan` enum('masuk','keluar') NOT NULL,
  `periode_awal` date NOT NULL,
  `periode_akhir` date NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `total_surat` int(11) NOT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_surat`
--

INSERT INTO `laporan_surat` (`id_laporan`, `jenis_laporan`, `periode_awal`, `periode_akhir`, `id_kategori`, `total_surat`, `dibuat_oleh`, `tanggal_dibuat`) VALUES
(1, 'masuk', '2024-01-01', '2024-12-31', 0, 2, 'Admin', '2026-01-01 22:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `log_activity`
--

CREATE TABLE `log_activity` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_activity`
--

INSERT INTO `log_activity` (`id_log`, `id_user`, `aktivitas`, `waktu`) VALUES
(1, 1, 'Login', '2025-11-22 09:27:06'),
(2, 1, 'Menambahkan surat: 12345', '2025-11-22 09:28:23'),
(3, 1, 'Login', '2025-11-22 13:50:01'),
(4, 1, 'Menambahkan surat: 2222', '2025-11-22 14:20:43'),
(5, 1, 'Login', '2025-11-27 12:33:55'),
(6, 1, 'Login', '2025-11-27 12:34:20'),
(7, 1, 'Menambahkan surat: 2222', '2025-11-27 12:36:33'),
(8, 1, 'Login', '2025-12-12 00:22:21'),
(9, 1, 'Login', '2025-12-12 00:23:26'),
(10, 1, 'Login', '2025-12-15 06:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id_suratk` int(11) NOT NULL,
  `no_surat` varchar(225) NOT NULL,
  `tanggal` varchar(225) NOT NULL,
  `tujuan` varchar(225) NOT NULL,
  `perihal` varchar(225) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id_suratk`, `no_surat`, `tanggal`, `tujuan`, `perihal`, `id_kategori`, `id_user`) VALUES
(4, 'B/       /440/DISKES/I/2024', '2024-01-16', 'Seluruh Kepala  UPT.Puskesmas  Kabupaten Murung Raya', 'Kesiapsiagaan  Menghadapi Bencana Banjir', 16, 0),
(5, 'B/ /440/DISKES/I/2024', '2025-01-01', 'UPT Puskesmas', 'Surat Undangan', 3, 0),
(6, 'B/ /440/DISKES/I/2024', '2025-01-01', 'UPT Puskesmas', 'Surat Undangan', 3, 0),
(7, 'B/ /440/DISKES/I/2024', '2025-01-01', 'UPT Puskesmas', 'Surat Undangan', 3, 0),
(8, 'B/ /440/DISKES/I/2024', '2025-01-01', 'UPT Puskesmas', 'Surat Undangan', 3, 0),
(9, '094.4/  /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(10, '094.4/        /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(11, '094.4/        /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(12, '094.4/      /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(13, '094.4/      /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(14, '094.4/      /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(15, '094.4/       /2022', '2026-01-07', 'Kepala UPT Puskesmas Mangkahui', 'Tentang Perubahan Atas Peraturan Bupati Nomor 3 Tahun 2021 Tentang Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintah Kabupaten Murung Raya', 9, 0),
(16, '094.4/       /2022', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Tentang Perubahan Atas Peraturan Bupati Nomor 3 Tahun 2021 Tentang Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintah Kabupaten Murung Raya', 9, 0),
(17, '094.4/ /2022', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(18, '094.4/ /2022', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(19, '094.4/ /2022', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(20, '094.4/ /2022', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(21, '094.4/ /2022', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(22, '094.4/         /2019', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pelaksanaan Pelayanan POSBINDU PTM di Desa Mangkahui', 9, 0),
(23, '094.4/ /2021', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(24, '094.4/ /2021', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(25, '094.4/ /2021', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pedoman Pelaksanaan dan Standar Harga Satuan Biaya Perjalanan Dinas Dalam Negeri Di Lingkungan Pemerintahan Kabupaten Murung Raya', 9, 0),
(26, '094.4/1235/2019', '2026-01-07', 'Kepala UPT. Puskesmas Mangkahui', 'Pelaksanaan Kegiatan Peningkatan Capaian Triple Eliminasi Bumil di Desa Penyang							', 9, 0);

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id_suratm` int(11) NOT NULL,
  `no_surat` varchar(225) NOT NULL,
  `tanggal` varchar(225) NOT NULL,
  `asal_surat` varchar(225) NOT NULL,
  `perihal` varchar(225) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id_suratm`, `no_surat`, `tanggal`, `asal_surat`, `perihal`, `id_kategori`, `id_user`) VALUES
(8, 'PR.05.04/C/5/2025', '2025-01-02', 'Kementerian Kesehatan DIrektorat Jenderal Pencegahan dan Pengendalian Penyakit', 'Penyampaian Target dan Arahan Strategis Program Pencegahan  dan Pengendalian Penyakit Menular Tahun 2025', 16, 0),
(9, 'HK.01.07/MENKES/33/2025 ', '2025-01-21', 'MENTERI KESEHATAN REPUBLIK INDONESIA', 'PETUNJUK TEKNIS PEMERIKSAAN KESEHATAN GRATIS HARI ULANG TAHUN', 16, 0),
(10, 'HK.01.07/ MENKES/1561/2024', '2024-09-20', 'MENTERI KESEHATAN REPUBLIK INDONESIA', 'PEDOMAN PENGELOLAAN PEMENUHAN KECUKUPAN  SATUAN KREDIT PROFESI BAGI TENAGA MEDIS DAN TENAGA KESEHATAN', 16, 0),
(11, 'B/569/443/Diskes/2025', '2025-02-27', 'Dinas Kesehatan Kabupaten Murung Raya', 'Kewaspadaan Dini KLB Diare', 16, 0),
(12, ' HK.02.02/C/664/2025', '2025-04-11', 'Kementerian Kesehatan Direktorat Jenderal Penanggulangan Penyakit', 'PETUNJUK TEKNIS PEMBERIAN ANTIVIRUS PADA IBU HAMIL UNTUK PENCEGAHAN PENULARAN VIRUS HЕРАТІТIS B DARI IBU KE ANAK', 16, 0),
(13, 'PM.03.01/C/28/2024', '2024-12-20', 'Kementerian Kesehatan DIrektorat Jenderal Pencegahan dan Pengendalian Penyakit', 'KEWASPADAAN DAN KESIAPSIAGAAN TERHADAP FLU BURUNG DAN INFEKSI SALURAN PERNAPASAN AKUT (ISPA)', 16, 0),
(14, 'HK.02.02/C/348/2025', '2025-02-19', 'Kementerian Kesehatan Direktorat Jenderal Penanggulangan Penyakit', 'ARAHAN STRATEGIS PROGRAM PENANGGULANGAN TUBERKULOSIS (TBC) DALAM KERANGKA PENCAPAIAN PROGRAM HASIL TERBAIK CEPAT TAHUN 2025', 16, 0),
(15, 'P/141/440/DISKES/I/2025', '2025-01-10', 'Dinas Kesehatan Kabupaten Murung Raya', 'Kewaspadaan dan Kesiapsiagaan Terhadap Flu Burung dan ISPA (Pneumonia)', 16, 0),
(16, 'PM.01.02/C.III/527/2025', '2025-03-05', 'Kementerian Kesehatan Direktorat Jenderal Penanggulangan Penyakit', 'Pemberitahuan Dosis OAT TBC SO (KDT)', 16, 0),
(17, '008/P2P-2/1/2025', '2025-01-23', 'Dinas Kesehatan Provinsi Kalimantan Tengah', 'Undangan Zoom Metting Pencatatan dan Pelaporan Kusta Melalui Aplikasi SITASIA', 3, 0),
(18, 'B/521/443.42/II/2025', '2025-02-20', 'Dinas Kesehatan Kabupaten Murung Raya', 'Validasi Data ProgramP2 Menular Januari 2425', 3, 0),
(19, 'HK.02.02/C.III/3460/2025', '2025-09-30', 'Kementerian Kesehatan Direktorat Jenderal Penanggulangan Penyakit', 'Tindak Lanjut Pembiayaan Pengemasan Pengiriman, dan Pemeriksaan Laboratorium Tuberkulosis melalui Pembiayaan Dana Global Fund', 16, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin', 'admin', 'admin', '2025-11-22 09:07:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`id_disposisi`),
  ADD KEY `id_surat` (`id_surat`);

--
-- Indexes for table `kategori_surat`
--
ALTER TABLE `kategori_surat`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `lampiran`
--
ALTER TABLE `lampiran`
  ADD PRIMARY KEY (`id_lampiran`);

--
-- Indexes for table `laporan_surat`
--
ALTER TABLE `laporan_surat`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `log_activity`
--
ALTER TABLE `log_activity`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id_suratk`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id_suratm`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `id_disposisi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_surat`
--
ALTER TABLE `kategori_surat`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `lampiran`
--
ALTER TABLE `lampiran`
  MODIFY `id_lampiran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `laporan_surat`
--
ALTER TABLE `laporan_surat`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `log_activity`
--
ALTER TABLE `log_activity`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id_suratk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id_suratm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD CONSTRAINT `disposisi_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat` (`id_surat`) ON DELETE CASCADE;

--
-- Constraints for table `log_activity`
--
ALTER TABLE `log_activity`
  ADD CONSTRAINT `log_activity_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
