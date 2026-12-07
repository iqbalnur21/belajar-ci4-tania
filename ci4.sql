-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Database: `ci4`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

DROP TABLE IF EXISTS `komik`;

CREATE TABLE `komik` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `sampul` varchar(255) NOT NULL,
  `sinopsis` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `komik` (`id`, `judul`, `slug`, `penulis`, `penerbit`, `sampul`, `sinopsis`, `created_at`, `updated_at`) VALUES
(1, 'Horimiya', 'horimiya', 'HERO & Daisuke Hagiwara', 'Square Enix', 'horimiya.jpg', 'Cerita romantis tentang dua siswa yang menyembunyikan kepribadian asli mereka di sekolah.', '2026-10-27 12:01:12', '2026-10-27 12:01:12'),
(2, 'Kimi ni Todoke', 'kimi-ni-todoke', 'Karuho Shiina', 'Shueisha', 'kiminitodoke.jpg', 'Kisah menyentuh tentang Sawako, gadis pemalu yang sering disalahpahami, saat ia belajar berteman dan jatuh cinta.', '2026-10-27 12:01:12', '2026-10-27 12:01:12'),
(3, 'Doraemon', 'doraemon', 'Fujiko F. Fujio', 'Shogakukan / Elex Media', 'doraemon.jpg', 'Kisah robot kucing dari abad ke-22 bernama Doraemon yang membantu Nobita Nobi dengan berbagai alat ajaib dari kantong ajaibnya.', '2026-10-27 12:01:12', '2026-10-27 12:01:12'),
(4, 'Attack on Titan', 'attack-on-titan', 'Hajime Isayama', 'Kodansha', 'Attack on Titan.webp', 'Eren Yeager dan teman-temannya berjuang melawan raksasa pemakan manusia bernama Titan demi kebebasan umat manusia.', '2026-11-17 07:39:56', '2026-11-17 07:39:56'),
(5, 'Ao Haru Ride', 'ao-haru-ride', 'Io Sakisaka', 'Shueisha', 'Ao Haru Ride.jpg', 'Kisah cinta masa muda yang rumit namun manis antara Futaba Yoshioka dan cinta pertamanya saat SMP, Kou Mabuchi.', '2026-11-19 06:57:39', '2026-11-19 06:57:39'),
(6, 'Naruto', 'naruto', 'Masashi Kishimoto', 'Shonen Jump', 'naruto.jpg', 'Petualangan Naruto Uzumaki, seorang ninja muda dari Desa Konoha yang bercita-cita menjadi Hokage dan diakui oleh seluruh desa.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(7, 'One Piece', 'one-piece', 'Eiichiro Oda', 'Shueisha', 'onepiece.jpg', 'Monkey D. Luffy bersama kru Bajak Laut Topi Jerami mengarungi lautan Grand Line demi menemukan harta karun legendaris One Piece.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(8, 'Dragon Ball', 'dragon-ball', 'Akira Toriyama', 'Shueisha', 'dragonball.jpg', 'Perjalanan Son Goku sejak kecil berlatih bela diri dan mengumpulkan tujuh bola naga bersama teman-temannya.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(9, 'Demon Slayer: Kimetsu no Yaiba', 'demon-slayer-kimetsu-no-yaiba', 'Koyoharu Gotouge', 'Shueisha', 'kimetsunoyaiba.jpg', 'Tanjiro Kamado bergabung dengan Korps Pembasmi Iblis demi membalas keluarganya dan mengembalikan adiknya, Nezuko, menjadi manusia.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(10, 'Jujutsu Kaisen', 'jujutsu-kaisen', 'Gege Akutami', 'Shueisha', 'jujutsukaisen.jpg', 'Yuji Itadori menelan jari terkutuk milik Ryomen Sukuna dan memasuki dunia penyihir jujutsu untuk melawan roh kutukan.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(11, 'Spy x Family', 'spy-x-family', 'Tatsuya Endo', 'Shueisha', 'spyxfamily.jpg', 'Seorang mata-mata, pembunuh bayaran, dan anak telepati membentuk keluarga palsu demi misi perdamaian tanpa mengetahui rahasia satu sama lain.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(12, 'Chainsaw Man', 'chainsaw-man', 'Tatsuki Fujimoto', 'Shueisha', 'chainsawman.jpg', 'Denji bergabung dengan iblis gergaji Pochita dan bekerja sebagai pemburu iblis demi meraih kehidupan yang lebih layak.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(13, 'Blue Lock', 'blue-lock', 'Muneyuki Kaneshiro & Yusuke Nomura', 'Kodansha', 'bluelock.jpg', 'Tiga ratus penyerang SMA Jepang bersaing dalam fasilitas pelatihan ketat Blue Lock untuk melahirkan striker terbaik dunia.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(14, 'Detective Conan', 'detective-conan', 'Gosho Aoyama', 'Shogakukan', 'detectiveconan.jpg', 'Detektif SMA Shinichi Kudo menyusut menjadi anak kecil akibat racun misterius dan memecahkan berbagai kasus sebagai Conan Edogawa.', '2026-12-07 20:55:00', '2026-12-07 20:55:00'),
(15, 'Haikyu!!', 'haikyuu', 'Haruichi Furudate', 'Shueisha', 'haikyuu.jpg', 'Shoyo Hinata dan Tobio Kageyama bekerja sama membawa tim voli SMA Karasuno kembali menuju panggung nasional.', '2026-12-07 20:55:00', '2026-12-07 20:55:00');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
