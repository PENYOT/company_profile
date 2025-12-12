-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2025 at 09:51 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company_smk`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `school_logo` text NOT NULL,
  `school_banner` varchar(255) NOT NULL,
  `school_tagline` varchar(255) NOT NULL,
  `school_description` text NOT NULL,
  `since` date NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `school_name`, `school_logo`, `school_banner`, `school_tagline`, `school_description`, `since`, `alamat`) VALUES
(12, 'SMKN TEMBARAK', '1758178565_logo.png', '1758858627_banner.png', 'TIADA HARI TANPA INOVASI', 'Pembangunan SMK Negeri Tembarak dimulai pada tanggal 22 Januari 2007. Peletakan batu pertama dilakukan oleh Kepala Dinas Pendidikan Kabupaten Temanggung. Dana untuk pembangunan bersumber dari dana Imbal Swadaya Pemerintah Pusat. SMK Negeri Negeri Tembarak mulai menerima siswa baru pada tahun ajaran 2007/2008, peresmian gedung sekolah oleh Menteri Pendidikan Nasional pada hari Sabtu, tanggal 16 Februari 2008.', '1212-12-12', 'Alamat : Jl. Mantenan, Mantenan, Greges, Kec. Tembarak, Kabupaten Temanggung, Jawa Tengah'),
(13, 'SMKN TEMBARAK', '1758510963_logo.png', '1758976927_banner.png', 'Foto Bersama Guru Beserta Staff SMKN TEMBARAK', 'SMK Negeri Tembarak memberikan kesempatan kepada lulusan SMP/MTs dan yang sederajat untuk melanjutkan sekolah di SMK Negeri Tembarak, adapun program keahlian yang dibuka adalah program keahlian Teknik Mekatronika, Teknik Elektronika Industri dan Rekayasa Perangkat Lunak. SMK Negeri Tembarak memiliki nilai akreditasi A.', '1111-11-11', 'Alamat : Jl. Mantenan, Mantenan, Greges, Kec. Tembarak, Kabupaten Temanggung, Jawa Tengah');

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` bigint NOT NULL,
  `image` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `tittle` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`id`, `image`, `author`, `date`, `tittle`, `description`) VALUES
