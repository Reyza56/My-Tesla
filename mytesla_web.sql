-- Database: mytesla_web  (import lewat phpMyAdmin > tab Import)
-- Aman diimport berulang: tabel dibuat hanya jika belum ada, data awal dimasukkan hanya jika belum ada.
CREATE DATABASE IF NOT EXISTS `mytesla_web` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mytesla_web`;

-- Tabel user (dari tutorial Session)
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` TEXT NOT NULL,
  `foto` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- username: admin | password: 123456 (md5)
INSERT INTO `user` (`username`, `password`)
SELECT 'admin', 'e10adc3949ba59abbe56e057f20f883e' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `user` WHERE `username` = 'admin');

-- Tabel article (tutorial Read Data, langkah 2)
CREATE TABLE IF NOT EXISTS `article` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `judul` TEXT NULL,
  `isi` TEXT NULL,
  `gambar` TEXT NULL,
  `tanggal` DATETIME NULL,
  `username` VARCHAR(50) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal article (diambil dari 5 card di index Anda)
INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`)
SELECT 'Tesla Model S', 'Sedan flagship pilihan utama buat pecinta kecepatan dan kenyamanan kelas atas. Jarak tempuhnya sangat jauh, dan varian Plaid-nya punya akselerasi gila 0–100 km/jam dalam waktu kurang dari 2 detik!', '20261206084419.jpg', '2026-12-06 08:44:19', 'admin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `article` WHERE `judul` = 'Tesla Model S');

INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`)
SELECT 'Tesla Model Y', 'SUV compact terlaris yang super praktis dan serbaguna. Kabinnya luas buat bawa barang atau jalan-jalan bareng keluarga, tapi performa dan akselerasinya tetap siap bikin Anda ketagihan saat digas.', '20261206084418.jpg', '2026-12-06 08:44:18', 'admin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `article` WHERE `judul` = 'Tesla Model Y');

INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`)
SELECT 'Tesla Model X', 'SUV premium dengan pintu Falcon Wing unik ala sayap burung yang dijamin bikin semua orang melirik. Nggak cuma menang gaya, kabinnya super lapang dan akselerasinya siap menyejajarkan diri dengan supercar.', '20261206084417.jpg', '2026-12-06 08:44:17', 'admin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `article` WHERE `judul` = 'Tesla Model X');

INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`)
SELECT 'Tesla Model 3', 'Mobil listrik harian yang paling pas buat siapa saja. Desainnya sleek, serba digital, dan dibekali teknologi autopilot canggih yang bikin commute harian Anda jadi makin santai dan fun!', '20261206084416.jpg', '2026-12-06 08:44:16', 'admin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `article` WHERE `judul` = 'Tesla Model 3');

INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`)
SELECT 'Tesla Cybertruck', 'Truk pikap bertampang sci-fi yang kelihatan seperti datang langsung dari masa depan. Bodi bajanya tahan gores dan penyok, dipadu performa off-road ganas yang siap melibas medan apa saja dengan gaya eksentrik.', '20261206084415.jpg', '2026-12-06 08:44:15', 'admin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `article` WHERE `judul` = 'Tesla Cybertruck');

