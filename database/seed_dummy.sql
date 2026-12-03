-- ============================================================
-- Seed data dummy untuk aplikasi Web Report (CodeIgniter 3)
-- ------------------------------------------------------------
-- PERINGATAN: script ini menjalankan TRUNCATE pada semua tabel
-- yang di-seed. HANYA gunakan pada database DEVELOPMENT.
-- Jangan jalankan pada database produksi.
-- ------------------------------------------------------------
-- Cara pakai:
--   1. mysql -u root -e "CREATE DATABASE webreport CHARACTER SET utf8mb4"
--   2. mysql -u root webreport < database/schema.sql
--   3. mysql -u root webreport < database/seed_dummy.sql
-- ------------------------------------------------------------
-- Password SEMUA akun: password
--   admin    / password   (administrator)
--   sekolah1 / password   (akun sekolah SMAN 1 Bandung)
--   sekolah2 / password   (akun sekolah SMKN 2 Bandung)
--   guru1    / password   (guru pembimbing)
--   guru2    / password
--   guru3    / password
--   siswa1 .. siswa8 / password
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;

TRUNCATE TABLE `users`;
TRUNCATE TABLE `tb_sekolah`;
TRUNCATE TABLE `tb_periode`;
TRUNCATE TABLE `kelas`;
TRUNCATE TABLE `jurusan`;
TRUNCATE TABLE `sikap`;
TRUNCATE TABLE `pimpinan`;
TRUNCATE TABLE `category`;
TRUNCATE TABLE `tb_kegiatan`;
TRUNCATE TABLE `tb_absensi`;
TRUNCATE TABLE `nilai`;
TRUNCATE TABLE `program`;
TRUNCATE TABLE `slider`;
TRUNCATE TABLE `galeri`;
TRUNCATE TABLE `item_galeri`;
TRUNCATE TABLE `video`;
TRUNCATE TABLE `item_video`;
TRUNCATE TABLE `pendaftaran`;
TRUNCATE TABLE `magang`;
TRUNCATE TABLE `tokens`;

-- pimpinan
INSERT INTO `pimpinan` (`id`,`nama_pimpinan`,`nama_cv`,`logo`) VALUES
(1, 'Dr. H. Ahmad Fauzi, M.Pd.', 'LBB SSC SDA', 'logo-kreatifa.png');

-- periode
INSERT INTO `tb_periode` (`id`,`kode`,`tahun`,`active`) VALUES
(1, '2023/2024', '2023/2024', '0'),
(2, '2024/2025', '2024/2025', '1'),
(3, '2025/2026', '2025/2026', '0');

-- sekolah
INSERT INTO `tb_sekolah` (`id`,`nama_sekolah`,`alamat_sekolah`,`email`,`status`,`website_sekolah`,`gambar_sekolah`) VALUES
(1, 'SMA Negeri 1 Bandung', 'Jl. Ir. H. Juanda No. 93, Bandung', 'info@sman1bandung.sch.id', 1, 'www.sman1bandung.sch.id', 'SMKAntartika2sda.jpg'),
(2, 'SMK Negeri 2 Bandung', 'Jl. Cihampelas No. 173, Bandung', 'info@smkn2bandung.sch.id', 1, 'www.smkn2bandung.sch.id', 'LOGO_PAL.jpg'),
(3, 'SMP Negeri 5 Bandung', 'Jl. Sumatera No. 40, Bandung', 'info@smpn5bandung.sch.id', 1, 'www.smpn5bandung.sch.id', 'bln.jpg');

-- kelas
INSERT INTO `kelas` (`id`,`kode`,`nama_kelas`) VALUES
(1, 'K01', '7A'),
(2, 'K02', '8A'),
(3, 'K03', '9A'),
(4, 'K04', '10 IPA 1'),
(5, 'K05', '11 IPS 1'),
(6, 'K06', '12 TKJ 1'),
(7, 'K07', '12 MM 1');

-- jurusan
INSERT INTO `jurusan` (`id`,`kode`,`nama_jurusan`,`detail`) VALUES
(1, 'IPA', 'Ilmu Pengetahuan Alam', 'IPA'),
(2, 'IPS', 'Ilmu Pengetahuan Sosial', 'IPS'),
(3, 'TKJ', 'Teknik Komputer dan Jaringan', 'TKJ'),
(4, 'MM', 'Multimedia', 'MM');