(2, '1759590346.png', 'admin', '2025-04-30', 'SMK Negeri Tembarak Juara 3 O2SN dan POR Tahun 2025', 'Cabor Renang\r\n1. Renang Putra juara 2 : Andriano Pratama ( XEE)\r\n2. Renang putri juara 2: Hesti Anjarwati ( XI RPL C )\r\nPembimbing Ibu Sinung Rahayu\r\nCabor Bulu tangkis\r\n1. Tunggal putra juara 3: M Dheka Angga ( XIMB)\r\n2. Tunggal Putra juara 3: Surya Bima (XIMA)\r\nPembimbing Bapak Suryanto\r\nCabor catur\r\n1. Catur putra juara 3: Yusuf Tegar (XI MA)\r\nPembimbing Bapak Taufiq\r\nCabor Futsal\r\nTim Futsal Putri juara 2:\r\n1. Andini Nessa (XI RPL A)\r\n2. Rahma Putri Aulia ( X PPLG C)\r\n3. Silvia Pramitha Anjani ( Xl EC)\r\n4. Valent Ariella E (X PPLG A)\r\n5. Hesti Anjarwati ( XI RPL C)\r\n6. Tarisa Yulianti (XII RPL B)\r\n7. Argeeta Agustin Dwi ( XED)\r\n8. Diana Larasati (XI RPL C)\r\n9. Diva Nur Elvina (X PPLG C)\r\n10. Desvita Melanie Putri ( XED)\r\nPembimbing Bapak Hendi Agus W dan Bapak Heri Setiyono');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint NOT NULL,
  `announcements_tittle` varchar(255) NOT NULL,
  `announcements_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date` date NOT NULL,
  `announcements_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `announcements_tittle`, `announcements_image`, `date`, `announcements_description`) VALUES
(3, 'Perayaan Dies Natalis SMK Negeri Tembarak Ke - 18 \" Pragati Sahityam \"', '1761723644.png', '2025-12-21', 'Peringatan Dies Natalis SMK Negeri Tembarak Ke – 18  Datang dan saksikan, rangkaian kegiatan peringatan Dies Natalis SMK Negeri Tembarak ke-18 21 – 22 Januari 2025 Di Lapangan Upacara SMK Negeri Tembarak (Terbuka untuk umum)  Dalam rangka penanaman rasa cinta pada Almamater dan bertepatan dengan hari berdirinya SMK Negeri Tembarak, peringatan Dies Natalis SMK Negeri Tembarak ke-18 kali ini diisi dengan semangat meningkatkan solidaritas, mempererat kekeluargaan, dan menguatkan karakter dalam bentuk kegiatan olahraga, keagamaan dan kesenian (olah raga, rasa dan karsa) yang dapat meningkatkan kerukunan warga sekolah, karakter sekaligus menjaring bakat dan minat siswa. Rangkaian kegiatan berlangsung pada hari Selasa – Jumat, 21 – 24 Januari 2025 dengan mengusung tema Pragati Sahityam, 18 Tahun Kebersamaan Skanibar mewujudkan solidaritas dan kerukunan.  Rangkaian kegiatan Dies Natalis SMK Negeri Tembarak ke-18 :  Selasa, 21 Januari 2025 (terbuka untuk umum) Bazar dan Pentas Seni – Topeng ireng – Warok – Idakep – Bangilun  Rabu, 22 Januari 2025 (terbuka untuk umum) – Ceremony peringatan Dies Natalis SMK Negeri Tembarak – Penampilan Band SMK dan UNIMA  Kamis, 23 Januari 2025 (khusus warga SMK Negeri Tembarak) – Pengajian dan Sholawat dalam rangka memperingati Isra’ Mi’raj Nabi Muhammad SAW  Jumat, 24 Januari 2025 (khusus warga SMK Negeri Tembarak) – Jalan sehat keluarga besar SMK – Kembul megono'),
(4, 'Serah Terima Jabatan Organisasi Siswa SMK Negeri Tembarak', '1761723908.png', '2025-01-13', '    Organisasi Siswa Intra Sekolah atau yang disingkat OSIS dalam pendidikan di Indonesia, adalah sebuah organisasi resmi tunggal di sekolah yang diakui oleh Kementerian Pendidikan sejak 21 Maret 1970. Organisasi ini memiliki peran sebagai penggerak siswa untuk aktif berkontribusi di sekolah. OSIS merupakan wadah pembinaan kesiswaan di sekolah untuk pengembangan minat, bakat serta potensi siswa. OSIS berfungsi sebagai wadah untuk membicarakan beberapa hal tentang sekolah lebih lanjut, seperti acara, lomba, dan lain sebagainya.\r\n    Di SMK Negeri Tembarak, tumbuh banyak organisasi lain selain OSIS yang berperan dalam pengembangan bakat minat dan potensi siswa melalui kegiatan ekstrakurikuler. Diantaranya adalah : Pramuka, PMR, Pecinta Alam, Majlis Taklim, PKS, Tonti, dan Adiwiyata.\r\nSehubungan dengan berakhirnya masa jabatan pengurus organisasi siswa masa bakti 2023/2024 maka dilakukan serah terima jabatan (SERTIJAB) dari pengurus lama kepada pengurus baru. Acara ini dilakukan setelah Apel Pagi pada hari Senin, 13 Januari 2025 di Lapangan Upacara. Serah terima jabatan di hadiri oleh pengurus inti setiap organisasi siswa masa bakti 2023/2024 dan pengurus inti masa bakti 2024/2025 dan disaksikan oleh semua siswa SMK Negeri Tembarak serta para guru.\r\n    Serah terima jabatan ini diawali dengan masuknya para ketua organisasi siswa baik lama maupun baru ke tengah lapangan. Dilanjutkan dengan penyerahan bendera organisasi dari ketua lama kepada ketua baru sebagai symbol dari estafet kepemimpinan setiap organisasi, dan dilanjutkan dengan penandatanganan berita acara serah terima jabatan, di hadapan Kepala Sekolah dan Pembina kegiatan masing-masing organisasi.\r\n     Dalam sambutan yang disampaikan oleh Kepala Sekolah, Ibu Aster Aswiny, S.Pd., M.Pd, beliau menyampaikan ucapan terimakasih kepada pengurus lama yang telah mendarmabaktikan waktu tenaga dan pikiran selama satu tahun kemarin untuk memberikan yang terbaik bagi sekolah. Sedangkan bagi pengurus baru untuk terus semangat berkarya, tidak pantang menyerah dalam melaksanakan tugasnya. Semoga apa yang dilakukan dapat bermanfaat bagi semuanya dalam kehidupan kelak.\r\n    Berikut adalah nama – nama pelaksana serah terima jabatan organisasi siswa SMK Negeri Tembarak :\r\n\r\nOSIS :\r\nKetua lama : Ahmad Arul Aliyudin\r\nKetua baru : Sandy Kurniawan\r\n\r\nPramuka PA :\r\nKetua lama : MUHAMMAD SALMAN EKA SAPUTRA\r\nKetua baru : ILHAM MAULANA HAKIM\r\n\r\nPramuka PI :\r\nKetua Lama : NIDA’UL AMANAH\r\nKetua Baru : BELLA PUSPITA\r\n\r\nMajlis Taklim :\r\nKetua lama : SALSABILA AMELIA ROSYA\r\nKetua baru : ILHAM MAULANA HAKIM\r\n\r\nPMR :\r\nKetua lama :Zulfa Al Zahra\r\nKetua baru :Zhavvira Putri Kurniawan\r\n\r\nPKS :\r\nKetua lama : Muhammad Bagas Siagian\r\nKetua baru :Arelia Arkadewi Budi Sulistyo\r\n\r\nTonti :\r\nKetua lama :Revan Fathurozaq\r\nKetua baru : Saefudin dwi aji Wibowo\r\n\r\nPecinta Alam :\r\nKetua lama :Setya ardientama\r\nKetua baru : Anas Adi pratama\r\n\r\nAdiwiyata :\r\nKetua lama : Sanaya Ribian Rasiwi\r\nKetua baru : Hannan Diyna alifa'),
(5, 'SELAMAT!!! SMK Negeri Tembarak Juara 3 O2SN dan POR Tahun 2025', '1761724023.png', '2025-04-30', '    Prestasi membanggakan kembali ditorehkan oleh siswa siswi SMK Negeri Tembarak dalam Olimpiade Olahraga Siswa Nasional (O2SN) dan Pekan Olahraga (POR) SMK Kabupaten Temanggung Tahun 2025.\r\n    Kompetisi ini digelar pada 28 – 30 April 2025 di Kabupaten Temanggung dan mempertemukan talenta-talenta terbaik dari SMK Negeri Swasta di Kabupaten Temanggung.\r\n    Beberapa siswa SMK Negeri Tembarak sukses menyabet kejuaraan di beberapa cabang lomba. Berikut hasil perolehan kejuaraan siswa SMK Negeri Tembarak :\r\nCabor Renang\r\n1. Renang Putra juara 2 : Andriano Pratama ( XEE)\r\n2. Renang putri juara 2: Hesti Anjarwati ( XI RPL C )\r\nPembimbing Ibu Sinung Rahayu\r\nCabor Bulu tangkis\r\n1. Tunggal putra juara 3: M Dheka Angga ( XIMB)\r\n2. Tunggal Putra juara 3: Surya Bima (XIMA)\r\nPembimbing Bapak Suryanto\r\nCabor catur\r\n1. Catur putra juara 3: Yusuf Tegar (XI MA)\r\nPembimbing Bapak Taufiq\r\nCabor Futsal\r\nTim Futsal Putri juara 2:\r\n1. Andini Nessa (XI RPL A)\r\n2. Rahma Putri Aulia ( X PPLG C)\r\n3. Silvia Pramitha Anjani ( Xl EC)\r\n4. Valent Ariella E (X PPLG A)\r\n5. Hesti Anjarwati ( XI RPL C)\r\n6. Tarisa Yulianti (XII RPL B)\r\n7. Argeeta Agustin Dwi ( XED)\r\n8. Diana Larasati (XI RPL C)\r\n9. Diva Nur Elvina (X PPLG C)\r\n10. Desvita Melanie Putri ( XED)\r\nPembimbing Bapak Hendi Agus W dan Bapak Heri Setiyono\r\n\r\n    Atas perolehan tersebut, SMK Negeri Tembarak menempati peringkat ke – 3 perolehan medali dari 21 SMK di Kabupaten Temanggung.\r\n    Kepala Sekolah Aster Aswiny, S.Pd., M.Pd, memberikan apresiasi yang tinggi kepada para siswa dan Pembina di masing-masing cabang lomba, yang telah berjuang dan menorehkan prestasi yang membanggakan. Prestasi ini harus dipertahankan, ditingkatkan, dan menjadi motivasi baik untuk siswa maupun guru, dalam mengembangkan bakat dan minat siswa dengan lebih baik agar muncul potensi-potensi siswa yang bisa dibanggakan dalam kompetisi kompetisi berikutnya.'),
(6, 'SMK Negeri Tembarak Gelar Karya Projek Penguatan Profil Pelajar Pancasila Bazar dan Parade Tari Nusantara', '1761724088.png', '2025-06-17', '    Gelar Karya P5 merupakan salah satu komponen dalam kurikulum merdeka yang dilakukan oleh satuan pendidikan yang telah menerapkan kurikulum tersebut. Di dalam Kurikulum Merdeka, dicantumkan aspek P5 yang memberikan wadah bagi peserta didik untuk membuat suatu proyek yang berkaitan dengan Profil Pelajar Pancasila. Maka dari itu gelar karya P5 perlu dilakukan untuk memperkuat karakter dan pencapaian kompetensi siswa yang sesuai dengan profil pelajar Pancasila.\r\n\r\n    Gelar Karya P5 di SMK Negeri Tembarak sebagai penutup kegiatan pembelajaran berbasis projek selama satu tahun pelajaran, diselenggarakan selama dua hari pada tanggal 16 – 17 Juni 2026. Mengusung Tema “Satu Indonesia, Menari untuk Negeri”, gelar karya P5 berlangsung dengan meriah dan sukses. Kegiatan diisi dengan penampilan tari nusantara oleh siswa kelas X sebanyak 8 tampilan, dan dimeriahkan dengan bazar “Gelar Karya Gelar Rasa” oleh siswa kelas XI sebanyak 8 stand. Melalui kegiatan ini diharapkan seluruh siswa SMK Negeri Tembarak dapat mengenali sekaligus memperkaya khasanah budaya nasional, serta turut berperan dalam menjaga kelestarian budaya nasional yang semakin luntur karena perkembangan jaman, ilmu pengetahuan dan teknologi.\r\n\r\n    Berikut adalah tarian yang dipertunjukkan dalam gelar karya : tari kipas, tari lilin, tari Dayak, tari andhira, tari saman, tari kecak, tari sajojo, dan tari tor tor. Pertunjukan tari semakin meriah dengan penampilan dari OSIS SMK N Tembarak, yang menyumbangkan tari warok di akhir pelaksanaan Gelar Karya P5 tahun ini.\r\n    Salah satu warga sekitar yang turut menyaksikan berbagai penampilan siswa dan menikmati aneka jajanan di Bazar siswa, Ibu Devi, mengaku terhibur dan sangat menikmati kegiatan ini. Beliau menyampaikan bahwa kegiatan di SMK Negeri Tembarak berlangsung meriah dan memberikan hiburan tersendiri bagi warga sekitar sekolah. Hal ini menarik perhatian warga dan berharap ke depan sekolah dapat menyelenggarakan kegiatan serupa.');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint NOT NULL,
  `image` varchar(255) NOT NULL,
  `tittle` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `author` varchar(255) NOT NULL,
  `update_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `image`, `tittle`, `date`, `author`, `update_at`, `content`) VALUES
