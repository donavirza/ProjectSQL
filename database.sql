-- Database: `photography_booking`

-- CREATE DATABASE IF NOT EXISTS `photography_booking`;
-- USE `photography_booking`;

-- Table structure for table `admin`
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `admin`
INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin123', 'Administrator');

-- Table structure for table `paket_foto`
CREATE TABLE IF NOT EXISTS `paket_foto` (
  `id_paket` int(11) NOT NULL AUTO_INCREMENT,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_paket`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `paket_foto`
INSERT INTO `paket_foto` (`id_paket`, `nama_paket`, `deskripsi`, `harga`) VALUES
(1, 'Prewedding Gold', 'Paket foto prewedding seharian penuh. Termasuk 2 fotografer, makeup artist, dan album eksklusif.', '5000000.00'),
(2, 'Wedding Platinum', 'Dokumentasi pernikahan lengkap. Mulai dari siraman, akad, hingga resepsi. Termasuk video cinematic.', '12000000.00'),
(3, 'Graduation Silver', 'Foto wisuda studio atau outdoor durasi 2 jam. Termasuk cetak foto dan file digital.', '1500000.00'),
(4, 'Family Portrait', 'Foto keluarga di studio. Maksimal 5 orang. Termasuk cetak kanvas besar.', '2000000.00'),
(5, 'Maternity Package', 'Sesi foto kehamilan yang intim dan artistik. Termasuk gaun maternity dan pengarahan pose.', '1800000.00'),
(6, 'Product Photography', 'Foto produk komersial untuk katalog atau sosial media. Termasuk editing profesional (per 20 produk).', '2500000.00'),
(7, 'Event Coverage', 'Dokumentasi event perusahaan atau ulang tahun durasi 6 jam. Termasuk 1 fotografer dan 1 videografer.', '4500000.00');

-- Table structure for table `booking`
CREATE TABLE IF NOT EXISTS `booking` (
  `id_booking` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `id_paket` int(11) NOT NULL,
  `tanggal_booking` date NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Menunggu Konfirmasi',
  PRIMARY KEY (`id_booking`),
  KEY `id_paket` (`id_paket`),
  CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_paket`) REFERENCES `paket_foto` (`id_paket`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `booking`
INSERT INTO `booking` (`id_booking`, `nama_pelanggan`, `no_hp`, `id_paket`, `tanggal_booking`, `lokasi`, `status`) VALUES
(1, 'Budi Santoso', '081234567890', 1, '2026-07-20', 'Kebun Raya Bogor', 'Dikonfirmasi'),
(2, 'Siti Aminah', '089876543210', 3, '2026-08-15', 'Studio Golden Hour', 'Menunggu Konfirmasi'),
(3, 'Andi Wijaya', '085612345678', 2, '2026-09-10', 'Hotel Mulia Senayan', 'Menunggu Konfirmasi'),
(4, 'Rina Marlina', '081198765432', 4, '2026-07-05', 'Studio Golden Hour', 'Dikonfirmasi'),
(5, 'Deni Kurniawan', '087855554444', 7, '2026-08-22', 'Gedung Serbaguna ABC', 'Dibatalkan'),
(6, 'Siska Ananda', '082233334444', 5, '2026-07-12', 'Taman Bunga Nusantara', 'Dikonfirmasi');

-- --------------------------------------------------------
-- CONTOH QUERY CRUD (Create, Read, Update, Delete)
-- --------------------------------------------------------

-- === CRUD untuk tabel admin ===
-- CREATE (Insert)
-- INSERT INTO `admin` (`username`, `password`, `nama_lengkap`) VALUES ('admin2', 'passwordbaru', 'Admin Dua');

-- READ (Select)
-- SELECT * FROM `admin`;
-- SELECT * FROM `admin` WHERE `username` = 'admin';

-- UPDATE
-- UPDATE `admin` SET `nama_lengkap` = 'Administrator Utama' WHERE `username` = 'admin';

-- DELETE
-- DELETE FROM `admin` WHERE `username` = 'admin2';


-- === CRUD untuk tabel paket_foto ===
-- CREATE (Insert)
-- INSERT INTO `paket_foto` (`nama_paket`, `deskripsi`, `harga`) VALUES ('Mini Studio', 'Sesi foto singkat di studio kecil.', 500000.00);

-- READ (Select)
-- SELECT * FROM `paket_foto`;
-- SELECT * FROM `paket_foto` WHERE `harga` < 2000000;

-- UPDATE
-- UPDATE `paket_foto` SET `harga` = 550000.00 WHERE `nama_paket` = 'Mini Studio';

-- DELETE
-- DELETE FROM `paket_foto` WHERE `id_paket` = 8;


-- === CRUD untuk tabel booking ===
-- CREATE (Insert)
-- INSERT INTO `booking` (`nama_pelanggan`, `no_hp`, `id_paket`, `tanggal_booking`, `lokasi`, `status`) 
-- VALUES ('Joko Anwar', '089912341234', 1, '2026-10-10', 'Studio Golden Hour', 'Menunggu Konfirmasi');

-- READ (Select)
-- SELECT * FROM `booking`;
-- SELECT `booking`.*, `paket_foto`.`nama_paket` FROM `booking` JOIN `paket_foto` ON `booking`.`id_paket` = `paket_foto`.`id_paket`;
-- SELECT * FROM `booking` WHERE `status` = 'Menunggu Konfirmasi';

-- UPDATE
-- UPDATE `booking` SET `status` = 'Dikonfirmasi' WHERE `id_booking` = 2;

-- DELETE
-- DELETE FROM `booking` WHERE `id_booking` = 7;
