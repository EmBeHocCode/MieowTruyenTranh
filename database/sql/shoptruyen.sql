-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- MÃ¡y chá»§: 127.0.0.1
-- Thá»i gian Ä‘Ã£ táº¡o: Th12 23, 2025 lÃºc 07:14 PM
-- PhiÃªn báº£n mÃ¡y phá»¥c vá»¥: 10.4.32-MariaDB
-- PhiÃªn báº£n PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- CÆ¡ sá»Ÿ dá»¯ liá»‡u: `shoptruyen`
--

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address_line` text NOT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `full_name`, `phone`, `address_line`, `ward`, `district`, `city`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 10, 'Nguyá»…n LÃ¢m HÃ¹ng', '0888941220', 'ÄÆ°á»ng B2', 'Thuáº­n Giao', 'Thuáº­n An', 'BÃ¬nh DÆ°Æ¡ng', 1, '2025-12-22 12:33:52', '2025-12-22 12:33:52');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `position` varchar(50) DEFAULT 'home_slider',
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `book_reviews`
--

CREATE TABLE `book_reviews` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `comment` text NOT NULL,
  `helpful_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('approved','hidden') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `book_reviews`
--

INSERT INTO `book_reviews` (`id`, `book_id`, `user_id`, `rating`, `title`, `comment`, `helpful_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 5, 'ÄÃ¡nh giÃ¡', 'truyá»‡n hay, shop uy tÃ­n', 1, 'approved', '2025-12-22 18:25:12', '2025-12-22 18:27:04'),
(2, 3, 1, 5, 'ÄÃ¡nh giÃ¡', 'SÃ¡ch quÃ¡ ráº» quÃ¡ hay áº¡', 0, 'approved', '2025-12-22 18:33:59', '2025-12-22 18:33:59');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID ngÆ°á»i dÃ¹ng',
  `product_id` int(11) NOT NULL COMMENT 'ID sáº£n pháº©m (MaSach)',
  `quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Sá»‘ lÆ°á»£ng',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'NgÃ y thÃªm vÃ o giá»',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'NgÃ y cáº­p nháº­t'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Giá» hÃ ng (lÆ°u database thay vÃ¬ session)';

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `MaChiTiet` int(11) NOT NULL,
  `MaDonHang` int(11) NOT NULL,
  `MaSach` int(11) NOT NULL,
  `TenSach` varchar(255) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `DonGia` decimal(10,2) NOT NULL,
  `ThanhTien` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`MaChiTiet`, `MaDonHang`, `MaSach`, `TenSach`, `SoLuong`, `DonGia`, `ThanhTien`) VALUES
(2, 2, 3, '[18+]GÃ³a Phá»¥ Äá»“ng Trinh', 1, 140000.00, 140000.00),
(3, 3, 3, '[18+]GÃ³a Phá»¥ Äá»“ng Trinh', 1, 263200.00, 263200.00),
(4, 4, 4, '[18+] NÃ ng Háº§u GÃ¡i Bá»‹ ÄÃ¡nh Äáº­p Cá»§a Gia Tá»™c BÃ¡ TÆ°á»›c Calley', 1, 168000.00, 168000.00),
(5, 4, 5, '[18+] Ngáº¯m báº¯n vÃ¬ tÃ¬nh yÃªu', 1, 263200.00, 263200.00);

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `chude`
--