(2, '1758077593.png', ' Upacara Memperingati HUT RI Ke – 80 DI SMK Negeri Tembarak', '2025-08-17', 'admin smk', '2025-09-17 02:53:13', 'Dalam rangka memperingati Hari Ulang Tahun Kemerdekaan RI ke – 80 tahun 2025, SMK Negeri Tembarak melangsungkan upacara bendera tepat pada hari Minggu, 17 Agustus 2025. Upacara berjalan dengan tertib dan khidmat.\r\n    Bertindak sebagai Pembina upacara adalah Kepala SMK Negeri Tembarak, Ibu Aster Aswiny, S.Pd., M.Pd. Sedangkan petugas upacara merupakan tim pleton inti SMK Negeri Tembarak yang telah melaksanakan persiapan dan latihan selama dua pekan sebelum mereka bertugas. Serta didukung oleh Tim Paduan Suara Gita Bahana Skanibar. Melalui latihan yang rutin, kontinu, dan konsisten, petugas upacara dapat menjalankan tugas dengan baik, lancar, dan sukses.\r\n     Upacara bendera dilangsungkan di lapangan upacara SMK Negeri Tembarak, diikuti oleh seluruh murid kelas X, kelas XI, dan seluruh Guru Tenaga Kependidikan. Tidak semua murid mengikuti upacara di sekolah. Dalam kesempatan ini, satu pleton mengikuti upacara di Lapangan Desa Banaran Tembarak, satu pleton mengikuti upacara di halaman Polsek Tembarak, dan tiga pleton mengikuti upacara di halaman Kecamatan Tembarak. Lebih dari 15 murid SMKN Tembarak juga bertugas sebagai pasukan pengibar bendera di Kecamatan Tembarak. Hal ini merupakan wujud peran aktif SMK berkolaborasi bersama masyarakat dan instansi terkait dalam merayakan kemerdekaan RI Ke – 80 tahun ini.\r\n    Jalannya upacara di SMK Negeri Tembarak mengikuti pedoman peringatan HUT Ke – 80 RI Tahun 2025 sebagaimana dirilis oleh Kementerian Sekretaris Negara (Kemensetneg) yang tertuang dalam SE Mensesneg Nomor B-25/M/S/TU.00.03/08/2025. Diawali dengan pengibaran bendera merah putih, pembacaan naskah proklamasi, pembacaan naskah UUD 1945, amanat Pembina upacara, dan doa, serta diakhiri dengan menyanyikan lagu-lagu nasional oleh Paduan Suara Gita Bahana Skanibar.'),
(6, '1759153207.png', 'SMK Negeri Tembarak Umumkan Hasil Seleksi Penerimaan Murid Baru Tahun Ajaran 2025/2026', '2025-07-11', 'Admin Smk', '2025-09-29 13:40:07', 'Berdasarkan Petunjuk Operasional Penyelenggaraan Sistem Penerimaan Murid Baru (SPMB) Tahun Ajaran 2025/2026 Nomor 400.3/06780/2025, yang merupakan perubahan atas Keputusan Kepala Dinas Pendidikan dan Kebudayaan Provinsi Jawa Tengah Nomor 400.3/06483, seluruh SMA dan SMK Negeri di Provinsi Jawa Tengah serentak melaksanakan pengumuman hasil seleksi pada hari Sabtu, 21 Juni 2025.\r\n\r\n    SMK Negeri Tembarak sebagai salah satu lembaga pendidikan Sekolah Menengah Kejuruan di Kabupaten Temanggung Provinsi Jawa Tengah, turut menyampaikan hasil seleksi kepada masyarakat secara resmi sesuai dengan jadwal yang telah ditetapkan. Pengumuman ini menjadi penanda penting dari berakhirnya tahapan seleksi yang telah dilaksanakan secara daring dan luring melalui sistem SPMB Provinsi Jawa Tengah yang telah berlangsung sejak 26 Mei 2025. Proses SPMB di SMK Negeri Tembarak, di awali dengan rangkaian kegiatan sebagai berikut :\r\n\r\nPengajuan akun (daring) : 26 Mei 2025 – 12 Juni 2025\r\nVerifikasi berkas (luring) : 27 Mei 2025 – 12 Juni 2025\r\nAktivasi akun (daring)      : 3 Juni 2025 – 12 Juni 2025\r\nPendaftaran (daring)        : 14 Juni 2025 – 18 Juni 2025\r\n   Jumlah pendaftar ke SMK Negeri Tembarak pada tahun ini tercatat mencapai lebih dari 450 peserta, yang berasal dari berbagai SMP di wilayah sekitar, bahkan beberapa dari luar kecamatan Tembarak. Setelah melalui proses seleksi berdasarkan jalur prestasi, afirmasi, dan jarak terdekat, sekolah menerima sebanyak 288 Murid sesuai kuota yang ditetapkan oleh dinas, dengan rincian kuota sebagai berikut :\r\n\r\nNo\r\n\r\nProgram Keahlian\r\n\r\nKuota\r\n\r\nAfirmasi\r\n\r\nJarak Terdekat\r\n\r\nPrestasi\r\n\r\n1\r\n\r\nTeknik Elektronika\r\n\r\n27\r\n\r\n18\r\n\r\n135\r\n\r\n2\r\n\r\nPengembangan Perangkat Lunak dan Gim\r\n\r\n17\r\n\r\n10\r\n\r\n81\r\n\r\n    Ketua Pelaksana SPMB SMK Negeri Tembarak, Bapak Imam Rosyidi Kurniawan, S.Kom, menyampaikan bahwa proses seleksi telah berjalan dengan baik, transparan, dan sesuai regulasi yang berlaku. Sekolah juga memastikan bahwa seluruh proses seleksi dilakukan secara objektif dan akuntabel.\r\n\r\n    Untuk calon siswa yang belum berkesempatan diterima, Ibu Kepala SMK Negeri Tembarak, Ibu Aster Aswiny, S.Pd., M.Pd, melalui arahannya menyampaikan pesan agar tidak berkecil hati dan tetap semangat mengejar cita-cita meskipun tidak di SMK Negeri Tembarak. Beliau memberikan arahan utamanya bagi calon murid jalur afirmasi untuk dapat masuk ke sekolah mitra (sekolah swasta dengan prosedur sama dengan sekolah negeri). Di Kabupaten Temanggung, sebagai sekolah mitra adalah SMK Swadaya dan SMK Jenderal Bambang Soegeng.\r\n\r\n    Pengumuman hasil seleksi dapat diakses oleh calon peserta didik secara daring melalui laman resmi SPMB Jateng, pada link https://spmb.jatengprov.go.id/pengumuman. Selain itu, panitia SPMB di SMK Negeri Tembarak juga membuka layanan bantuan informasi bagi orang tua dan siswa yang mengalami kendala dalam mengakses hasil seleksi melalui nomor hotline khusus SPMB pada nomor 085727196006.\r\n\r\n    Bagi peserta yang dinyatakan lulus seleksi, pihak sekolah telah menyiapkan jadwal daftar ulang mulai tanggal 23, 24, 25, 26 dan 30 Juni 2025. Peserta diminta untuk hadir ke sekolah sesuai jadwal dengan membawa berkas-berkas yang telah ditentukan seperti tanda bukti pendaftaran, semua berkas pendaftaran asli yang telah di gandakan rangkap 2 dan dokumen lain sesuai ketentuan.\r\n\r\n    Berikut jadwal pelaksanaan daftar ulang di SMK Negeri Tembarak :\r\n\r\nHari Senin Tanggal 23 Juni 2025 untuk Program Keahlian PPLG ( RPL ) Semua Jalur dan ditambah Teknik Elektronika ( Elind ) Jalur Afirmasi dan Jalur Domisili Terdekat.\r\nHari Selasa Tanggal 24 Juni 2025 Program Keahlian Teknik Elektronika ( Elind ) Jalur Prestasi\r\nHari Rabu Tanggal 25 Juni 2025 Semua Program Keahlian dan Semua Jalur.\r\n     Layanan di buka pada pukul 08.00 WIB.\r\n\r\n    Selain menyampaikan hasil seleksi, SMK Negeri Tembarak juga mulai mempersiapkan pelaksanaan Masa Pengenalan Lingkungan Sekolah (MPLS) yang akan dilaksanakan pada awal tahun pelajaran baru. MPLS bertujuan untuk membantu calon murid baru dalam mengenal dan beradaptasi dengan lingkungan sekolah serta mengenali nilai-nilai budaya positif di SMK Negeri Tembarak.\r\n\r\n    Melalui pelaksanaan SPMB ini, diharapkan SMK Negeri Tembarak terus berkomitmen memberikan layanan pendidikan yang bermutu dan inklusif. Sekolah juga mengajak seluruh murid baru untuk siap menempuh perjalanan pendidikan yang menyenangkan, bermakna, dan penuh prestasi selama tiga tahun ke depan.'),
(7, '1759153458.png', 'SMK Negeri Tembarak Gelar Purnawiyata Siswa Kelas XII', '2025-05-23', 'Admin Smk', '2025-09-29 13:44:18', 'Purnawiyata siswa kelas XII merupakan salah satu momen istimewa bagi siswa yang telah berhasil menyelesaikan proses pendidikan selama tiga tahun. Kegiatan ini adalah salah satu yang dinantikan oleh lulusan kelas XII setelah selama tiga tahun berjuang dan bekerja keras menuntut ilmu di SMK Negeri Tembarak. Apalagi, setelah lulus sebagian besar diantara mereka akan bekerja atau berwirausaha. Maka moment purnawiyata dijadikan moment untuk mengukir kenangan bersama sekolah, teman seangkatan, dan juga orang tua masing-masing.\r\n\r\n    Purnawiyata siswa kelas XII di SMK Negeri Tembarak dilaksanakan pada hari Rabu, 21 Mei 2025 bertempat di lapangan upacara sekolah. Meskipun kegiatan diselenggarakan dengan sederhana, tetapi dapat terlaksana dengan khidmat, hangat, dan memberikan kesan yang tidak dapat dilupakan, baik oleh siswa maupun orang tua siswa.\r\n\r\n\r\n\r\n\r\n    Kegiatan ini dihadiri oleh berbagai unsur, diantaranya : Pengurus komite sekolah, seluruh guru dan tenaga kependidikan, seluruh siswa kelas XII, dan orang tua siswa. Kegiatan yang diikuti oleh lebih dari 600 orang ini berlangsung dengan meriah dan sukses sesuai dengan yang diharapkan. Purnawiyata siswa tahun ini diselenggarakan langsung oleh sejumlah perwakilan orang tua siswa yang tergabung dalam kepanitiaan, dibantu oleh komite sekolah, beberapa orang dari guru dan tenaga kependidikan SMK Negeri Tembarak, serta siswa.\r\n\r\n    Rangkaian acara dimulai dengan iring iringan para wisudawan memasuki tempat kegiatan yang di awali oleh barisan Kepala Sekolah, staf sekolah, dan seluruh guru tenaga kependidikan SMK Negeri Tembarak. Para wisudawan wisudawati berjalan memasuki tempat acara dengan penuh semangat dan percaya diri, berbalut busana adat daerah bagi perempuan dan kemeja lengkap dengan jas bagi siswa laki-laki. Selanjutnya seluruh peserta kegiatan mengikuti rangkaian kegiatan sebagai berikut :\r\n\r\nPembukaan\r\nMenyanyikan lagu Indonesia Raya dan Mars SMK N Tembarak\r\nSambutan – sambutan\r\nPenyerahan penghargaan kepada lulusan terbaik\r\nProsesi wisuda\r\nPenyampaian pesan kesan perwakilan siswa kelas XII\r\nIkrar / Janji Alumni\r\nPengambilan dokumentasi\r\nPenutup\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n    Dalam sambutan yang disampaikan baik oleh Kepala SMK N Tembarak, Ibu Aster Aswiny, S.Pd.,M.Pd dan juga ketua komite sekolah Bapak Sugiyanto, disampaikan bahwa kegiatan purnawiyata siswa kelas XII tahun ini terselenggara atas kerjasama orang tua siswa dan pihak sekolah. Ucapan selamat beliau sampaikan kepada seluruh siswa kelas XII yang tahun ini lulus 100%. Dari 288 siswa, terdapat 5 siswa tidak hadir mengikuti kegiatan karena sudah diterima kerja di perusahaan terbaik di bidang elektronika. Lebih dari 80% siswa juga dalam proses rekruitmen tenaga kerja di perusahaan nasional. Atas pencapaian ini, beliau menyampaikan apresiasi yang tinggi, dan berharap seluruh siswa mendapatkan kesuksesan sesuai dengan jalan hidupnya masing-masing.\r\n\r\n    Dalam kesempatan ini pula, diberikan penghargaan kepada siswa berprestasi. Berikut adalah data perolehan nilai terbaik peringkat 1, 2, dan 3 dari masing-masing kompetensi keahlian di SMK Negeri Tembarak.\r\n\r\n'),
(8, '1759153560.png', 'Gelar Karya Projek Penguatan Profil Pelajar Pancasila', '2025-06-20', 'Admin Smk', '2025-09-29 13:46:00', 'Gelar Karya P5 merupakan salah satu komponen dalam kurikulum merdeka yang dilakukan oleh satuan pendidikan yang telah menerapkan kurikulum tersebut. Di dalam Kurikulum Merdeka, dicantumkan aspek P5 yang memberikan wadah bagi peserta didik untuk membuat suatu proyek yang berkaitan dengan Profil Pelajar Pancasila. Maka dari itu gelar karya P5 perlu dilakukan untuk memperkuat karakter dan pencapaian kompetensi siswa yang sesuai dengan profil pelajar Pancasila.\r\n\r\n    Gelar Karya P5 di SMK Negeri Tembarak sebagai penutup kegiatan pembelajaran berbasis projek selama satu tahun pelajaran, diselenggarakan selama dua hari pada tanggal 16 – 17 Juni 2026. Mengusung Tema “Satu Indonesia, Menari untuk Negeri”, gelar karya P5 berlangsung dengan meriah dan sukses. Kegiatan diisi dengan penampilan tari nusantara oleh siswa kelas X sebanyak 8 tampilan, dan dimeriahkan dengan bazar “Gelar Karya Gelar Rasa” oleh siswa kelas XI sebanyak 8 stand. Melalui kegiatan ini diharapkan seluruh siswa SMK Negeri Tembarak dapat mengenali sekaligus memperkaya khasanah budaya nasional, serta turut berperan dalam menjaga kelestarian budaya nasional yang semakin luntur karena perkembangan jaman, ilmu pengetahuan dan teknologi.\r\n\r\n    Berikut adalah tarian yang dipertunjukkan dalam gelar karya : tari kipas, tari lilin, tari Dayak, tari andhira, tari saman, tari kecak, tari sajojo, dan tari tor tor. Pertunjukan tari semakin meriah dengan penampilan dari OSIS SMK N Tembarak, yang menyumbangkan tari warok di akhir pelaksanaan Gelar Karya P5 tahun ini.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n    Salah satu warga sekitar yang turut menyaksikan berbagai penampilan siswa dan menikmati aneka jajanan di Bazar siswa, Ibu Devi, mengaku terhibur dan sangat menikmati kegiatan ini. Beliau menyampaikan bahwa kegiatan di SMK Negeri Tembarak berlangsung meriah dan memberikan hiburan tersendiri bagi warga sekitar sekolah. Hal ini menarik perhatian warga dan berharap ke depan sekolah dapat menyelenggarakan kegiatan serupa.');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint NOT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `contact` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `link_url` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `icon`, `contact`, `email`, `link_url`) VALUES
(1, '', '(0293) 4903350', 'info@smkntembarak.sch.id', 'https://chatgpt.com/c/68c8c507-f69c-8322-8bc9-c9b161edaf8d');