-- sikap / penilaian karakter
INSERT INTO `sikap` (`id`,`sikap`) VALUES
(1, 'Kedisiplinan'),
(2, 'Kejujuran'),
(3, 'Tanggung Jawab'),
(4, 'Kerjasama');

-- users: password semua akun = password
INSERT INTO `users` (`id`,`nik`,`nis`,`username`,`password`,`nama_lengkap`,`tempat_lahir`,`tgl_lahir`,`jenis_kelamin`,`agama`,`id_periode`,`id_sekolah`,`id_guru`,`id_kelas`,`id_jurusan`,`id_pimpinan`,`nomor_pkl`,`email`,`alamat`,`notelp`,`tgl_masuk`,`tgl_keluar`,`tahun_ajaran`,`jenjang`,`kelas`,`level`,`active`,`last_login`,`date_create`) VALUES
(1, NULL, NULL, 'admin', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Administrator', 'Bandung', '1990-01-01', 'L', 'islam', '2', NULL, 0, '', NULL, 1, NULL, 'admin@webreport.test', 'Jl. Merdeka No. 1, Bandung', '081200000001', '2024-07-01', '', '2024/2025', 'SMA', '', 'administrator', '1', NULL, '2024-07-01 08:00:00'),
(2, NULL, NULL, 'sekolah1', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Operator SMA Negeri 1 Bandung', 'Bandung', '1985-03-12', 'L', 'islam', '2', '1', 0, '', NULL, 1, NULL, 'operator@sman1bandung.sch.id', 'Jl. Ir. H. Juanda No. 93, Bandung', '081200000002', '2024-07-01', '', '2024/2025', 'SMA', '', 'sekolah', '1', NULL, '2024-07-01 08:00:00'),
(3, NULL, NULL, 'sekolah2', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Operator SMK Negeri 2 Bandung', 'Bandung', '1986-06-20', 'L', 'islam', '2', '2', 0, '', NULL, 1, NULL, 'operator@smkn2bandung.sch.id', 'Jl. Cihampelas No. 173, Bandung', '081200000003', '2024-07-01', '', '2024/2025', 'SMK', '', 'sekolah', '1', NULL, '2024-07-01 08:00:00'),
(10, '3273010101010001', '198001012005011001', 'guru1', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Budi Santoso, S.Pd.', 'Bandung', '1980-01-01', 'L', 'islam', '2', '1', 0, '4', '1', 1, NULL, 'budi.santoso@sman1bandung.sch.id', 'Jl. Cihampelas No. 10, Bandung', '081200000010', '2024-07-01', '', '2024/2025', 'SMA', '10 IPA 1', 'guru', '1', NULL, '2024-07-01 08:00:00'),
(11, '3273010101010002', '198502022006042002', 'guru2', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Siti Aminah, S.Pd.', 'Bandung', '1985-02-02', 'P', 'islam', '2', '1', 0, '5', '2', 1, NULL, 'siti.aminah@sman1bandung.sch.id', 'Jl. Dago No. 22, Bandung', '081200000011', '2024-07-01', '', '2024/2025', 'SMA', '11 IPS 1', 'guru', '1', NULL, '2024-07-01 08:00:00'),
(12, '3273010101010003', '198803032010011003', 'guru3', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Rudi Hartono, S.Kom.', 'Cimahi', '1988-03-03', 'L', 'islam', '2', '2', 0, '6', '3', 1, NULL, 'rudi.hartono@smkn2bandung.sch.id', 'Jl. Cimahi No. 5, Cimahi', '081200000012', '2024-07-01', '', '2024/2025', 'SMK', '12 TKJ 1', 'guru', '1', NULL, '2024-07-01 08:00:00'),
(20, '3273010202020011', '2024001', 'siswa1', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Andi Pratama', 'Bandung', '2007-01-15', 'L', 'islam', '2', '1', 10, '4', '1', 1, NULL, 'siswa1@webreport.test', 'Jl. Pendidikan No. 1, Bandung', '081200000021', '2024-07-15', '', '2024/2025', 'SMA', '10 IPA 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(21, '3273010202020012', '2024002', 'siswa2', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Bunga Lestari', 'Sumedang', '2007-04-22', 'P', 'islam', '2', '1', 10, '4', '1', 1, NULL, 'siswa2@webreport.test', 'Jl. Pendidikan No. 2, Bandung', '081200000022', '2024-07-15', '', '2024/2025', 'SMA', '10 IPA 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(22, '3273010202020013', '2024003', 'siswa3', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Citra Dewi', 'Garut', '2008-02-11', 'P', 'islam', '2', '1', 11, '5', '2', 1, NULL, 'siswa3@webreport.test', 'Jl. Pendidikan No. 3, Bandung', '081200000023', '2024-07-15', '', '2024/2025', 'SMA', '11 IPS 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(23, '3273010202020014', '2024004', 'siswa4', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Dedi Kurniawan', 'Bandung', '2008-05-30', 'L', 'islam', '2', '1', 11, '5', '2', 1, NULL, 'siswa4@webreport.test', 'Jl. Pendidikan No. 4, Bandung', '081200000024', '2024-07-15', '', '2024/2025', 'SMA', '11 IPS 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(24, '3273010202020015', '2024005', 'siswa5', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Eka Putri', 'Cimahi', '2007-09-08', 'P', 'islam', '2', '2', 12, '6', '3', 1, NULL, 'siswa5@webreport.test', 'Jl. Pendidikan No. 5, Bandung', '081200000025', '2024-07-15', '', '2024/2025', 'SMA', '12 TKJ 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(25, '3273010202020016', '2024006', 'siswa6', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Fajar Nugroho', 'Bandung', '2007-11-19', 'L', 'islam', '2', '2', 12, '6', '3', 1, NULL, 'siswa6@webreport.test', 'Jl. Pendidikan No. 6, Bandung', '081200000026', '2024-07-15', '', '2024/2025', 'SMA', '12 TKJ 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(26, '3273010202020017', '2024007', 'siswa7', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Gita Rahmawati', 'Bandung', '2008-07-07', 'P', 'islam', '2', '2', 12, '7', '4', 1, NULL, 'siswa7@webreport.test', 'Jl. Pendidikan No. 7, Bandung', '081200000027', '2024-07-15', '', '2024/2025', 'SMA', '12 MM 1', 'siswa', '1', NULL, '2024-07-01 08:00:00'),
(27, '3273010202020018', '2024008', 'siswa8', '$2y$10$egrRfqkUVqY46ffGk24pCujXmdVRbvvna14b8bAWUNj6g4WXy955m', 'Hadi Wijaya', 'Bogor', '2007-12-25', 'L', 'islam', '2', '1', 10, '4', '1', 1, NULL, 'siswa8@webreport.test', 'Jl. Pendidikan No. 8, Bandung', '081200000028', '2024-07-15', '', '2024/2025', 'SMA', '10 IPA 1', 'siswa', '1', NULL, '2024-07-01 08:00:00');

-- category (kegiatan per siswa)
INSERT INTO `category` (`id`,`nama_category`,`id_siswa`,`rata_rata`) VALUES
(1, 'Praktikum Biologi', 20, '88'),
(2, 'Olimpiade Sains', 20, '85'),
(3, 'Praktikum Biologi', 21, '90'),
(4, 'Olimpiade Sains', 21, '87'),
(5, 'Studi Lapangan Sosial', 22, '84'),
(6, 'Debat Ekonomi', 22, '80'),
(7, 'Studi Lapangan Sosial', 23, '82'),
(8, 'Debat Ekonomi', 23, '79'),
(9, 'Konfigurasi Jaringan', 24, '88'),
(10, 'Administrasi Server', 24, '86'),
(11, 'Konfigurasi Jaringan', 25, '85'),
(12, 'Administrasi Server', 25, '83'),
(13, 'Desain Grafis', 26, '92'),
(14, 'Produksi Video', 26, '89'),
(15, 'Praktikum Biologi', 27, '81'),
(16, 'Olimpiade Sains', 27, '78');

-- kegiatan siswa
INSERT INTO `tb_kegiatan` (`id`,`id_periode`,`id_siswa`,`id_sekolah`,`id_category`,`kegiatan`,`tgl_kegiatan`,`uraian`,`gambar_kegiatan`,`nilai`) VALUES
(1, '2', '20', '1', 1, 'Praktikum Biologi', '2024-09-07', 'Mengamati struktur sel tumbuhan dengan mikroskop', '', '90'),
(2, '2', '20', '1', 2, 'Olimpiade Sains', '2024-09-14', 'Pembinaan soal olimpiade bidang biologi', '', '88'),
(3, '2', '20', '1', 1, 'Praktikum Biologi', '2024-09-21', 'Mengamati struktur sel tumbuhan dengan mikroskop', '', '86'),
(4, '2', '20', '1', 2, 'Olimpiade Sains', '2024-09-28', 'Pembinaan soal olimpiade bidang biologi', '', '92'),
(5, '2', '21', '1', 3, 'Praktikum Biologi', '2024-09-07', 'Mengamati proses fotosintesis dengan uji Ingenhousz', '', '88'),
(6, '2', '21', '1', 4, 'Olimpiade Sains', '2024-09-14', 'Pembinaan soal olimpiade bidang biologi', '', '90'),
(7, '2', '21', '1', 3, 'Praktikum Biologi', '2024-09-21', 'Mengamati proses fotosintesis dengan uji Ingenhousz', '', '85'),
(8, '2', '21', '1', 4, 'Olimpiade Sains', '2024-09-28', 'Pembinaan soal olimpiade bidang biologi', '', '87'),
(9, '2', '22', '1', 5, 'Studi Lapangan Sosial', '2024-09-07', 'Observasi interaksi sosial di pasar tradisional', '', '84'),
(10, '2', '22', '1', 6, 'Debat Ekonomi', '2024-09-14', 'Latihan debat bertema kebijakan ekonomi', '', '82'),
(11, '2', '22', '1', 5, 'Studi Lapangan Sosial', '2024-09-21', 'Observasi interaksi sosial di pasar tradisional', '', '86'),
(12, '2', '22', '1', 6, 'Debat Ekonomi', '2024-09-28', 'Latihan debat bertema kebijakan ekonomi', '', '80'),
(13, '2', '23', '1', 7, 'Studi Lapangan Sosial', '2024-09-07', 'Wawancara pelaku UMKM di lingkungan sekolah', '', '80'),
(14, '2', '23', '1', 8, 'Debat Ekonomi', '2024-09-14', 'Latihan debat bertema kebijakan ekonomi', '', '78'),
(15, '2', '23', '1', 7, 'Studi Lapangan Sosial', '2024-09-21', 'Wawancara pelaku UMKM di lingkungan sekolah', '', '82'),
(16, '2', '23', '1', 8, 'Debat Ekonomi', '2024-09-28', 'Latihan debat bertema kebijakan ekonomi', '', '79'),
(17, '2', '24', '2', 9, 'Konfigurasi Jaringan', '2024-09-07', 'Konfigurasi VLAN pada switch manageable', '', '88'),
(18, '2', '24', '2', 10, 'Administrasi Server', '2024-09-14', 'Instalasi dan konfigurasi web server', '', '85'),
(19, '2', '24', '2', 9, 'Konfigurasi Jaringan', '2024-09-21', 'Konfigurasi VLAN pada switch manageable', '', '90'),
(20, '2', '24', '2', 10, 'Administrasi Server', '2024-09-28', 'Instalasi dan konfigurasi web server', '', '86'),
(21, '2', '25', '2', 11, 'Konfigurasi Jaringan', '2024-09-07', 'Konfigurasi routing statis antar jaringan', '', '85'),
(22, '2', '25', '2', 12, 'Administrasi Server', '2024-09-14', 'Instalasi dan konfigurasi web server', '', '83'),
(23, '2', '25', '2', 11, 'Konfigurasi Jaringan', '2024-09-21', 'Konfigurasi routing statis antar jaringan', '', '84'),
(24, '2', '25', '2', 12, 'Administrasi Server', '2024-09-28', 'Instalasi dan konfigurasi web server', '', '82'),
(25, '2', '26', '2', 13, 'Desain Grafis', '2024-09-07', 'Membuat poster kegiatan sekolah dengan vektor', '', '92'),
(26, '2', '26', '2', 14, 'Produksi Video', '2024-09-14', 'Editing video dokumentasi kegiatan sekolah', '', '90'),
(27, '2', '26', '2', 13, 'Desain Grafis', '2024-09-21', 'Membuat poster kegiatan sekolah dengan vektor', '', '94'),
(28, '2', '26', '2', 14, 'Produksi Video', '2024-09-28', 'Editing video dokumentasi kegiatan sekolah', '', '89'),
(29, '2', '27', '1', 15, 'Praktikum Biologi', '2024-09-07', 'Pengamatan jaringan hewan dengan preparat awetan', '', '80'),
(30, '2', '27', '1', 16, 'Olimpiade Sains', '2024-09-14', 'Pembinaan soal olimpiade bidang biologi', '', '78'),
(31, '2', '27', '1', 15, 'Praktikum Biologi', '2024-09-21', 'Pengamatan jaringan hewan dengan preparat awetan', '', '82'),
(32, '2', '27', '1', 16, 'Olimpiade Sains', '2024-09-28', 'Pembinaan soal olimpiade bidang biologi', '', '81');

-- absensi siswa
INSERT INTO `tb_absensi` (`id`,`id_siswa`,`jam_masuk`,`jam_pulang`,`tgl_mulai`,`tgl_akhir`,`upload_data`,`keterangan`,`id_sekolah`,`id_periode`,`tgl`,`status`) VALUES
(1, '20', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '1', '2', '2024-09-02', 1),
(2, '20', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '1', '2', '2024-09-09', 1),
(3, '20', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '1', '2', '2024-09-16', 1),
(4, '20', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '1', '2', '2024-09-23', 1),
(5, '20', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '1', '2', '2024-09-30', 1),
(6, '21', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '1', '2', '2024-09-02', 1),
(7, '21', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '1', '2', '2024-09-09', 1),
(8, '21', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '1', '2', '2024-09-16', 1),
(9, '21', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '1', '2', '2024-09-23', 1),
(10, '21', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '1', '2', '2024-09-30', 1),
(11, '22', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '1', '2', '2024-09-02', 1),
(12, '22', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '1', '2', '2024-09-09', 1),
(13, '22', '-', '-', '2024-09-16', '2024-09-16', '2024-09-16', 'Sakit', '1', '2', '2024-09-16', 2),
(14, '22', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '1', '2', '2024-09-23', 1),
(15, '22', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '1', '2', '2024-09-30', 1),
(16, '23', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '1', '2', '2024-09-02', 1),
(17, '23', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '1', '2', '2024-09-09', 1),
(18, '23', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '1', '2', '2024-09-16', 1),
(19, '23', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '1', '2', '2024-09-23', 1),
(20, '23', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '1', '2', '2024-09-30', 1),
(21, '24', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '2', '2', '2024-09-02', 1),
(22, '24', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '2', '2', '2024-09-09', 1),
(23, '24', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '2', '2', '2024-09-16', 1),
(24, '24', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '2', '2', '2024-09-23', 1),
(25, '24', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '2', '2', '2024-09-30', 1),
(26, '25', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '2', '2', '2024-09-02', 1),
(27, '25', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '2', '2', '2024-09-09', 1),
(28, '25', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '2', '2', '2024-09-16', 1),
(29, '25', '-', '-', '2024-09-23', '2024-09-23', '2024-09-23', 'Izin', '2', '2', '2024-09-23', 3),
(30, '25', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '2', '2', '2024-09-30', 1),
(31, '26', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '2', '2', '2024-09-02', 1),
(32, '26', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '2', '2', '2024-09-09', 1),
(33, '26', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '2', '2', '2024-09-16', 1),
(34, '26', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '2', '2', '2024-09-23', 1),
(35, '26', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '2', '2', '2024-09-30', 1),
(36, '27', '07:30:00', '15:00:00', '2024-09-02', '2024-09-02', '2024-09-02', 'Hadir', '1', '2', '2024-09-02', 1),
(37, '27', '07:30:00', '15:00:00', '2024-09-09', '2024-09-09', '2024-09-09', 'Hadir', '1', '2', '2024-09-09', 1),
(38, '27', '07:30:00', '15:00:00', '2024-09-16', '2024-09-16', '2024-09-16', 'Hadir', '1', '2', '2024-09-16', 1),
(39, '27', '07:30:00', '15:00:00', '2024-09-23', '2024-09-23', '2024-09-23', 'Hadir', '1', '2', '2024-09-23', 1),
(40, '27', '07:30:00', '15:00:00', '2024-09-30', '2024-09-30', '2024-09-30', 'Hadir', '1', '2', '2024-09-30', 1);

-- nilai sikap siswa
INSERT INTO `nilai` (`id`,`id_sikap`,`id_users`,`nilai`) VALUES
(1, 1, 20, 90),
(2, 2, 20, 88),
(3, 3, 20, 92),
(4, 4, 20, 85),
(5, 1, 21, 88),
(6, 2, 21, 90),
(7, 3, 21, 86),
(8, 4, 21, 88),
(9, 1, 22, 85),
(10, 2, 22, 84),
(11, 3, 22, 88),
(12, 4, 22, 86),
(13, 1, 23, 82),
(14, 2, 23, 80),
(15, 3, 23, 84),
(16, 4, 23, 83),
(17, 1, 24, 89),
(18, 2, 24, 87),
(19, 3, 24, 90),
(20, 4, 24, 88),
(21, 1, 25, 84),
(22, 2, 25, 83),
(23, 3, 25, 86),
(24, 4, 25, 85),
(25, 1, 26, 93),
(26, 2, 26, 91),
(27, 3, 26, 95),
(28, 4, 26, 90),
(29, 1, 27, 80),
(30, 2, 27, 82),
(31, 3, 27, 83),
(32, 4, 27, 81);

-- program bimbingan
INSERT INTO `program` (`id`,`judul`,`isi`,`date_create`,`gambar_program`) VALUES
(1, 'Bimbingan Belajar Intensif', 'Program bimbingan belajar intensif untuk persiapan ujian sekolah dan ujian nasional. Materi disusun per mata pelajaran dengan pengajar berpengalaman dan evaluasi berkala setiap pekan.', '2024-07-01', 'pict1.jpg'),
(2, 'Try Out & Simulasi Ujian', 'Simulasi ujian dengan format dan waktu yang sama seperti ujian sebenarnya, dilengkapi pembahasan hasil try out untuk mengukur kesiapan siswa.', '2024-07-05', 'pict2.jpg'),
(3, 'Kelas Keterampilan Komputer', 'Kelas keterampilan komputer meliputi pengenalan perangkat lunak perkantoran, desain grafis dasar, dan pemrograman dasar untuk siswa.', '2024-07-10', 'pict3.jpg');

-- slider (file mengacu ke uploads/slider/)
INSERT INTO `slider` (`id`,`username`,`namafile`,`file`,`date_create`) VALUES
(1, 'admin', 'Slide Banner 1', 'BANNER1.jpg', '2024-07-01'),
(2, 'admin', 'Slide Banner 2', '45.jpg', '2024-07-01');

-- galeri (file mengacu ke uploads/galeri/)
INSERT INTO `galeri` (`id`,`nama_galeri`,`create_date`,`sampul_galeri`) VALUES
(1, 'Kegiatan Belajar Mengajar', '2024-09-01', 'BANNER1.jpg'),
(2, 'Outbound Siswa', '2024-10-15', 'BANNER2.jpg');

INSERT INTO `item_galeri` (`id`,`id_galeri`,`nama_file`,`date_upload`) VALUES
(1, 1, 'BANNER1.jpg', '2024-09-01'),
(2, 1, 'BANNER2.jpg', '2024-09-01'),
(3, 2, 'BANNER3.jpg', '2024-10-15');

-- video (file video tidak disertakan, pratinjau bisa 404)
INSERT INTO `video` (`id`,`nama_video`,`create_date`) VALUES
(1, 'Profil LBB SSC SDA', '2024-07-01'),
(2, 'Kegiatan Belajar', '2024-08-01');

INSERT INTO `item_video` (`id`,`id_video`,`nama_file`,`date_upload`) VALUES
(1, 1, 'profil.mp4', '2024-07-01'),
(2, 2, 'kegiatan.mp4', '2024-08-01');

-- pendaftaran
INSERT INTO `pendaftaran` (`id`,`nama_sekolah`,`alamat_sekolah`,`email`,`tgl_masuk`,`tgl_keluar`,`foto_surat`,`keperluan`) VALUES
(1, 'SMA Negeri 1 Bandung', 'Jl. Ir. H. Juanda No. 93, Bandung', 'info@sman1bandung.sch.id', '2024-09-02', '2024-09-30', '', 'Observasi kegiatan belajar mengajar dan administrasi sekolah'),
(2, 'SMK Negeri 2 Bandung', 'Jl. Cihampelas No. 173, Bandung', 'info@smkn2bandung.sch.id', '2024-10-01', '2024-10-31', '', 'Studi banding program praktik kerja lapangan');

-- magang
INSERT INTO `magang` (`id`,`Keterangan`,`email`,`tanggal_pengajuan`,`foto`) VALUES
(1, 'Pengajuan magang mahasiswa semester 5 program studi informatika selama 3 bulan', 'mahasiswa1@kampus.ac.id', '2024-08-01', ''),
(2, 'Pengajuan magang mahasiswa semester 6 program studi sistem informasi selama 2 bulan', 'mahasiswa2@kampus.ac.id', '2024-08-10', '');

SET FOREIGN_KEY_CHECKS = 1;
SET UNIQUE_CHECKS = 1;
