-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 31 Des 2026 pada 11.10
-- Versi server: 8.4.3
-- Versi PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `amba_cafe`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `status` varchar(20) NOT NULL DEFAULT 'Tersedia',
  `gambar` varchar(500) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `stok`, `status`, `gambar`, `tagline`, `deskripsi`) VALUES
(1, 'latte', 'Minuman', 25000, 8, 'Tersedia', 'https://www.brighteyedbaker.com/wp-content/uploads/2024/07/Dulce-de-Leche-Latte-Recipe.jpg', 'Smooth, Creamy & Comforting. Nikmati perpaduan espresso yang kaya rasa dengan susu lembut dan creamy dalam setiap tegukan...', 'Latte dibuat dari 30 ml espresso dan 150 ml susu full cream, menghasilkan perpaduan rasa kopi yang lembut, creamy, dan sedikit pahit. Tersedia dalam sajian panas maupun dingin. Sebaiknya segera dikonsumsi setelah disajikan. Jika belum dikonsumsi, simpan dalam lemari pendingin pada suhu maksimal 4°C.'),
(2, 'Americano', 'Minuman', 17000, 10, 'Tersedia', 'https://images.alodokter.com/dk0z4ums3/image/upload/v1727686091/attached_image/americano-kenali-manfaat-dan-efek-sampingnya.jpg', 'Bold, Clean & Refreshing. Untuk pencinta kopi dengan karakter autentik...', 'Americano merupakan perpaduan 30 ml espresso dengan sekitar 120 ml air, menghasilkan rasa kopi hitam yang ringan, bersih, dan memiliki aroma khas. Dapat disajikan panas maupun dingin. Untuk menjaga kesegaran dan aroma kopi, minuman sebaiknya dikonsumsi segera setelah dibuat.'),
(3, 'Luwak Coffee', 'Minuman', 23000, 0, 'Habis', 'https://5.imimg.com/data5/SELLER/Default/2023/10/355648432/ZS/LP/XZ/26832777/luwak-coffee.jpg', 'Distinctive, Aromatic & Special. Rasakan pengalaman menikmati kopi luwak dengan aroma khas...', 'Kopi Luwak disajikan menggunakan sekitar 10 gram bubuk kopi dengan 150 ml air panas. Memiliki aroma kopi yang khas, cita rasa kompleks, dan karakter rasa yang kuat. Disajikan hangat agar aroma kopi lebih terasa. Sebaiknya dikonsumsi segera setelah diseduh dan bubuk kopi disimpan dalam wadah tertutup di tempat sejuk dan kering.'),
(4, 'Espresso', 'Minuman', 17000, 6, 'Tersedia', 'https://villacafe.com.br/blog/wp-content/uploads/2016/03/villa-cafe-gourmet-para-site.jpg', 'Intense, Rich & Authentic. Kecil dalam ukuran, kuat dalam karakter...', 'Espresso merupakan ekstraksi sekitar 18 gram bubuk kopi yang menghasilkan 30 ml minuman kopi pekat. Memiliki aroma kuat, tekstur khas, dan rasa pahit dengan karakter kopi yang intens. Disajikan panas dalam cangkir espresso. Dianjurkan untuk langsung dikonsumsi setelah dibuat agar kualitas crema dan aromanya tetap terjaga.'),
(5, 'Arabica Coffee', 'Minuman', 15000, 12, 'Tersedia', 'https://i.pinimg.com/736x/79/4f/6c/794f6c3e6491ab9ed80cb95104386587.jpg', 'Aromatic, Delicate & Flavorful. Jelajahi karakter kopi Arabika dengan aroma memikat...', 'Kopi Arabica dibuat dari sekitar 10 gram bubuk kopi Arabica dan 150 ml air panas. Menawarkan aroma harum dengan cita rasa yang cenderung ringan, sedikit asam, dan memiliki sentuhan rasa alami. Disajikan hangat untuk mempertahankan karakter aromanya. Sebaiknya segera dikonsumsi setelah diseduh, sementara bubuk kopi disimpan dalam wadah kedap udara.'),
(6, 'Beef Yoshinoya Rice', 'Makanan', 32000, 5, 'Tersedia', 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgkbBfGxv5oKb3z4kKoMQrbVluHcBoAy873UPg3tx_rtr1jtrnGgTIgBmCoj_7CblTyKtHg683JDVN4ZgsWj4PNoVOf0f2rbDpeRHYfQswPJ3e0jATBS7dji_0OCyrX5wPJIqTIKEN6NYJz/s1600/Yoshinoya-Japanese-beef-rice-bowl-with-onsen-egg_2657.jpg', 'Savory, Tender & Satisfying. Nikmati irisan daging sapi di atas nasi hangat...', 'Beef Yoshinoya merupakan hidangan nasi dengan sekitar 120 gram irisan daging sapi yang dimasak bersama bawang bombai dan saus khas bercita rasa gurih manis. Disajikan bersama nasi putih hangat dengan tekstur daging yang lembut. Sebaiknya dinikmati selagi hangat. Jika terdapat sisa makanan, simpan dalam wadah tertutup di lemari pendingin maksimal 4°C dan konsumsi dalam 1–2 hari.'),
(7, 'Chicken Katsu With Curry', 'Makanan', 25000, 9, 'Tersedia', 'https://tildaricelive.s3.eu-central-1.amazonaws.com/wp-content/uploads/2021/06/22092411/Chicken-Katsu-Curry.jpg', 'Crispy, Golden & Flavorful. Ayam berbalut tepung renyah bertemu saus kari...', 'Chicken Katsu Curry menyajikan sekitar 100 gram ayam berbalut tepung roti yang digoreng hingga renyah, dilengkapi nasi putih dan saus kari Jepang yang gurih serta sedikit manis. Perpaduan tekstur ayam yang renyah dengan saus kari yang lembut memberikan pengalaman makan yang mengenyangkan. Sajikan selagi hangat. Simpan sisa makanan dalam wadah tertutup pada suhu maksimal 4°C dan konsumsi dalam 1–2 hari.'),
(8, 'Fried Rice', 'Makanan', 18000, 7, 'Tersedia', 'https://assets.unileversolutions.com/recipes-v2/258052.jpg', 'Classic, Savory & Comforting. Hidangan favorit yang selalu punya tempat di hati...', 'Fried Rice merupakan hidangan nasi goreng dengan sekitar 200 gram nasi putih, bumbu pilihan, kecap, bawang, dan pelengkap sesuai resep. Memiliki cita rasa gurih dengan aroma khas hasil proses penggorengan. Disajikan hangat agar rasa dan teksturnya tetap nikmat. Jika tidak langsung dikonsumsi, simpan dalam lemari pendingin maksimal 4°C dan konsumsi dalam 1–2 hari.'),
(9, 'Mac n\' Cheese', 'Makanan', 28000, 4, 'Tersedia', 'https://iamafoodblog.b-cdn.net/wp-content/uploads/2025/02/tini-mac-cheese-4894w.jpg', 'Creamy, Cheesy & Indulgent. Manjakan diri dengan makaroni lembut berpadu saus keju...', 'Mac n\' Cheese merupakan hidangan pasta dengan sekitar 100 gram makaroni matang yang dipadukan dengan saus keju dan susu, menghasilkan tekstur creamy serta rasa gurih yang kaya. Memiliki aroma keju yang menggugah selera dan cocok dinikmati sebagai hidangan utama maupun camilan. Sajikan selagi hangat. Simpan sisa makanan dalam wadah tertutup pada suhu maksimal 4°C dan konsumsi dalam 1–2 hari.'),
(10, 'French Fries', 'Makanan', 14000, 11, 'Tersedia', 'https://images.themodernproper.com/production/posts/2022/Homemade-French-Fries_8.jpg?w=960&h=960&q=82&fm=jpg&fit=crop&dm=1662474181&s=50bccc38a736ef0e0a6e261ad23378f4', 'Golden, Crispy & Addictive. Kentang goreng keemasan dengan tekstur renyah...', 'French Fries merupakan camilan berbahan dasar sekitar 150 gram kentang yang dipotong memanjang, kemudian digoreng hingga berwarna keemasan dan renyah. Dilengkapi taburan garam atau bumbu pilihan dengan cita rasa gurih dan tekstur renyah di luar serta lembut di dalam. Paling nikmat disantap selagi hangat. Sebaiknya segera dikonsumsi karena penyimpanan dapat mengurangi kerenyahannya.');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Struktur dari tabel `admin`
--

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