-- --------------------------------------------------------

--
-- Table structure for table `delete_requests`
--

CREATE TABLE `delete_requests` (
  `id` int NOT NULL,
  `table_name` varchar(100) NOT NULL,
  `record_id` int NOT NULL,
  `requested_by` varchar(100) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `delete_requests`
--

INSERT INTO `delete_requests` (`id`, `table_name`, `record_id`, `requested_by`, `status`, `created_at`) VALUES
(1, 'prestasi', 2, '', 'pending', '2025-10-23 14:22:08'),
(2, 'prestasi', 2, '', 'pending', '2025-10-23 14:22:58'),
(3, 'prestasi', 2, '', 'pending', '2025-10-23 14:24:27');

-- --------------------------------------------------------

--
-- Table structure for table `extracurriculars`
--

CREATE TABLE `extracurriculars` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `coach` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `extracurriculars`
--

INSERT INTO `extracurriculars` (`id`, `name`, `description`, `coach`, `image`, `created_at`, `updated_at`) VALUES
(1, 'UNIT SANGGHA BHUMI', 'Sispala / Siswa Pecinta Alam  ', 'EDRI PRATOMO ADHI S.E', '1758083431.png', '2025-09-17 04:30:31', '2025-09-17 04:40:53'),
(2, 'PMR', 'Palang Merah Remaja', 'Anik Puspitasari , S.P.D', '1758182591.png', '2025-09-18 08:03:11', '2025-09-18 08:03:11'),
(3, 'PKS', 'Polisi Keamanan Sekolah', 'Isnadi, S.S', '1758182686.png', '2025-09-18 08:04:46', '2025-09-18 08:04:46'),
(4, 'MT', 'Majelis Taklim', 'Suryanto, S.Pd.I', '1758182737.png', '2025-09-18 08:05:37', '2025-09-18 08:05:37'),
(5, 'ADIWIYATA', 'Adiwiyata', 'Sri Handayani, S.T., Gr', '1758182783.png', '2025-09-18 08:06:23', '2025-09-18 08:06:23'),
(6, 'OSIS', 'Babu Sekolah', ' Heri Setiyono, S.Pd', '1758182830.png', '2025-09-18 08:07:10', '2025-09-18 08:07:10');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint NOT NULL,
  `image` varchar(200) NOT NULL,
  `tittle` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `image`, `tittle`, `author`, `date`, `description`) VALUES