CREATE TABLE `chude` (
  `MaCD` int(11) NOT NULL,
  `TenChuDe` varchar(50) NOT NULL,
  `Icon` varchar(50) DEFAULT 'fas fa-book'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `chude`
--

INSERT INTO `chude` (`MaCD`, `TenChuDe`, `Icon`) VALUES
(1, 'Manga', 'fas fa-book'),
(2, 'Manhwa', 'fas fa-bookmark'),
(3, 'Manhua', 'fas fa-dragon'),
(5, 'Huyá»n Huyá»…n', 'fas fa-magic'),
(6, 'Khoa Huyá»…n', 'fas fa-atom'),
(7, 'VÃµng Du', 'fas fa-gamepad'),
(8, 'ÄÃ´ Thá»‹', 'fas fa-city'),
(9, 'DÃ£ Sá»­', 'fas fa-crown'),
(10, 'Huyá»n Nghi', 'fas fa-question'),
(11, 'Ká»³ áº¢o', 'fas fa-star'),
(12, 'Light Novel', 'fas fa-book-open'),
(13, 'Äá»“ng NhÃ¢n', 'fas fa-book'),
(14, 'Hentai 18+', 'fas fa-ban');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `donhang`
--

CREATE TABLE `donhang` (
  `MaDonHang` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `TenNguoiNhan` varchar(100) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `SoDienThoai` varchar(20) NOT NULL,
  `DiaChi` text NOT NULL,
  `GhiChu` text DEFAULT NULL,
  `TongTien` decimal(10,2) NOT NULL,
  `PhuongThucThanhToan` enum('COD','online') NOT NULL DEFAULT 'COD',
  `TrangThai` enum('pending','confirmed','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  `NgayDat` timestamp NOT NULL DEFAULT current_timestamp(),
  `NgayCapNhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `donhang`
--

INSERT INTO `donhang` (`MaDonHang`, `user_id`, `TenNguoiNhan`, `Email`, `SoDienThoai`, `DiaChi`, `GhiChu`, `TongTien`, `PhuongThucThanhToan`, `TrangThai`, `NgayDat`, `NgayCapNhat`) VALUES
(1, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'dÄ‘', 'dd', 66000.00, 'online', 'cancelled', '2025-12-11 18:24:53', '2025-12-22 18:20:22'),
(2, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'ÄÆ°á»ng B2', 'giao nhanh nha', 172000.00, 'COD', 'completed', '2025-12-22 12:44:18', '2025-12-22 18:05:25'),
(3, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'ÄÆ°á»ng B2', '', 295200.00, 'COD', 'completed', '2025-12-22 18:18:15', '2025-12-22 18:18:38'),
(4, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'ÄÆ°á»ng B2', '', 463200.00, 'COD', 'completed', '2025-12-22 18:34:14', '2025-12-22 18:35:08');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `popup_announcements`
--

CREATE TABLE `popup_announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL COMMENT 'Ti??u ????? popup',
  `subtitle` varchar(255) DEFAULT NULL COMMENT 'Ph??? ?????',
  `icon` varchar(50) DEFAULT 'fas fa-gift' COMMENT 'FontAwesome icon class',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '1 = hi???n th???, 0 = ???n',
  `display_order` int(11) DEFAULT 0 COMMENT 'Th??? t??? hi???n th???',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `popup_announcements`
--

INSERT INTO `popup_announcements` (`id`, `title`, `subtitle`, `icon`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'ChÃ o má»«ng báº¡n Ä‘áº¿n vá»›i MieowShop', 'Khuyáº¿n mÃ£i Ä‘áº·c biá»‡t dÃ nh cho báº¡n!', 'fas fa-gift', 1, 1, '2025-12-13 09:16:11', '2025-12-13 09:16:11');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `popup_offers`
--

CREATE TABLE `popup_offers` (
  `id` int(11) NOT NULL,
  `icon` varchar(50) NOT NULL COMMENT 'FontAwesome icon class',
  `text` varchar(255) NOT NULL COMMENT 'N???i dung offer',
  `highlight` varchar(100) DEFAULT NULL COMMENT 'Text ???????c highlight (bold + v??ng)',
  `is_special` tinyint(1) DEFAULT 0 COMMENT '1 = special effect, 0 = normal',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '1 = hi???n th???, 0 = ???n',
  `display_order` int(11) DEFAULT 0 COMMENT 'Th??? t??? hi???n th???',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `popup_offers`
--

INSERT INTO `popup_offers` (`id`, `icon`, `text`, `highlight`, `is_special`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'fas fa-star', 'KhÃ¡ch hÃ ng má»›i: Giáº£m ngay ', '10% cho Ä‘Æ¡n Ä‘áº§u', 0, 1, 1, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(2, 'fas fa-fire', 'ÄÆ¡n hÃ ng tá»« 500k: Giáº£m thÃªm ', '5%', 0, 1, 2, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(3, 'fas fa-crown', 'Mua 3 táº·ng 1: Ãp dá»¥ng cho ', 'cÃ¡c bá»™ truyá»‡n Hot', 0, 1, 3, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(4, 'fas fa-gem', 'Combo tiáº¿t kiá»‡m: Mua 5 cuá»‘n chá»‰ tá»« ', '199k', 1, 1, 4, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(5, 'fas fa-bolt', 'Äáº¶C BIá»†T: Freeship toÃ n quá»‘c cho ', 'Ä‘Æ¡n tá»« 300k!!!', 1, 1, 5, '2025-12-13 09:16:11', '2025-12-13 09:16:11');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `sach`
--

CREATE TABLE `sach` (
  `MaSach` int(11) NOT NULL,
  `TenSach` varchar(100) NOT NULL,
  `TacGia` varchar(100) DEFAULT NULL,
  `MoTa` text DEFAULT NULL,
  `GioiThieu` text DEFAULT NULL,
  `AnhBia` varchar(255) DEFAULT NULL,
  `NgayCapNhat` datetime DEFAULT NULL,
  `SoLuongBan` int(11) NOT NULL DEFAULT 0,
  `SoLuong` int(11) DEFAULT 100,
  `GiaBan` decimal(15,2) DEFAULT NULL,
  `MaCD` int(11) DEFAULT NULL,
  `MaNXB` int(11) DEFAULT NULL,
  `NgayThem` datetime DEFAULT current_timestamp(),
  `IsMoi` tinyint(1) DEFAULT 0,
  `IsGiamGia` tinyint(1) DEFAULT 0,
  `PhanTramGiam` int(11) DEFAULT 0,
  `IsHot` tinyint(1) DEFAULT 0,
  `IsNoiBat` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `sach`
--

INSERT INTO `sach` (`MaSach`, `TenSach`, `TacGia`, `MoTa`, `GioiThieu`, `AnhBia`, `NgayCapNhat`, `SoLuongBan`, `SoLuong`, `GiaBan`, `MaCD`, `MaNXB`, `NgayThem`, `IsMoi`, `IsGiamGia`, `PhanTramGiam`, `IsHot`, `IsNoiBat`) VALUES
(1, 'BÃ¡nh Xe Váº­n Má»‡nh Táº¡i Hogwarts', 'Nháº¥t má»™ng', 'Ta trÃ´ng tháº¥y... má»™t bÃ³ng máº¡o danh. Váº­n may chá»©ng kiáº¿n káº» giáº£ dá»‘i áº¥y, nhÆ°ng ná»¥ cÆ°á»i cá»§a háº¯n chá»‰ gieo ráº¯c tai Æ°Æ¡ng xuá»‘ng táº­n Canh Má»‡nh cá»§a ngÆ°á»i Ä‘á»i. Má»™t QuÃ¡i Váº­t, máº¯t tháº¥u suá»‘t Ä‘áº¥t trá»i, trá»—i dáº­y. Bao linh há»“n láº¡c lá»‘i, bao kiáº¿p ngÆ°á»i chÆ°a tá»«ng Ä‘Æ°á»£c yÃªn á»•n, giá» Ä‘Ã¢y cuá»™n xoÃ¡y trong ná»—i kinh hoÃ ng vÃ´ táº­n.', 'Ta trÃ´ng tháº¥y... má»™t bÃ³ng máº¡o danh. Váº­n may chá»©ng kiáº¿n káº» giáº£ dá»‘i áº¥y, nhÆ°ng ná»¥ cÆ°á»i cá»§a háº¯n chá»‰ gieo ráº¯c tai Æ°Æ¡ng xuá»‘ng táº­n Canh Má»‡nh cá»§a ngÆ°á»i Ä‘á»i. Má»™t QuÃ¡i Váº­t, máº¯t tháº¥u suá»‘t Ä‘áº¥t trá»i, trá»—i dáº­y. Bao linh há»“n láº¡c lá»‘i, bao kiáº¿p ngÆ°á»i chÆ°a tá»«ng Ä‘Æ°á»£c yÃªn á»•n, giá» Ä‘Ã¢y cuá»™n xoÃ¡y trong ná»—i kinh hoÃ ng vÃ´ táº­n.\r\n\r\nNÄƒm thá»© nháº¥t â€“ chÃ ng trai tráº» phÃ¡ tan Tá»­ XÃ  nguy hiá»ƒm. KhÃ´ng chá»‰ cá»©u báº¡n, cá»©u trÆ°á»ng, mÃ  cÃ²n phÃ¡ vá»¡ tÃ  thuáº­t, rá»­a sáº¡ch oan khiÃªn. NÄƒm thá»© hai â€“ chÃ ng giáº£i thoÃ¡t káº» bá»‹ giam cáº§m oan uá»•ng, xÃ³a sáº¡ch khÃºc quanh oan trÃ¡i cá»§a quÃ¡ khá»©, má»Ÿ toang cÃ¡nh cá»•ng ngá»¥c tÃ¹ tÄƒm tá»‘i.\r\n\r\nNhÆ°ng VÃ²ng Quay BÃ­ áº¨n nÃ o cÃ³ chá»‹u ngá»«ng nghá»‰? BÃ¡nh rÄƒng Äá»‹nh Má»‡nh cá»© quay... quay triá»n miÃªn. VÃ  giá»¯a vÃ²ng xoÃ¡y láº¡c lá»‘i áº¥y, má»™t cÃ¡i tÃªn hiá»‡n lÃªn nhÆ° má»™t váº¿t ná»©t trÃªn vÅ© trá»¥: Tristan. Tristan â€“ Káº» Khá»Ÿi Thá»§y? Háº¯n Ä‘á»©ng Ä‘Ã³, giá»¯a mÃª cung Ä‘á»‹nh má»‡nh, mÃ¹ má» khÃ´ng tháº¥y lá»‘i vá».\r\n\r\nRá»“i NgÆ°á»i trá»Ÿ láº¡i. KhÃ´ng pháº£i Ä‘á»ƒ chinh phá»¥c, mÃ  Ä‘á»ƒ báº£o vá»‡. Che chá»Ÿ bá»‘n bá» Hogwarts thÃ¢n yÃªu, lÃ  thÃ nh trÃ¬ cho báº¡n bÃ¨ phÃ¹ thá»§y gáº§n xa. DÆ°á»›i Ã¡nh sÃ¡ng chÃ³i lÃ²a cá»§a Chiáº¿c MÅ© PhÃ¢n Loáº¡i cá»• xÆ°a, má»™t sá»©c máº¡nh thá»©c tá»‰nh. ChÃ­nh nÆ¡i Ä‘Ã¢y, nÆ¡i sinh ra bao quÃ¡i váº­t, sáº½ lÃ  nÆ¡i chÃºng bá»‹ phÃ¡ tan tÃ nh.\r\n\r\nHÃ nh lang ngÃ n nÄƒm chÃ¬m trong bÃ³ng tá»‘i bá»—ng rá»±c sÃ¡ng muÃ´n pháº§n. BÃ³ng Ä‘Ãªm ngÃ n nÄƒm nhÆ° tan biáº¿n, lÃ¹i xa vÃ o dÄ© vÃ£ng xa xÃ´i. MÃ¡u hÃ²a láº«n lá»‡ phÃ©p thuáº­t, Ä‘áº§y rá»“i láº¡i vÆ¡i. Tiáº¿ng chuÃ´ng thiÃªng nÆ¡i Äáº¡i Sáº£nh vÂ·Ãºt cao, vang vá»ng kháº¯p chá»‘n, má»™t khÃºc ca ngá»£i chiáº¿n tháº¯ng hay má»™t lá»i ai Ä‘iáº¿u?\r\n\r\nSong, trÃ¡i tim káº» Ã¡c cháº³ng há» nao nÃºng. Thanh Kiáº¿m TÆ°Æ¡ng Lai, láº¡nh lÃ¹ng vÃ  sáº¯c bÃ©n, Ä‘Ã£ Ã¡p sÃ¡t sau lÆ°ng ngÆ°á»i hÃ¹ng. Váº­n may im lÃ¬m, nhÆ° thá»ƒ Ä‘Ã£ cáº¡n kiá»‡t. VÃ  BÃ¡nh Xe Sá»‘ Má»‡nh, vá»›i tiáº¿ng rÄƒng ráº¯c kinh hoÃ ng, chuyá»ƒn mÃ¬nh láº«y lá»«ng. Gang hÃ²a thÃ©p cháº£y, má»™t dÃ²ng Ä‘á»‹nh má»‡nh má»›i hÃ¬nh thÃ nh. Tristan, káº» láº¡c lá»‘i, sáº½ chá»©ng kiáº¿n cáº£nh huy hoÃ ng? Hay chÃ­nh háº¯n lÃ  váº­t táº¿ tháº§n?\r\n\r\nVÃ  trong Ä‘á»‘ng tÃ n tÃ­ch cuá»‘i cÃ¹ng... DÆ°á»›i Ã¡nh nhÃ¬n thá» Æ¡, láº¡nh láº½o cá»§a nhá»¯ng tháº¿ giá»›i Ä‘Ã£ tÃ n lá»¥i tá»± bao giá», Ta bÆ°á»›c qua cÃ¡nh cá»­a HÆ° VÃ´. KhÃ´ng cÃ²n gÃ¬ nguyÃªn váº¹n. Cháº³ng cÃ²n gÃ¬ toÃ n bÃ­ch. Chá»‰ cÃ²n láº¡i Ã ChÃ­. Má»™t ngá»n lá»­a Ã¢m á»‰, láº·ng láº½, cáº§n máº«n vÃ¡ vÃ­u tá»«ng máº£nh kÃ½ á»©c rÃ¡ch nÃ¡t, tÆ¡i táº£.\r\n\r\nTrong im láº·ng mÃªnh mÃ´ng, trong lÃ n sÆ°Æ¡ng má» áº£o, giá»¯a giáº¥c má»™ng lÆ°ng chá»«ng chá»±c tá»‰nh, Ta tÃ¡i sinh. KhÃ´ng pháº£i lÃ  káº» Ä‘Ã£ ngÃ£ xuá»‘ng. MÃ  lÃ  má»™t báº£n thá»ƒ khÃ¡c, má»™t hÃ¬nh hÃ i má»›i, Ä‘Æ°á»£c tÃ´i luyá»‡n, Ä‘Ãºc káº¿t tá»« Ã¡nh sÃ¡ng cuá»‘i cÃ¹ng, leo lÃ©t cá»§a Váº­n Má»‡nh.\r\n\r\nCÃ¢u chuyá»‡n áº¥y... chÆ°a há» káº¿t thÃºc. NÃ³ chá»‰ vá»«a má»›i... báº¯t Ä‘áº§u láº¡i.\r\n\r\nSybill Patricia Trelawney\r\nGhi trong cÆ¡n xuáº¥t tháº§n, dÆ°á»›i vÃ²m nhÃ  ThiÃªn VÄƒn', 'Ká»³ áº¢o/BÃ¡nh Xe Váº­n Má»‡nh Táº¡i Hogwarts/401.jpg', '2025-12-18 14:24:28', 0, 1000, 250000.00, 11, NULL, '2025-12-18 14:24:28', 1, 1, 20, 1, 1),
(2, '1854', '1854', 'Má»i ngÆ°á»i cÃ¹ng theo chÃ¢n nhÃ¢n váº­t chÃ­nh, trá»Ÿ láº¡i nÄƒm 1854, trÆ°á»›c khi PhÃ¡p ná»• sÃºng xÃ¢m lÆ°á»£c nÆ°á»›c ta.', 'Truyá»‡n dÃ£ sá»­ Ä‘áº§u tay, táº¥t cáº£ nhÃ¢n váº­t sá»± kiá»‡n trong truyá»‡n hoÃ n toÃ n hÆ° cáº¥u, khÃ´ng pháº£n Ã¡nh sá»± tháº­t lá»‹ch sá»­. Náº¿u cÃ³ trÃ¹ng láº·p, chá»‰ lÃ  vÃ´ tÃ¬nh, khÃ´ng cá»‘ Ã½.\r\n\r\nKhÃ´ng Ä‘áº£ Ä‘á»™ng ai cÅ©ng nhÆ° báº¥t ká»³ tá»• chá»©c cÃ¡ nhÃ¢n nÃ o. Tháº¿ giá»›i trong truyá»‡n toÃ n bá»™ lÃ  hÆ° cáº¥u.', 'DÃ£ Sá»­/1854/16.jpg', '2025-12-18 14:26:23', 0, 1000, 150000.00, 9, NULL, '2025-12-18 14:26:23', 1, 1, 20, 1, 1),
(3, '[18+]GÃ³a Phá»¥ Äá»“ng Trinh', 'Luku', 'Chá»‹ gÃ¡i mÃ  tÃ´i tháº§m yÃªu báº¥y lÃ¢u nay Ä‘Ã£ tá»± huáº¥n luyá»‡n báº£n thÃ¢n thÃ nh má»™t kiá»‡t tÃ¡c cá»§a nhá»¥c dá»¥c', 'CÃ¢u chuyá»‡n ká»ƒ vá» cÃ´ goÃ¡ phá»¥ damdang( nhÆ°ng cÃ²n trinh)\r\nvÃ  cáº­u hÃ ng xÃ³m( kiÃªm cá»±u há»c sinh phá»¥ Ä‘áº¡o cá»§a cÃ´ goÃ¡ phá»¥) may máº¯n', 'Hentai 18+/GÃ³a Phá»¥ Äá»“ng Trinh/h01.jpg', '2025-12-18 15:32:29', 2, 998, 175000.00, 14, NULL, '2025-12-18 15:26:15', 1, 1, 20, 1, 1),
(4, '[18+] NÃ ng Háº§u GÃ¡i Bá»‹ ÄÃ¡nh Äáº­p Cá»§a Gia Tá»™c BÃ¡ TÆ°á»›c Calley', 'Moshiko', 'Sheila, \r\ncÃ´ háº§u gÃ¡i Ä‘Ã£ chÄƒm sÃ³c cho cÃ´ con gÃ¡i Ãºt â€œráº¯c rá»‘iâ€ Judith cá»§a gia tá»™c bÃ¡ tÆ°á»›c Calley ná»•i tiáº¿ng trong hÆ¡n 4 nÄƒm.', 'Sheila, \r\ncÃ´ háº§u gÃ¡i Ä‘Ã£ chÄƒm sÃ³c cho cÃ´ con gÃ¡i Ãºt â€œráº¯c rá»‘iâ€ Judith cá»§a gia tá»™c bÃ¡ tÆ°á»›c Calley ná»•i tiáº¿ng trong hÆ¡n 4 nÄƒm.\r\nMá»™t ngÃ y ná», Cedric â€“ Con trai cáº£ vÃ  cÅ©ng lÃ  bÃ¡ tÆ°á»›c tÆ°Æ¡ng lai trá»Ÿ vá», \r\nvÃ  Ä‘á» nghá»‹ vá»›i Sheila â€“ Háº§u gÃ¡i phá»¥ trÃ¡ch viá»‡c há»c cá»§a Judith, \r\ntrá»Ÿ thÃ nh â€œháº§u gÃ¡i chá»‹u Ä‘Ã¡nh roiâ€.â€œThá»i háº¡n lÃ  ba thÃ¡ng. \r\nLÆ°Æ¡ng háº§u gÃ¡i chá»‹u Ä‘Ã¡nh roi sáº½ Ä‘Æ°á»£c tráº£ riÃªng, tÆ°Æ¡ng Ä‘Æ°Æ¡ng vá»›i lÆ°Æ¡ng háº§u gÃ¡i bÃ¬nh thÆ°á»ngâ€.\r\nNghe nÃ³i lÆ°Æ¡ng sáº½ tÄƒng gáº¥p Ä‘Ã´i, sá»‘ tiá»n nÃ y chÃ­nh lÃ  con sá»‘ mÃ  cÃ´ Ä‘ang Ã¢m tháº§m giáº¥u lÃ m â€œmá»¥c tiÃªuâ€, \r\nnÃªn cuá»‘i cÃ¹ng cÃ´ Ä‘á»“ng Ã½â€¦â€œDá»±a vÃ o lÃ² sÆ°á»Ÿi vÃ  kÃ©o quáº§n xuá»‘ngâ€.\r\nSheila hoÃ n toÃ n khÃ´ng hay biáº¿t ráº±ng cÃ´ Ä‘Ã£ rÆ¡i Ä‘Ãºng vÃ o báº«y mÃ  anh ta giÄƒng ra.', 'Hentai 18+/NÃ ng Háº§u GÃ¡i Bá»‹ ÄÃ¡nh Äáº­p Cá»§a Gia Tá»™c BÃ¡ TÆ°á»›c/h2.png', '2025-12-18 15:42:26', 1, 499, 210000.00, 14, NULL, '2025-12-18 15:31:25', 1, 1, 20, 1, 1),
(5, '[18+] Ngáº¯m báº¯n vÃ¬ tÃ¬nh yÃªu', 'Kujiro', 'Cuá»™c gáº·p Ä‘áº§u tiÃªn vá»›i ngÆ°á»i Ä‘Æ°á»£c sáº¯p Ä‘áº·t káº¿t hÃ´n.', 'TrÃ¡i vá»›i má»i dá»± Ä‘oÃ¡n, ngÆ°á»i mÃ  Jung Yi Hyun Ä‘á»‘i máº·t láº¡i chÃ­nh lÃ  diá»…n viÃªn Seo An â€“ NgÆ°á»i cÃ´ Ä‘Ã£ yÃªu thÃ­ch suá»‘t 10 nÄƒm qua.\r\nAnh áº¥y thá»«a nháº­n mÃ¬nh chÃ­nh lÃ  Ä‘á»‘i tÆ°á»£ng xem máº¯t, vÃ  nÃ³i ráº±ng anh cÅ©ng cáº§n káº¿t hÃ´n rá»“i ly hÃ´n, giá»‘ng nhÆ° cÃ´.\r\nTrÆ°á»›c lá»i Ä‘Ã³, Yi Hyun Ä‘Ã£ Ä‘á»“ng Ã½ káº¿t hÃ´n.NgÆ°á»i cÃ´ yÃªu nháº¥t Ä‘á»i Ä‘ang cáº§n Ä‘iá»u Ä‘Ã³. \r\nCÃ´ láº¡i cÃ³ thá»ƒ lÃ  ngÆ°á»i trao Ä‘iá»u Ä‘Ã³ cho anh áº¥y, thÃ¬ káº¿t hÃ´n hay ly hÃ´n cÃ³ lÃ  gÃ¬?\r\nDÃ¹ Ä‘á»‘i tÆ°á»£ng cÃ³ lÃ  má»™t tÃªn ngá»‘c nÃ o Ä‘Ã³, cÃ´ cÅ©ng Ä‘Ã£ Ä‘á»‹nh sáº½ káº¿t hÃ´n vÃ  ly hÃ´n rá»“i.\r\nVáº­y mÃ  ngÆ°á»i Ä‘Ã³ láº¡i chÃ­nh lÃ  idol cá»§a cÃ´? \r\nNáº¿u khÃ´ng gá»i lÃ  trÃºng sá»‘ Ä‘á»™c Ä‘áº¯c thÃ¬ lÃ  gÃ¬ ná»¯a?\r\nâ€œAnh sáº½ káº¿t hÃ´n vá»›i em chá»©?â€â€œâ€¦Anh sáº½ káº¿t hÃ´nâ€â€œCÃ²n ly hÃ´n thÃ¬ sao?â€\r\nâ€œNáº¿u em muá»‘nâ€¦â€Náº¿u ngÆ°á»i áº¥y muá»‘n, thÃ¬ dÃ¹ cÃ³ pháº£i hÃ¡i sao trÃªn trá»i cÃ´ cÅ©ng sáº½ cá»‘. \r\nChá»‰ lÃ  ly hÃ´n thÃ´i sao? MÆ°á»i láº§n cÃ´ cÅ©ng lÃ m Ä‘Æ°á»£c.\r\nKá»ƒ cáº£ khi cÃ´ yÃªu anh nhiá»u hÆ¡n cáº£ bÃ¢y giá» vÃ  bá»‹ tÃ¬nh yÃªu nháº¥n chÃ¬m, cÃ´ váº«n sáº½ giá»¯ lá»i. \r\nCÃ´ sáº½ ly hÃ´n.\r\nâ€œAnh sáº½ Ä‘i Ä‘Ãºng khÃ´ng, anh sáº½ rá»i xa em Ä‘Ãºng khÃ´ngâ€¦â€\r\nâ€œKhÃ´ng, anh sáº½ khÃ´ng Ä‘i. Anh sáº½ mÃ£i mÃ£i á»Ÿ bÃªn cáº¡nh em, Yi Hyunâ€', 'Hentai 18+/Ngáº¯m Báº¯n VÃ¬ TÃ¬nh YÃªu/h3.png', '2025-12-18 15:49:14', 1, 149, 329000.00, 14, NULL, '2025-12-18 15:49:14', 1, 1, 20, 1, 1),
(6, 'Cháº¿ BÃ¡ Dá»‹ Giá»›i, Báº¯t Äáº§u Tá»« Má»™t Con Ráº¯n', 'Há»“ng Y Chu TÆ°á»›c', 'Tá»‰nh láº¡i sau giáº¥c ngá»§, La ChÃ¢n biáº¿n thÃ nh má»™t con ráº¯n!', 'KÃ½ chá»§ thá»©c tá»‰nh, thu hoáº¡ch Ä‘Æ°á»£c ThÃ´n Phá»‡ Tiáº¿n HÃ³a Há»‡ Thá»‘ng.\r\n\r\nPhÃ­a trÆ°á»›c phÃ¡t hiá»‡n má»™t con Báº¡ch Long, cÃ³ hay khÃ´ng thÃ´n phá»‡? Pháº£i!\r\n\r\nChÃºc má»«ng ngÆ°Æ¡i, thu hoáº¡ch Ä‘Æ°á»£c huyáº¿t máº¡ch Long tá»™c, Ä‘á»“ng thá»i tiáº¿n hÃ³a thÃ nh ThÆ°á»£ng Cá»• hung thÃº Cá»­u Anh!\r\n\r\nLa ChÃ¢n: Ta muá»‘n Äƒn cÃ¡c ngÆ°Æ¡i, ta muá»‘n trá»Ÿ thÃ nh Diá»‡t Tháº¿ Äáº¡i YÃªu!', 'Huyá»n Huyá»…n/Cháº¿ BÃ¡ Dá»‹ Giá»›i, Báº¯t Äáº§u Tá»« Má»™t Con Ráº¯n/300.jpg', '2025-12-23 23:40:05', 0, 200, 200000.00, 5, NULL, '2025-12-23 23:37:52', 1, 1, 30, 1, 1),
(7, 'Báº¯c PhÃ¡i Trá»™m Má»™ BÃºt KÃ½', 'VÃ¢n Phong', 'ã€Trá»™m má»™ vi pháº¡m, xin chá»› láº¥y thÃ¢n thá»­ nghiá»‡m ã€‘ã€ trá»™m má»™ + huyá»n nghi + GiÃ¡m Báº£o ã€‘', 'Ta lÃ  má»™t cÃ¡i ÄÃ´ng Báº¯c SÆ¡n ThÃ´n tiá»ƒu tá»­ nghÃ¨o, Ä‘áº§u tháº¿ ká»· hai mÆ°Æ¡i, vÃ¬ trá»Ÿ nÃªn ná»•i báº­t, ta gia nháº­p má»™t cÃ¡i phÆ°Æ¡ng báº¯c phÃ¡i nhÃ³m ngÆ°á»i trá»™m má»™.\r\n\r\nTá»« nam Ä‘áº¿n báº¯c, giang há»“ muÃ´n mÃ u, tam giÃ¡o cá»­u lÆ°u, nhiá»u nÄƒm nhÆ° váº­y tá»« thiáº¿u niÃªn lÄƒn lá»™n Ä‘áº¿n trung niÃªn, tá»­u lÆ°á»£ng tÄƒng trÆ°á»Ÿng, phÃ­ hoÃ i thÃ¡ng nÄƒm, ta tá»«ng tiáº¿p xÃºc qua ráº¥t nhiá»u ká»³ nhÃ¢n dá»‹ sá»±, cÃ¡c vá»‹ nhÆ° cÃ³ há»©ng thÃº, khÃ´ng ngáº¡i chuyá»ƒn Ä‘áº¿n bÄƒng gháº¿ nhá», nghe má»™t chÃºt, má»™t vá»‹ trá»™m má»™ giang há»“ kiáº¿n thá»©c.', 'Huyá»n Nghi/Báº¯c PhÃ¡i Trá»™m Má»™ BÃºt KÃ½/37.jpg', '2025-12-23 23:48:11', 0, 100, 210000.00, 10, NULL, '2025-12-23 23:48:11', 1, 1, 15, 1, 1),
(8, 'Cá»±c HÃ n Táº­n Tháº¿ Báº¯t Äáº§u Má»™t ViÃªn Máº·t Trá»i Nhá»', 'Äáº£o Huyá»n Vu ThiÃªn KhÃ´ng Chi KÃ­nh', 'ã€ BÄƒng phong táº­n tháº¿, khÃ´ng sá»‘ng láº¡i, khÃ´ng khá»• Ä‘áº¡i cá»«u thÃ¢m, khÃ´ng há»‡ thá»‘ng, ta chÃ­nh lÃ  ThÃ¡i DÆ°Æ¡ng ã€‘', 'KhÃ´ng biáº¿t hÃ n lÆ°u tá»« vÅ© trá»¥ mÃ  Ä‘áº¿n, bao phá»§ lam tinh.\r\nToÃ n cáº§u tiáº¿n vÃ o thá»i Ä‘áº¡i bÄƒng hÃ !\r\nChÃ­n mÆ°Æ¡i pháº§n trÄƒm nhÃ¢n loáº¡i mÂ·áº¥t mÂ·áº¡ng, khi nhá»¯ng ngÆ°á»i sá»‘ng sÃ³t tháº­t váº¥t váº£ giáº£i quyáº¿t váº¥n Ä‘á» no áº¥m kÃ©o dÃ i hÆ¡i tÃ n,\r\nQuá»· dá»‹ bÄƒng tuyáº¿t láº¡i lÃ m cho nÂ·gÆ°á»i cÂ·háº¿t khÃ´i phá»¥c, Ä‘á»™ng thá»±c váº­t biáº¿n dá»‹,\r\nTrong vÃ²ng má»™t Ä‘Ãªm, Ä‘á»§ loáº¡i bÄƒng sÆ°Æ¡ng quÃ¡i váº­t ngang ngÆ°á»£c, chÃ³ cáº¯n Ã¡o rÃ¡ch.\r\nNhá»¯ng ngÆ°á»i sá»‘ng sÃ³t: Trá»i sáº­p!\r\nDiá»‡p PhÃ¹ng Thá»i, má»™t cÃ¡i Ä‘Æ°Æ¡ng Ä‘áº¡i ngÃ£ ngá»­a sinh viÃªn, thÃ¬ biá»ƒu thá»‹ cÄƒn báº£n vá»‘n khÃ´ng cáº§n cÃ¢n nháº¯c nhiá»u nhÆ° váº­y.\r\nNáº¯m giá»¯ má»™t khá»a thá»ƒ ná»™i ThÃ¡i DÆ°Æ¡ng háº¯n chá»‰ cáº§n táº¡i cÃ¡i nÃ y cá»±c hÃ n táº­n tháº¿ thá»a thÃ­ch hÆ°á»Ÿng thá»¥ lÃ  Ä‘Æ°á»£c rá»“i.\r\nNgÆ°á»i khÃ¡c khÃ´ng dÃ¡m Ä‘á»‰nh giÃ¡ láº¡nh, ta tÃ¹y Ã½ ngang ngÆ°á»£c;\r\nNgÆ°á»i khÃ¡c khÃ´ng láº¥y Ä‘Æ°á»£c váº­t tÆ°, ta tÃ¹y tiá»‡n cáº§m;\r\nNgÆ°á»i khÃ¡c khÃ´ng Ä‘uá»•i ká»‹p ná»¯ tháº§n, biáº¿t Ä‘Æ°á»£c Ä‘á»u hiá»ƒu.\r\nAi, váº­t tÆ° quÃ¡ nhiá»u, ba lÃ´ chá»©a khÃ´ng ná»•i lÃ m sao bÃ¢y giá»?\r\nÄÆ¡n giáº£n, ta thá»©c tá»‰nh cÃ¡i khÃ´ng gian dá»‹ nÄƒng khÃ´ng Ä‘Æ°á»£c hay sao .\r\nThÃ¡i DÆ°Æ¡ng vá»‘n lÃ  vÃ´ Ä‘á»‹ch lá»™, nhiá»u cÃ¡i khÃ´ng gian nhiá»u con Ä‘Æ°á»ng.\r\nCÃ¡i gÃ¬, cÃ¡c ngÆ°Æ¡i há»i ta bÄƒng sÆ°Æ¡ng quÃ¡i váº­t xá»­ lÃ½ nhÆ° tháº¿ nÃ o?\r\nVáº­y ta há»i ngÆ°Æ¡i nhÃ³m,\r\nBÄƒng sÆ°Æ¡ng quÃ¡i lÃ  cÃ³ thá»ƒ Ä‘á»¡ Ä‘Æ°á»£c ta má»™t phÃ¡t ThÃ¡i DÆ°Æ¡ng ChÃ¢n Hoáº£,\r\nVáº«n cÃ³ thá»ƒ khiÃªng ta má»™t cÃ¡i thá»© nguyÃªn tráº£m?\r\nNhá»¯ng ngÆ°á»i sá»‘ng sÃ³t: SÃ¡u sÃ¡u sÃ¡u, muá»‘i Ä‘á»u khÃ´ng muá»‘i.\r\n...\r\nKhi nhá»¯ng ngÆ°á»i sá»‘ng sÃ³t cÃ²n táº¡i cÃ¹ng bÄƒng sÆ°Æ¡ng quÃ¡i váº­t cáº£m xÃºc máº¡nh máº½ Ä‘á»‘i tuyáº¿n lÃºc,\r\nTháº­t tÃ¬nh khÃ´ng biáº¿t, cÃ³ Ä‘Æ°á»£c â€œHoa viÃªn â€ Diá»‡p PhÃ¹ng Thá»i Ä‘Ã£ Ä‘em Ã¡nh máº¯t nhÃ¬n vá» phÃ­a cá»±c hÃ n cÄƒn nguyÃªn......', 'Khoa Huyá»…n/Cá»±c HÃ n Táº­n Tháº¿ Báº¯t Äáº§u Má»™t ViÃªn Máº·t Trá»i Nhá»/304.jpg', '2025-12-23 23:53:35', 0, 35, 370000.00, 6, NULL, '2025-12-23 23:52:24', 0, 1, 10, 1, 1),
(9, 'Mushoku Tensei - Isekai Ittara Honki Dasu (Tháº¥t Nghiá»‡p Chuyá»ƒn Sinh)', 'Rifujin na Magonote', 'Má»™t otaku vÃ´ cÃ´ng rá»“i nghá» 34 tuá»•i bá»‹ Ä‘uá»•i ra khá»i nhÃ  bá»Ÿi chÃ­nh gia Ä‘Ã¬nh cá»§a mÃ¬nh.', 'Nháº­n ra cuá»™c Ä‘á»i cá»§a báº£n thÃ¢n Ä‘Ã£ lÃ¢m vÃ o ngÃµ cá»¥t cÅ©ng nhÆ° lÃ  sá»± rÃ¡c rÆ°á»Ÿi, vÃ´ dá»¥ng cá»§a báº£n thÃ¢n; anh ta Æ°á»›c ráº±ng pháº£i chi báº£n thÃ¢n khi xÆ°a vÆ°á»£t qua Ä‘Æ°á»£c giai Ä‘oáº¡n Ä‘en tá»‘i cá»§a cuá»™c Ä‘á»i thÃ¬ bÃ¢y giá» cÃ³ láº½ má»i chuyá»‡n Ä‘Ã£ khÃ¡c. ÄÃºng vÃ o khoáº£nh kháº¯c há»‘i tiáº¿c Ä‘Ã³, anh tháº¥y 1 chiáº¿c xe taÌ‰i cháº¡y vá»›i váº­n tá»‘c lá»›n Ä‘ang lao Ä‘áº¿n 3 há»c sinh trung há»c gáº§n Ä‘Ã³. Gom táº¥t cáº£ sá»©c lá»±c cÃ²n láº¡i, anh ta cá»©u Ä‘Æ°á»£c 3 há»c sinh kia tuy nhiÃªn láº¡i pháº£i bá» máº¡ng cá»§a chÃ­nh báº£n thÃ¢n mÃ¬nh dÆ°á»›i bÃ¡nh chiáº¿c xe táº£i Ä‘Ã³. Khi má»Ÿ máº¯t ra, anh nháº­n ra ráº±ng mÃ¬nh Ä‘Ã£ Ä‘Æ°á»£c Ä‘áº§u thai á»Ÿ tháº¿ giá»›i cá»§a gÆ°Æ¡m giÃ¡o vÃ  phÃ©p thuáº­t song hÃ nh tá»“n táº¡i dÆ°á»›i cÃ¡i tÃªn Rudeus Greyrat. DÆ°á»›i hÃ¬nh hÃ i má»›i á»Ÿ má»™t tháº¿ giá»›i má»›i, Rudeus tá»± kháº³ng Ä‘á»‹nh vá»›i báº£n thÃ¢n \" Láº§n nÃ y mÃ¬nh sáº½ thá»±c sá»± sá»‘ng Ä‘áº¿n táº­n cÃ¹ng cuá»™c sá»‘ng nÃ y mÃ  khÃ´ng há» tiáº¿c nuá»‘i\". VÃ  nhÆ° tháº¿, cuá»™c hÃ nh trÃ¬nh cá»§a anh báº¯t Ä‘áº§u.', 'Light Novel/Mushoku Tensei - Isekai Ittara Honki Dasu/44.jpg', '2025-12-23 23:59:09', 0, 100, 245000.00, 12, NULL, '2025-12-23 23:59:09', 0, 0, 0, 0, 1),
(10, 'ThÃ´n Phá»‡ Tinh KhÃ´ng Chi Báº§y TrÃ¹ng ChÃºa Tá»ƒ', 'Lá»™ ThÆ°á»£ng ÄÃ­ch LÃ£o NgÆ°u', 'SÃ¡ch má»›i Â« ThÃ´n Phá»‡ Tinh KhÃ´ng chi linh há»“n chÃºa tá»ƒ Â», Ä‘Ã£ cÃ³ trÄƒm váº¡n chá»¯! Cháº¥p chÆ°á»Ÿng Váº¡n Há»“n phiÃªn, thÃ nh láº­p Há»“n Äiá»‡n!', 'XuyÃªn qua tinh khÃ´ng, Táº§n Má»¥c Ä‘áº¡t Ä‘Æ°á»£c trÃ¹ng tá»™c áº¥u trÃ¹ng phÃ¢n thÃ¢n.\r\n\r\nChá»‰ cáº§n phÃ¢n tÃ­ch quÃ¡i thÃº gen, liá»n cÃ³ thá»ƒ áº¥p ra Ä‘Ã¢y, cÅ©ng cÃ³ thá»ƒ háº¥p thu Æ°u tÃº gen vÃ´ háº¡n tiáº¿n hÃ³a.\r\n\r\nBÆ°á»›c vÃ o hoang dÃ£ áº¥p trÃ¹ng tá»•, vÃ¬ vÃ´ táº­n báº§y trÃ¹ng thÃ´n phá»‡ quÃ¡i thÃº, vÃ¬ thu hoáº¡ch quÃ¡i thÃº gen, hoÃ n thÃ nh sinh má»‡nh tiáº¿n hÃ³a.\r\n\r\nThÃ´n phá»‡ tháº­p nhá»‹ Ä‘á»‰nh phong huyáº¿t máº¡ch Tinh KhÃ´ng Cá»± ThÃº, vÃ¬ Tinh KhÃ´ng Cá»± ThÃº thiÃªn phÃº Ä‘á»“ng thá»i náº¯m giá»¯ tháº­p Ä‘áº¡i cÆ¡ sá»Ÿ phÃ¡p táº¯c, vÃ¬ máº¡nh nháº¥t danh thiÃªn tÃ i bÃ¡i sÆ° Há»—n Äá»™n thÃ nh chá»§.\r\n\r\nTáº¡i Huyáº¿t Láº¡c Tháº¿ Giá»›i hoÃ n thÃ nh thÄƒng hoa, sÃ¡ng táº¡o gen chi chá»§ng, lÃ m cho cáº£ nhÃ¢n loáº¡i tá»™c quáº§n má»Ÿ gen phi thÄƒng!\r\n\r\nChiáº¿n Ä‘áº¥u! Chiáº¿n Ä‘áº¥u! Chiáº¿n Ä‘áº¥u!\r\n\r\nChá»‰ cáº§n khÃ´ng ngá»«ng chiáº¿n Ä‘áº¥u liá»n cÃ³ thá»ƒ hoÃ n thÃ nh tiáº¿n hÃ³a, triá»‡t Ä‘á»ƒ Ä‘áº£ thÃ´ng nhÃ¢n loáº¡i tiáº¿n hÃ³a con Ä‘Æ°á»ng.\r\n\r\nNghiÃªn cá»©u phÃ¡t minh thá»±c trang, sÃ¡ng táº¡o khÃ´ng gian truyá»n thá»«a...\r\n\r\nTháº­m chÃ­ Tháº¿ Giá»›i thá»¥, Cá»­u U chi háº£i tháº­m chÃ­ bÃ¡t Ä‘áº¡i trá»i sinh thÃº tháº§n vÃ  chá», táº¥t cáº£ NguyÃªn Thá»§y VÅ© Trá»¥ cÆ°á»ng Ä‘áº¡i nháº¥t, sinh má»‡nh háº¿t tháº£y phÃ¢n tÃ­ch, hÃ³a thÃ nh báº§y trÃ¹ng má»™t thÃ nh viÃªn.\r\n\r\nDÃ¹ng tuyá»‡t Ä‘á»‘i lá»±c lÆ°á»£ng nghiá»n Ã©p táº¥t cáº£ biá»ƒn vÅ© trá»¥, náº¯m giá»¯ tuyá»‡t Ä‘á»‘i tiáº¿n hÃ³a lá»±c lÆ°á»£ng, xÃ´ng vÃ o vÃ´ háº¡n Ä‘á»¥c nguyÃªn khÃ´ng gian.\r\n\r\nChinh chiáº¿n vÃ´ háº¡n Ä‘á»¥c nguyÃªn!\r\n\r\nps: NhÃ¢n váº­t chÃ­nh trÃ¹ng tá»™c khÃ´ng pháº£i quÃª hÆ°Æ¡ng trÃ¹ng tá»™c, nhÃ¢n váº­t chÃ­nh lÃ  báº§y trÃ¹ng táº­p thá»ƒ Ã½ thá»©c\r\n\r\nNhiá»‡t huyáº¿t', 'Äá»“ng NhÃ¢n/ThÃ´n Phá»‡ Tinh KhÃ´ng Chi Báº§y TrÃ¹ng ChÃºa Tá»ƒ/375.jpg', '2025-12-24 00:04:33', 0, 100, 560000.00, 13, NULL, '2025-12-24 00:04:33', 1, 0, 0, 1, 1),
(11, 'Máº¡t Tháº¿ GiÃ¡ng LÃ¢m Ta Lá»±a Chá»n LÃ m Káº» Ãc', 'Soa Báº¥t Äa Liá»…u', 'ã€ Zombie ã€‘ã€ khÃ´ng pháº£i trÃ¹ng sinh ã€‘ ã€ nháº¹ há»‡ thá»‘ng ã€‘ ã€ máº¡t tháº¿ sinh tá»“n ã€‘ ã€ sÃ¡t pháº¡t quyáº¿t Ä‘oÃ¡n ã€‘ ã€ khÃ´ng thÃ¡nh máº«u ã€‘', 'Zombie Virus bá»™c phÃ¡t, toÃ n cáº§u luÃ¢n hÃ£m. VÄƒn minh NhÃ¢n loáº¡i sá»¥p Ä‘á»•, sá»‘ng sÃ³t chÃ­nh lÃ  khÃ¡t vá»ng duy nháº¥t!\r\n\r\nHá»i: Táº¡i máº¡t tháº¿ lÃ m tháº¿ nÃ o má»›i cÃ³ thá»ƒ sá»‘ng sÃ³t?\r\n\r\nÄÃ¡p: Äáº§u tiÃªn muá»‘n tÃ n nháº«n!', 'ÄÃ´ Thá»‹/Máº¡t Tháº¿ GiÃ¡ng LÃ¢m Ta Lá»±a Chá»n LÃ m Káº» Ãc/102.jpg', '2025-12-24 00:06:50', 0, 70, 780000.00, 8, NULL, '2025-12-24 00:06:50', 0, 1, 70, 1, 0);

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `shipping_partners`
--

CREATE TABLE `shipping_partners` (
  `id` int(11) NOT NULL,
  `partner_name` varchar(100) NOT NULL,
  `partner_code` varchar(50) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `base_fee` decimal(10,2) DEFAULT 30000.00,
  `free_shipping_threshold` decimal(10,2) DEFAULT 500000.00,
  `fee_per_km` decimal(10,2) DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `shipping_partners`
--

INSERT INTO `shipping_partners` (`id`, `partner_name`, `partner_code`, `logo`, `base_fee`, `free_shipping_threshold`, `fee_per_km`, `description`, `is_active`, `display_order`, `created_at`) VALUES
(1, 'GHN - Giao HÃ ng Nhanh', 'GHN', NULL, 10000.00, 100000.00, 3000.00, 'Giao hÃ ng nhanh trÃªn toÃ n quá»‘c, uy tÃ­n vÃ  chuyÃªn nghiá»‡p', 1, 1, '2025-12-13 02:37:25'),
(2, 'GHTK - Giao HÃ ng Tiáº¿t Kiá»‡m', 'GHTK', NULL, 25000.00, 400000.00, 2500.00, 'Dá»‹ch vá»¥ giao hÃ ng tiáº¿t kiá»‡m, giÃ¡ ráº» nháº¥t thá»‹ trÆ°á»ng', 1, 2, '2025-12-13 02:37:25'),
(3, 'J&T Express', 'JNT', NULL, 28000.00, 450000.00, 2800.00, 'Dá»‹ch vá»¥ chuyá»ƒn phÃ¡t nhanh quá»‘c táº¿', 1, 3, '2025-12-13 02:37:25'),
(4, 'Viettel Post', 'VTP', NULL, 32000.00, 550000.00, 3200.00, 'Dá»‹ch vá»¥ bÆ°u chÃ­nh viá»…n thÃ´ng cá»§a Viettel', 1, 4, '2025-12-13 02:37:25'),
(5, 'VNPost', 'VNP', NULL, 27000.00, 400000.00, 2700.00, 'BÆ°u Ä‘iá»‡n Viá»‡t Nam - uy tÃ­n lÃ¢u nÄƒm', 1, 5, '2025-12-13 02:37:25'),
(6, 'Lala Move', 'LALA', NULL, 35000.00, 600000.00, 3500.00, 'Giao hÃ ng nhanh trong ngÃ y táº¡i cÃ¡c thÃ nh phá»‘ lá»›n', 1, 6, '2025-12-13 02:37:25'),
(7, 'Ahamove', 'AHA', NULL, 40000.00, 0.00, 4000.00, 'Giao hÃ ng siÃªu tá»‘c trong 2 giá»', 1, 7, '2025-12-13 02:37:25');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `shop_reviews`
--

CREATE TABLE `shop_reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `comment` text NOT NULL,
  `helpful_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('approved','hidden') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `shop_reviews`
--

INSERT INTO `shop_reviews` (`id`, `user_id`, `rating`, `title`, `comment`, `helpful_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'Shop uy tÃ­n', 'iuy', 0, 'approved', '2025-12-22 18:27:34', '2025-12-22 18:27:34');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(50) DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Shop Truyá»‡n Tranh', 'text', '2025-12-13 01:51:50', '2025-12-13 01:51:50'),
(2, 'site_description', 'Cá»­a hÃ ng truyá»‡n tranh uy tÃ­n sá»‘ 1 Viá»‡t Nam', 'text', '2025-12-13 01:51:50', '2025-12-13 01:51:50'),
(3, 'site_keywords', 'truyá»‡n tranh, manga, comic, sÃ¡ch', 'text', '2025-12-13 01:51:50', '2025-12-13 01:51:50'),
(4, 'contact_email', 'tieubaoboi532000@gmail.com', 'text', '2025-12-13 01:51:50', '2025-12-13 03:00:19'),
(5, 'contact_phone', '0888941220', 'text', '2025-12-13 01:51:50', '2025-12-13 03:00:19'),
(6, 'contact_address', 'Thuáº­n An, BÃ¬nh DÆ°Æ¡ng', 'text', '2025-12-13 01:51:50', '2025-12-13 03:00:19'),
(7, 'facebook_url', 'https://www.facebook.com/hungng.0505', 'text', '2025-12-13 01:51:50', '2025-12-13 03:05:48'),
(8, 'instagram_url', 'https://www.instagram.com/mieowem?igsh=MTR6OGJyajl3ZHI2Nw==', 'text', '2025-12-13 01:51:50', '2025-12-13 03:05:59'),
(9, 'youtube_url', 'https://youtube.com/@mieow98?si=BHCeHHmz9Y9JANQO', 'text', '2025-12-13 01:51:50', '2025-12-13 03:06:06'),
(10, 'tiktok_url', 'https://www.tiktok.com/@nhumi99z?_r=1&_t=ZS-92B0jb2421g', 'text', '2025-12-13 02:58:08', '2025-12-13 03:06:15'),
(11, 'shipping_fee', '50000', 'number', '2025-12-13 01:51:50', '2025-12-13 03:05:09'),
(12, 'free_shipping_threshold', '200000', 'number', '2025-12-13 01:51:50', '2025-12-13 03:05:05'),
(14, 'enable_cart', '1', 'boolean', '2025-12-13 01:51:50', '2025-12-13 03:04:57'),
(15, 'maintenance_mode', '0', 'boolean', '2025-12-13 01:51:50', '2025-12-13 03:04:46'),
(17, 'contact_hotline', '1900 0880', 'text', '2025-12-13 04:02:55', '2025-12-13 04:07:59'),
(18, 'contact_mobile', '0888941220', 'text', '2025-12-13 04:02:55', '2025-12-13 04:07:53'),
(19, 'contact_email_secondary', 'mieowshop@outlook.com.vn', 'text', '2025-12-13 04:02:55', '2025-12-13 04:08:18'),
(20, 'working_hours_weekday', 'Thá»© 2 - Th? 6: 8:00 - 22:00', 'text', '2025-12-13 04:02:55', '2025-12-13 04:08:25'),
(21, 'working_hours_weekend', 'Thá»© 7 - CN: 9:00 - 21:00', 'text', '2025-12-13 04:02:55', '2025-12-13 04:08:31'),
(22, 'default_shipping_partner', 'VTP', 'text', '2025-12-13 07:10:30', '2025-12-18 06:16:52');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `link` varchar(200) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `slider`
--

INSERT INTO `slider` (`id`, `title`, `description`, `image`, `link`, `display_order`, `status`, `created_at`) VALUES
(5, 'KHUYáº¾N MÃƒI Äáº¶C BIá»†T ', 'Giáº£m giÃ¡ lÃªn Ä‘áº¿n 20% cho táº¥t cáº£ truyá»‡n tranh - Mua ngay káº»o lá»¡!', 'khaitruong.jpg', '?sale=1', 1, 'active', '2025-12-11 10:13:18'),
(6, 'TRUYá»†N Má»šI HOT NHáº¤T 2025', 'Bá»™ sÆ°u táº­p truyá»‡n má»›i cáº­p nháº­t hÃ ng tuáº§n - Äá»c ngay!', 'suutap.jpg', '?new=1', 2, 'active', '2025-12-11 10:13:18'),
(7, 'MANGA NHáº¬T Báº¢N CHÃNH HÃƒNG', 'HÃ ng nghÃ¬n Ä‘áº§u truyá»‡n Manga tá»« Nháº­t Báº£n - Cháº¥t lÆ°á»£ng cao!', 'manga.jpg', '?category=Manga', 3, 'active', '2025-12-11 10:13:18'),
(8, 'MANHWA HÃ€N QUá»C Äá»˜C QUYá»€N', 'Manhwa hot nháº¥t tá»« HÃ n Quá»‘c - Cáº­p nháº­t liÃªn tá»¥c!', 'manhwa.jpg', '?category=Manhwa', 4, 'active', '2025-12-11 10:13:18'),
(9, 'MANHUA HAY TRUNG QUá»C', NULL, 'manhua.jpg', NULL, 5, 'active', '2025-12-11 13:08:43'),
(10, 'HUYá»€N HUYá»„N', NULL, 'huyenhuyen.jpg', NULL, 6, 'active', '2025-12-11 13:15:10'),
(11, 'KHOA HUYá»„N', NULL, 'khoahuyen.jpg', NULL, 7, 'active', '2025-12-11 13:15:15'),
(12, 'VÃ•NG DU', NULL, 'vongdu.jpg', NULL, 8, 'active', '2025-12-11 13:15:19'),
(13, 'ÄÃ” THá»Š', NULL, 'dothi.jpg', NULL, 9, 'active', '2025-12-11 13:18:04'),
(14, 'DÃƒ Sá»¬', NULL, 'dasu.jpg', NULL, 10, 'active', '2025-12-11 13:18:16'),
(15, 'Ká»² áº¢O', NULL, 'kyao.jpg', NULL, 11, 'active', '2025-12-11 13:23:15'),
(16, 'LIGHT NOVEL', NULL, 'light.jpg', NULL, 12, 'active', '2025-12-11 13:24:04'),
(17, 'HENTAI 18+', NULL, '18+.jpg', NULL, 13, 'active', '2025-12-11 13:24:30');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `status` enum('active','inactive') DEFAULT 'active',
  `ban` tinyint(1) DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `avatar`, `role`, `status`, `ban`, `remember_token`, `reset_token`, `reset_token_expires`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admin@mieowshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', NULL, NULL, 'avatar_1_1766497393.jpg', 'admin', 'active', 0, '318b507dee937ec3019d8a930d55ac86c4ee03fc4e4569f45f22accc1b2299f5', NULL, NULL, '2025-12-11 07:57:36', '2025-12-23 13:43:13', '2025-12-23 20:42:40'),
(2, 'emby', 'EmMieow050325mm@outlook.com.vn', '$2y$10$s6Wr1.r0R7xHVqticSs7zueMjhzfXsYyWfRC/PT9qgvUot6FWk0T.', NULL, NULL, NULL, NULL, 'customer', 'active', 0, '459e08f74b4688fc58c5383c93d2c27caefcb757416901f5118a89231d494e42', NULL, NULL, '2025-12-11 09:27:54', '2025-12-16 07:57:53', '2025-12-11 16:28:33'),
(3, 'local', 'tieubaoboi532001@gmail.com', '$2y$10$BMvHN9aNrAyCt.aJwk6FCeMDc3OsFQ1PqnmGU3ISXbFgtyhi0MXQS', NULL, NULL, NULL, NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-11 09:58:13', NULL, NULL),
(4, 'user1', 'user1@example.com', '$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguy?n Van A', '0987654321', 'TP. HCM', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:16:49', NULL, NULL),
(5, 'user2', 'user2@example.com', '$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tr?n Th? B', '0912345678', 'Ã°Ã“ N?ng', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:16:49', NULL, NULL),
(7, 'test1', 'test1@test.com', '$2y$10$ROc21fa.47GfMINGW6I1LuJNHSZFro0shzKAvE.aPVDZQ6aNr9naK', 'Test User 1', '0909123456', 'Cáº§n ThÆ¡', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:17:35', '2025-12-19 08:32:09', '2025-12-19 15:32:09'),
(8, 'test2', 'test2@test.com', '$2y$10$ROc21fa.47GfMINGW6I1LuJNHSZFro0shzKAvE.aPVDZQ6aNr9naK', 'Test User 2', '0909987654', 'Háº£i PhÃ²ng', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:17:35', '2025-12-19 09:40:17', '2025-12-19 16:40:17'),
(9, 'admin1', '2@gmail.com', '$2y$10$LWDsR3JCffKIBNiA2S9lF.HvwhvptpQUYig8U1cutAxoupT/uoa.q', NULL, NULL, NULL, NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-22 12:18:52', NULL, NULL),
(10, 'mieowtest', 'mieow@gmail.com', '$2y$10$3X1It4I/qjlh3bmzBW4qbeAboBs9LtxFrxL0CWi3TkLhxJHSWVlnq', NULL, NULL, NULL, 'avatar_10_1766407010.png', 'customer', 'active', 0, NULL, 'b359f26c9fcf76b219140400a90bb3b1bfe2a9dc9470dc51e5030031cff94f2f', '2025-12-22 20:26:12', '2025-12-22 12:21:11', '2025-12-22 12:36:50', '2025-12-22 19:36:35');

-- --------------------------------------------------------

--
-- Cáº¥u trÃºc báº£ng cho báº£ng `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Äang Ä‘á»• dá»¯ liá»‡u cho báº£ng `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(6, 1, 6, '2025-12-23 17:01:34'),
(7, 1, 1, '2025-12-23 17:02:03'),
(9, 1, 11, '2025-12-23 18:08:06');

--
-- Chá»‰ má»¥c cho cÃ¡c báº£ng Ä‘Ã£ Ä‘á»•
--

--
-- Chá»‰ má»¥c cho báº£ng `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chá»‰ má»¥c cho báº£ng `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Chá»‰ má»¥c cho báº£ng `book_reviews`
--
ALTER TABLE `book_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_book_user` (`book_id`,`user_id`),
  ADD KEY `idx_book` (`book_id`),
  ADD KEY `idx_status` (`status`);

--
-- Chá»‰ má»¥c cho báº£ng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_product` (`product_id`),
  ADD KEY `idx_created` (`created_at`);

--
--

--
--

--
-- Chá»‰ má»¥c cho báº£ng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD KEY `MaDonHang` (`MaDonHang`),
  ADD KEY `MaSach` (`MaSach`);

--
-- Chá»‰ má»¥c cho báº£ng `chude`
--
ALTER TABLE `chude`
  ADD PRIMARY KEY (`MaCD`);

--
-- Chá»‰ má»¥c cho báº£ng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `idx_donhang_userid` (`user_id`),
  ADD KEY `idx_donhang_trangthai` (`TrangThai`);

--
-- Chá»‰ má»¥c cho báº£ng `popup_announcements`
--
ALTER TABLE `popup_announcements`
  ADD PRIMARY KEY (`id`);

--
-- Chá»‰ má»¥c cho báº£ng `popup_offers`
--
ALTER TABLE `popup_offers`
  ADD PRIMARY KEY (`id`);

--
-- Chá»‰ má»¥c cho báº£ng `sach`
--
ALTER TABLE `sach`
  ADD PRIMARY KEY (`MaSach`),
  ADD KEY `MaCD` (`MaCD`),
  ADD KEY `MaNXB` (`MaNXB`),
  ADD KEY `idx_sach_soluong` (`SoLuong`),
  ADD KEY `idx_sach_ngaycapnhat` (`NgayCapNhat`),
  ADD KEY `idx_sach_soluongban` (`SoLuongBan`),
  ADD KEY `idx_sach_ismoi` (`IsMoi`),
  ADD KEY `idx_sach_ishot` (`IsHot`),
  ADD KEY `idx_sach_isgiamgia` (`IsGiamGia`);

--
-- Chá»‰ má»¥c cho báº£ng `shipping_partners`
--
ALTER TABLE `shipping_partners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partner_code` (`partner_code`);

--
-- Chá»‰ má»¥c cho báº£ng `shop_reviews`
--
ALTER TABLE `shop_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_shop_user` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Chá»‰ má»¥c cho báº£ng `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Chá»‰ má»¥c cho báº£ng `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Chá»‰ má»¥c cho báº£ng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chá»‰ má»¥c cho báº£ng `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- AUTO_INCREMENT cho cÃ¡c báº£ng Ä‘Ã£ Ä‘á»•
--

--
-- AUTO_INCREMENT cho báº£ng `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho báº£ng `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho báº£ng `book_reviews`
--
ALTER TABLE `book_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho báº£ng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
--

--
--

--
-- AUTO_INCREMENT cho báº£ng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `MaChiTiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho báº£ng `chude`
--
ALTER TABLE `chude`
  MODIFY `MaCD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho báº£ng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho báº£ng `popup_announcements`
--
ALTER TABLE `popup_announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho báº£ng `popup_offers`
--
ALTER TABLE `popup_offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho báº£ng `sach`
--
ALTER TABLE `sach`
  MODIFY `MaSach` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho báº£ng `shipping_partners`
--
ALTER TABLE `shipping_partners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho báº£ng `shop_reviews`
--
ALTER TABLE `shop_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho báº£ng `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho báº£ng `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho báº£ng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho báº£ng `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- CÃ¡c rÃ ng buá»™c cho cÃ¡c báº£ng Ä‘Ã£ Ä‘á»•
--

--
-- CÃ¡c rÃ ng buá»™c cho báº£ng `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- CÃ¡c rÃ ng buá»™c cho báº£ng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_product_fk` FOREIGN KEY (`product_id`) REFERENCES `sach` (`MaSach`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
--
COMMIT;

-- --------------------------------------------------------
--
-- Cáº¥u trÃºc báº£ng cho báº£ng `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) DEFAULT 0.00,
  `max_uses` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_code` (`code`),
  KEY `idx_active` (`is_active`),
  KEY `idx_date` (`start_date`,`end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
--
-- Cáº¥u trÃºc báº£ng cho báº£ng `voucher_usage`
--

CREATE TABLE `voucher_usage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `voucher_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_voucher` (`voucher_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_order` (`order_id`),
  CONSTRAINT `voucher_usage_voucher_fk` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_usage_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_usage_order_fk` FOREIGN KEY (`order_id`) REFERENCES `donhang` (`MaDonHang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;