(1, '1758090617.png', 'Pembuatan Prakarya Pemanfaatan Barang Bekas', 'admin smk', '2024-04-12', 'Kegiatan Pembuatan Prakarya Pemanfaatan Barang Bekas Dari DPRKPLH Temanggung'),
(2, '1759587534.png', 'Kegiatan P5 Suara Demokrasi', 'admin', '2025-11-11', 'Kegiatan P5 Suara Demokrasi\r\nPemilihan Ketua & Wakil Ketua OSIS\r\nMasa Bakti 2024 / 2025'),
(3, '1759587598.png', 'Kegiatan P5 Bangunlah Jiwa Raganya', 'admin', '2025-02-22', 'Kegiatan P5 SMK Negeri Tembarak TA 2024/2025\r\nBangunlah Jiwa Raganya\r\nCharacter Building'),
(4, '1759587675.png', 'Purnawiyata Siswa SMK Negeri Tembarak', 'admin', '2024-03-12', 'Pada hari Senin, 27 Maret 2024, Alhamdulillah SMK Negeri Tembarak telah mewisuda Siswa Tahun Ajaran 2023/2024 dengan jumlah siswa sebanyak 269. Semoga siswa lulusan SMK Negeri Tembarak sukses dan bisa meraih cita-cita yang diinginkan.'),
(5, '1759587756.png', 'Kegiatan Parenting SMK Negeri Tembarak', 'admin', '2024-02-12', '\r\nPelibatan Orang Tua Dalam Pembelajaran\r\nMelalui Kegiatan Parenting');

-- --------------------------------------------------------

--
-- Table structure for table `headmasters`
--

CREATE TABLE `headmasters` (
  `id` int NOT NULL,
  `headmaster_name` varchar(255) NOT NULL,
  `headmaster_photo` text NOT NULL,
  `major` varchar(255) NOT NULL,
  `headmaster_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `headmasters`
--

INSERT INTO `headmasters` (`id`, `headmaster_name`, `headmaster_photo`, `major`, `headmaster_description`) VALUES
(1, 'Aster Aswini, S.PD, M.PD.', '1758093323.png', 'Kepala Sekolah', 'Assalamu’alaikum Warahmatullah Wabarakatuh\r\n\r\n\r\n\r\nPuji syukur kami panjatkan kehadirat Allah SWT, karena atas berkat dan rahmat-Nya kami dapat memperbarui website SMA Negeri 2 Temanggung.  Kehadiran website ini diharapkan dapat menjadi salah satu pintu yang memudahkan penyampaian informasi tentang profil sekolah, aktivitas-aktivitas warga sekolah, serta fasilitas sekolah kami secara terbuka kepada sesama warga sekolah, alumni, masyarakat, serta instansi lain\r\n\r\nWebsite ini diharapkan juga dapat menjadi wahana interaksi, baik antar warga sekolah, maupun warga sekolah dengan alumni, dengan masyarakat, serta komunikasi antar alumni sebagai salah satu upaya sekolah mendapatkan informasi untuk penelusuran tamatan/alumni dimana saja berada, sehingga dapat terjalin silaturahmi\r\n\r\nMari kita terus belajar, bekerja dan berkarya, serta berkolaborasi dengan penuh keikhlasan, dengan mengharap ridha dan keberkahan dari Allah SWT, demi meningkatkan kualitas generasi penerus bangsa, untuk kemajuan masyarakat dan bangsa Indonesia.\r\n\r\nTerima kasih atas kunjungannya, semoga membawa manfaat bagi kita semua.\r\n\r\n\r\n\r\nWassalamu’alaikum Warahmatullah Wabarakatuh');

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` bigint NOT NULL,
  `majors_name` varchar(255) NOT NULL,
  `majors_image` text NOT NULL,
  `major_description` text NOT NULL,
  `head` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `majors_name`, `majors_image`, `major_description`, `head`) VALUES
(1, 'Teknik Elektronika Industri', '1761723318.png', 'Perkembangan teknologi yang sangat cepat menuntut kita untuk menjadi tenaga-tenaga terampil supaya dapat menjawab tantangan perkembangan teknologi terutama tantangan revolusi industri 4.0. Program Jurusan Teknik Elektronika Industri didirikan dengan tujuan untuk melahirkan tenaga-tenaga lulusan SMK yang berakhlak mulia, berpikiran terbuka, dan terampil di bidang sistem kontrol dan maintenance peralatan industri di bidang elektronika yang siap bersaing untuk menjawab tantangan revolusi industri 4.0.\r\n\r\nKompetensi yang diajarkan untuk peserta didik di Jurusan Teknik Elektronika Industri meliputi Pengetahuan dan Ketrampilan Dasar Listrik dan Elektronika, Mikroprosesor dan Mikrokontroler, Pneumatic dan PLC, serta Pemrograman yang erat kaitannya dengan dunia industri.\r\n\r\nKompetensi Keahlian yang diajarkan:\r\n\r\n1. Kerja Bengkel dan Gambar Teknik\r\n2. Dasar Listrik Elektronika\r\n3. Teknik Pemrograman\r\n4. Mikroprosesor, dan Mikronontroler\r\n5. Penerapan Rangkaian Elektronika\r\n6. Sistem Pengendali Elektronik\r\n7. Pengendali Sistem Robotik\r\n8. Pembuatan, Perbaikan, dan Pemeliharaan Peralatan Elektronika\r\n9. Produk Kreatif dan Kewirausahaan\r\n\r\nIndustri yang membutuhkan tenaga terampil lulusan Teknik Elektronika Industri\r\n1. Perusahaan BUMN\r\n2. Perusahaan Software dan Hardware\r\n3. Perusahaan Manufaktur\r\n4. Perusahaan Elektronik\r\n5. Perusahaan Telekomunikasi\r\n6. Perusahaan Perminyakan dan Pertambangan\r\n7. Wirausaha\r\n8. Dan masih banyak lagi', 'HASTANTO YUWONO, S.Pd'),
(2, 'Rekayasa Perangkat Lunak', '1761723423.png', ' \r\n\r\nA. Visi\r\n\r\nDapat menghasilkan tenaga kerja tingkat menengah di bidang Teknologi Informatika untuk memenuhi kebutuhan Pembangunan Nasional dan daerah setempat, baik saat ini maupun dimasa yang akan dating sejalan dengan kecenderungan era globalisasi, kemajuan teknologi, dan wawasan lingkungan\r\n\r\nB. Misi\r\n\r\nMembentuk SDM teknologi informasi berwawasan global yang beriman dan bertaqwa kepada Tuhan YME.\r\nMenghasilkan lulusan yang bertaqwa, berakhlak mulia, produktif, adaptif, kreatif, inovatif, peduli dan berbudaya lingkungan dibidang Teknologi Informatika khususnya Rekayasa Perangkat Lunak (Software Engineering) serta mampu melaksanakan hak dan kewajibannya sebagai warga negara.\r\nMeningkatkan kecerdasan yang bermartabat didasari asas kecakapan hidup dibidang Teknologi Informatika khususnya Rekasaya Perangkat Lunak (Software Engineering).\r\nMenghasilkan lulusan yang berkualitas dan mampu bersaing di pasar tenaga kerja baik nasional, regional, maupun internasional di bidang Teknologi Informatika khususnya Rekayasa Perangkat Lunak (Software Engineering).\r\nMembekali peserta didik dengan kemampuan berbahasa asing untuk mampu mengisi lapangan kerja terdidik di luar negeri khususnya di bidang Teknologi Informatika.\r\nC. Tujuan\r\n\r\nMenginstalasi software aplikasi spesifik pemrograman\r\nMengoperasikan software aplikasi spesifik pemrograman\r\nMerawat software aplikasi spesifik pemrograman\r\nMembangun software aplikasi spesifik pemrograman\r\nMengelola usaha di bidang pembuatan software aplikasi yang ramah lingkungan', 'AMIN WAHYUDI, S.Kom'),
(3, 'Teknik Mekatronika', '1758183062.png', 'Mekatronika merupakan suatu gabungan dari kata Mekanik dan Elektronik. Mekatronik adalah suatu cabang ilmu yang mempelajari gabungan disiplin iptek teknik mesin, teknik elektro, teknik kendali, dan teknik informatika. Program Jurusan Teknik Mekatronika didirikan dengan tujuan untuk melahirkan tenaga-tenaga lulusan SMK yang berakhlak mulia, berpikiran terbuka, dan terampil di bidang robotika dan otomasi industri yang siap bersaing untuk menjawab  tantangan revolusi industri 4.0. Kompetensi yang diajarkan untuk peserta didik di Jurusan Teknik Elektronika Industri meliputi Pengetahuan dan Ketrampilan Dasar Listrik dan Elektronika, Mikroprosesor dan Mikrokontroler, Pneumatic dan PLC, Pemrograman, dan Sistem Robotika yang berperan penting dalam bidang industri.\r\n\r\nKompetensi Keahlian yang diajarkan:\r\n\r\n1. Kerja Bengkel dan Gambar Teknik\r\n2. Dasar Listrik Elektronika\r\n3. Teknik Pemrograman\r\n4. Mikroprosesor, dan Mikronontroler\r\n5. Sistem Kontrol Mekatonik\r\n6. Sistem Kontrol CAE\r\n7. Sistem Kontrol Robotik\r\n8. Perawatan dan Perbaikan Peralatan Mekatronik\r\n9. Produk Kreatif dan Kewirausahaan\r\n \r\nIndustri yang membutuhkan tenaga terampil lulusan Teknik Elektronika Industri antara lain:\r\n\r\n1. Perusahaan BUMN\r\n2. Perusahaan Pertambangan\r\n3. Perusahaan Mesin-mesin Industri\r\n4. Perusahaan Industri Otomotif\r\n5. Perusahaan Elektronik\r\n6. Perusahaan Manufaktur\r\n7. Perusahaan Perminyakan\r\n8. Perusahaan Maintenance\r\n9. Wirausaha\r\n\r\n', 'Budi Trenggono, S.Pd.T');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` bigint NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `telephone` varchar(25) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `name`, `email`, `telephone`, `subject`, `message`, `created_at`) VALUES
(1, 'anas', 'anas@gmail.com', '12', 'ss', 'sss', '2025-09-20 04:14:03'),
(2, 'rizky basudara', 'admin@gmail.com', '123456', 'Meh Tekok', 'ahh', '2025-09-20 05:15:07'),
(3, 'anas', 'admin@gmail.com', '124578963321', 'suka suka', 'nn', '2025-09-28 15:47:50'),
(4, 'rizky basudara', 'rizkybasudara@gmail.com', '147852669', 'pp', 'inpo', '2025-10-20 07:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` bigint NOT NULL,
  `icon` varchar(255) NOT NULL,
  `tittle` varchar(255) NOT NULL,
  `link_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `icon`, `tittle`, `link_url`) VALUES
(5, 'bi bi-instagram', 'Instagram', 'https://www.instagram.com/smkntembarak/'),
(6, 'bi bi-youtube', 'Youtube', 'https://www.youtube.com/@officialsmkntembarak9913'),
(7, 'bi bi-facebook', 'facebook', 'https://www.facebook.com/p/Smk-N-Tembarak-100063506993459/'),
(8, 'bi bi-globe', 'website resmi', 'https://smkntembarak.sch.id/');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint NOT NULL,
  `teachers_name` varchar(255) NOT NULL,
  `jk` varchar(255) NOT NULL,
  `teachers_photo` text NOT NULL,
  `teachers_major` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teachers_name`, `jk`, `teachers_photo`, `teachers_major`) VALUES
(1, 'Budi Trenggono, S.PD.T', 'Laki - Laki', '1758161308.png', 'Wakil Kepala Bidang Kurikulum'),
(2, 'Syaiful Anwar, S.Pd', 'Laki - Laki', '1758183441.png', 'Kepala Tata Usaha'),
(3, ' Lukman, S.Pd', 'Laki - Laki', '1758183486.png', 'Wakil Kepala Bidang Hubungan Industri'),
(4, 'Erma Nasriyati, S.Pd, M.Si', 'Perempuan', '1758183538.png', 'Wakil Kepala Bidang Manajemen Mutu'),
(5, 'KUSNUN, S.Pd', 'Laki - Laki', '1758183587.png', 'Wakil Kepala Bidang Sarpras'),
(6, 'IMAM ROSYIDI KURNIAWAN, S.Kom', 'Laki - Laki', '1758183639.png', 'Wakil Kepala Bidang Kesiswaan'),
(7, 'AMIN WAHYUDI, S.Kom', 'Laki - Laki', '1758183744.png', 'KAPROGLI TEKNIK KOMPUTER DAN INFORMATIKA'),
(8, ' HASTANTO YUWONO, S.Pd', 'Laki - Laki', '1758183781.png', ' KAPROGLI TEKNIK ELEKTRONIKA'),
(9, 'TRI WARDONO BAGUS P, S.T', 'Laki - Laki', '1758183818.png', ' BKK SMK Negeri Tembarak'),
(10, 'Nurhidayah, S.Pd ', 'Perempuan', '1758183859.png', 'Guru BP/BK'),
(11, ' Endang Palupi, S.Pd ', 'Perempuan', '1758183899.png', 'Guru Adaptif Normatif'),
(12, 'ARIN PRAWIYATI, S.Pd., M.Si. ', 'Perempuan', '1758183937.png', 'Guru Adaptif Normatif'),
(13, 'Sidik Waluyo, S.Kom, M.Si ', 'Laki - Laki', '1758183985.png', 'Guru Produktif RPL'),
(14, 'Fajar Indah Mulyani, ST, M.Si ', 'Perempuan', '1758184154.png', 'Guru Adaptif Normatif'),
(15, ' Tri Nugroho, S.Pd', 'Perempuan', '1758184196.png', ' Guru Produktif ELIND'),
(16, 'Isnadi, S.S ', 'Laki - Laki', '1758184237.png', 'Guru Adaptif Normatif'),
(17, 'UDI LUSIYATI, S.Pd.Si ', 'Perempuan', '1758184345.png', 'Guru Adaptif Normatif'),
(18, 'Timbul Darja\'I, S.Kom ', 'Laki - Laki', '1758184392.png', 'Guru Produktif RPL'),
(19, ' Sri Nurning Wijayanti, S.Pd ', 'Perempuan', '1758184435.png', 'Guru Adaptif Normatif'),
(20, 'Iswantiningsih, S.Pd ', 'Perempuan', '1758184463.png', 'Guru Adaptif Normatif'),
(21, 'Budi Subagyo, S.Pd ', 'Laki - Laki', '1758184492.png', 'Guru Produktif ELIND'),
(22, ' Muhamad Sulanjari, S.Pd', 'Laki - Laki', '1758184523.png', ' Guru Produktif Mekatronika'),
(23, 'Edri Pratomo Adhi, S.E ', 'Laki - Laki', '1758184577.png', 'Guru Produktif RPL'),
(24, 'Anik Puspitasari, S.Pd ', 'Perempuan', '1758184611.png', 'Guru Adaptif Normatif'),
(25, 'Hendi Agus Wijanarko, S.Pd.Kor ', 'Laki - Laki', '1758184643.png', 'Guru Adaptif Normatif'),
(26, ' Setia Dwi Utami, S.Si ', 'Perempuan', '1758184678.png', 'Guru Adaptif Normatif'),
(27, 'Sri Handayani, S.T., Gr ', 'Perempuan', '1758184718.png', 'Guru Produktif ELIND'),
(28, 'Asih Rokhaeni, S.Pd.I ', 'Perempuan', '1758184802.png', 'Guru Adaptif Normatif'),
(29, 'Budi Wahyu Ratnasari, S.Pd ', 'Perempuan', '1758184834.png', 'Guru Adaptif Normatif'),
(30, 'Akhmad Syaiful Lubis, S.Kom ', 'Laki - Laki', '1758184871.png', 'Guru Produktif RPL'),
(31, 'Heri Setiyono, S.Pd ', 'Laki - Laki', '1758184919.png', 'Guru Adaptif Normatif'),
(32, 'Bayu Setiyawan, S.Pd ', 'Laki - Laki', '1758184950.png', 'Guru Produktif Mekatronika'),
(33, 'Muhammad Taufiqurrohman, S.Pd', 'Laki - Laki', '1758184982.png', ' Guru Produktif Mekatronika'),
(34, 'Sinung Rahayu, S.Pd ', 'Perempuan', '1758185081.png', 'Guru Adaptif Normatif'),
(35, 'Ahmad Fajar Nugroho, S.Pd ', 'Laki - Laki', '1758185111.png', 'Guru Produktif Mekatronika'),
(36, 'Suryanto, S.Pd.I', 'Laki - Laki', '1758185215.png', ' Guru Adaptif Normatif'),
(37, 'Vivin Vitri Isnaini, S.Kom ', 'Perempuan', '1758185249.png', 'Bendahara'),
(38, 'Wiwik Adibah, SE ', 'Perempuan', '1758185281.png', 'Bendahara'),
(39, 'Yuli Rahmawati, SE ', 'Perempuan', '1758185327.png', 'Kesekretariatan'),
(40, 'Didik Risdiyantoro, ST ', 'Laki - Laki', '1758185365.png', 'Teknisi'),
(41, 'Muhammad Khotibul Iman ', 'Laki - Laki', '1758185398.png', 'Teknisi'),
(42, 'Saeful Rokhman, SE ', 'Laki - Laki', '1758185563.png', 'Bendahara Barang'),
(43, 'Siska Sulistyaningsih, S.E', 'Perempuan', '1758185639.png', ' Staff Administrasi'),
(44, 'Maya Krismasari, S.I.Pust ', 'Perempuan', '1758185676.png', 'Pustakawan'),
(45, 'Siti Fatimatul Zahro', 'Perempuan', '1758185866.png', ' Staff Administrasi'),
(46, 'Akhmad Nur Wachid ', 'Laki - Laki', '1758186039.png', 'Staff Kebersihan'),
(47, 'Agus Setiawan ', 'Laki - Laki', '1758186070.png', 'Security'),
(48, 'Kusman ', 'Laki - Laki', '1758186098.png', 'Penjaga Sekolah'),
(49, 'Adi Nugroho ', 'Laki - Laki', '1758186134.png', 'Penjaga Sekolah'),
(50, 'Wahyudi ', 'Laki - Laki', '1758186169.png', 'Penjaga Sekolah'),
(51, 'Nur Chamid ', 'Laki - Laki', '1758186201.png', 'Staff Kebersihan');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint NOT NULL,
  `image` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `status` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `image`, `name`, `rating`, `status`, `message`) VALUES
(4, '1760945678.png', 'Rahadian nuzulul', 5, 'ALUMNI', '“Belajar di SMKN 1 Tembarak membuat saya percaya diri bekerja di dunia industri. Keterampilan elektronika dan pemrograman yang saya pelajari di sini sangat berguna di pekerjaan saya sekarang.”'),
(5, '1760945709.png', 'sholahhudin', 4, 'ORANG TUA SISWA', '“Saya melihat sendiri bagaimana anak saya tumbuh menjadi pribadi yang mandiri dan bertanggung jawab. Program kejuruan yang ada di SMKN 1 Tembarak sangat relevan dengan kebutuhan dunia kerja.”'),
(6, '1761721652.png', 'Edri Pratomo Adhi S.E', 5, 'GURU', '“Sebagai guru di SMK Negeri 1 Tembarak, saya bangga menjadi bagian dari sekolah yang terus berinovasi. Lingkungan kerja yang nyaman, dukungan rekan sejawat, dan semangat siswa yang tinggi membuat proses belajar mengajar terasa menyenangkan setiap hari.”'),
(7, '1761721848.png', 'Rizky', 4, 'ORANG TUA SISWA', '“Anak saya banyak berubah sejak bersekolah di SMK Negeri 1 Tembarak. Lebih disiplin, percaya diri, dan punya semangat belajar tinggi. Saya sangat bersyukur dengan bimbingan guru-guru yang luar biasa.”');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `role` enum('staff','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `image`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(3, 'anas', '1761202548_68f9d17471eb1.jpg', 'admin@gmail.com', NULL, '$2y$10$N6tJzO76QmOhz9FOtH0DDuB6GqniykFRok7AwNd0a9Im09MvzjaZ2', NULL, '2025-10-06 02:44:53', '2025-10-23 06:55:48', 'admin'),
(4, 'rizky basudara', '1761202018_68f9cf6243e79.jpg', 'rizkybasudara@gmail.com', NULL, '$2y$10$NPkc/iLQTMAoZT.osF7z5OQ1hcUuuFuPnHb6mPhW9db.zRz4xpwDa', NULL, '2025-10-06 02:48:36', '2025-10-23 06:46:58', 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `user_activities`
--

CREATE TABLE `user_activities` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `activity` varchar(50) NOT NULL,
  `login_at` timestamp NULL DEFAULT NULL,
  `logout_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `table_name` varchar(100) DEFAULT NULL,
  `record_id` int DEFAULT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_activities`
--

INSERT INTO `user_activities` (`id`, `user_id`, `activity`, `login_at`, `logout_at`, `ip_address`, `user_agent`, `created_at`, `table_name`, `record_id`, `description`) VALUES
(7, 3, 'login', '2025-10-23 06:24:06', '2025-10-22 23:25:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-23 06:24:06', '', 0, 'User berhasil login'),
(8, 3, 'Logout', NULL, '2025-10-22 23:25:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-22 23:25:57', NULL, NULL, 'User telah keluar dari sistem'),
(9, 4, 'login', '2025-10-23 06:26:33', '2025-10-23 00:24:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-23 06:26:33', '', 0, 'User berhasil login'),
(10, 4, 'Logout', NULL, '2025-10-23 00:24:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-23 00:24:44', NULL, NULL, 'User telah keluar dari sistem'),
(11, 3, 'Logout', NULL, '2025-10-23 01:01:16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-23 01:01:16', NULL, NULL, 'User telah keluar dari sistem');

-- --------------------------------------------------------

--
-- Table structure for table `vimi`
--

CREATE TABLE `vimi` (
  `id` bigint NOT NULL,
  `visi` varchar(350) NOT NULL,
  `misi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vimi`
--

INSERT INTO `vimi` (`id`, `visi`, `misi`) VALUES
(2, '“ Menjadi pusat pelayanan masyarakat untuk menyiapkan tenaga kerja tingkat menengah yang profesional, berjiwa wirausaha, berwawasan lingkungan, dan berdaya saing di era global.”', 'Menyiapkan lulusan yang kompeten di kompetensi keahliannya.\r\nMenjadi Sekolah Menengah Kejuruan Unggulan yang bisa diakses masyarakat luas.\r\nMeningkatkan daya serap lulusan di Dunia Kerja, menjadi Wirausaha, dan dapat melanjutkan ke pendidikan tinggi.\r\nMeningkatkan peran SMK Negeri Tembarak sebagai Pusat Pengembangan Teknologi dan Rekayasa, Teknologi Informasi dan Komunikasi bagi sekolah, industri, dan masyarakat.\r\nMemberdayakan warga sekolah dalam mewujudkan sekolah yang bersih, dan berwawasan lingkungan.\r\nMengembangkan potensi peserta didik melalui kegiatan ekstrakurikuler yang terintegrasi pendidikan karakter dan lingkungan hidup.\r\nMeningkatkan mutu sumberdaya manusia pendidik dan tenaga kependidikan, sertifikasi kompetensi, sertifikasi asesor kompetensi profesi, pendidikan dan pelatihan (diklat) serta magang industri.\r\nMengembangkan unit produksi sebagai wahana pelatihan berbasis produksi dan kewirausahaan.\r\n');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delete_requests`
--
ALTER TABLE `delete_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `extracurriculars`
--
ALTER TABLE `extracurriculars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headmasters`
--
ALTER TABLE `headmasters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_activities`
--
ALTER TABLE `user_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_activities_user` (`user_id`);

--
-- Indexes for table `vimi`
--
ALTER TABLE `vimi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `delete_requests`
--
ALTER TABLE `delete_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `extracurriculars`
--
ALTER TABLE `extracurriculars`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `headmasters`
--
ALTER TABLE `headmasters`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_activities`
--
ALTER TABLE `user_activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vimi`
--
ALTER TABLE `vimi`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_activities`
--
ALTER TABLE `user_activities`
  ADD CONSTRAINT `fk_user_activities_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
