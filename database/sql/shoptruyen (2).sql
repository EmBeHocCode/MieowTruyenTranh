-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 25, 2025 lúc 03:02 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shoptruyen`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `addresses`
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
-- Đang đổ dữ liệu cho bảng `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `full_name`, `phone`, `address_line`, `ward`, `district`, `city`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 10, 'Nguyễn Lâm Hùng', '0888941220', 'Đường B2', 'Thuận Giao', 'Thuận An', 'Bình Dương', 1, '2025-12-22 12:33:52', '2025-12-22 12:33:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `book_reviews`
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
-- Đang đổ dữ liệu cho bảng `book_reviews`
--

INSERT INTO `book_reviews` (`id`, `book_id`, `user_id`, `rating`, `title`, `comment`, `helpful_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 5, 'Đánh giá', 'truyện hay, shop uy tín', 1, 'approved', '2025-12-22 18:25:12', '2025-12-22 18:27:04'),
(2, 3, 1, 5, 'Đánh giá', 'Sách quá rẻ quá hay ạ', 0, 'approved', '2025-12-22 18:33:59', '2025-12-22 18:33:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID người dùng',
  `product_id` int(11) NOT NULL COMMENT 'ID sản phẩm (MaSach)',
  `quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Số lượng',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Ngày thêm vào giỏ',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Ngày cập nhật'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Giỏ hàng (lưu database thay vì session)';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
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
-- Đang đổ dữ liệu cho bảng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`MaChiTiet`, `MaDonHang`, `MaSach`, `TenSach`, `SoLuong`, `DonGia`, `ThanhTien`) VALUES
(2, 2, 3, '[18+]Góa Phụ Đồng Trinh', 1, 140000.00, 140000.00),
(3, 3, 3, '[18+]Góa Phụ Đồng Trinh', 1, 263200.00, 263200.00),
(4, 4, 4, '[18+] Nàng Hầu Gái Bị Đánh Đập Của Gia Tộc Bá Tước Calley', 1, 168000.00, 168000.00),
(5, 4, 5, '[18+] Ngắm bắn vì tình yêu', 1, 263200.00, 263200.00),
(6, 5, 6, 'Chế Bá Dị Giới, Bắt Đầu Từ Một Con Rắn', 1, 140000.00, 140000.00),
(7, 5, 8, 'Cực Hàn Tận Thế Bắt Đầu Một Viên Mặt Trời Nhỏ', 1, 333000.00, 333000.00),
(8, 6, 11, 'Mạt Thế Giáng Lâm Ta Lựa Chọn Làm Kẻ Ác', 1, 234000.00, 234000.00),
(9, 7, 8, 'Cực Hàn Tận Thế Bắt Đầu Một Viên Mặt Trời Nhỏ', 1, 333000.00, 333000.00),
(10, 8, 8, 'Cực Hàn Tận Thế Bắt Đầu Một Viên Mặt Trời Nhỏ', 1, 333000.00, 333000.00),
(11, 9, 10, 'Thôn Phệ Tinh Không Chi Bầy Trùng Chúa Tể', 1, 560000.00, 560000.00),
(12, 10, 8, 'Cực Hàn Tận Thế Bắt Đầu Một Viên Mặt Trời Nhỏ', 1, 333000.00, 333000.00),
(13, 10, 5, '[18+] Ngắm bắn vì tình yêu', 1, 263200.00, 263200.00),
(14, 10, 7, 'Bắc Phái Trộm Mộ Bút Ký', 1, 178500.00, 178500.00),
(15, 10, 2, '1854', 1, 120000.00, 120000.00),
(16, 10, 1, 'Bánh Xe Vận Mệnh Tại Hogwarts', 1, 200000.00, 200000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chude`
--

CREATE TABLE `chude` (
  `MaCD` int(11) NOT NULL,
  `TenChuDe` varchar(50) NOT NULL,
  `Icon` varchar(50) DEFAULT 'fas fa-book'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chude`
--

INSERT INTO `chude` (`MaCD`, `TenChuDe`, `Icon`) VALUES
(1, 'Manga', 'fas fa-book'),
(2, 'Manhwa', 'fas fa-bookmark'),
(3, 'Manhua', 'fas fa-dragon'),
(5, 'Huyền Huyễn', 'fas fa-magic'),
(6, 'Khoa Huyễn', 'fas fa-atom'),
(7, 'Võng Du', 'fas fa-gamepad'),
(8, 'Đô Thị', 'fas fa-city'),
(9, 'Dã Sử', 'fas fa-crown'),
(10, 'Huyền Nghi', 'fas fa-question'),
(11, 'Kỳ Ảo', 'fas fa-star'),
(12, 'Light Novel', 'fas fa-book-open'),
(13, 'Đồng Nhân', 'fas fa-book'),
(14, 'Hentai 18+', 'fas fa-ban');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `discount_coupons`
--

CREATE TABLE `discount_coupons` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `coupon_type` enum('product','shipping') NOT NULL DEFAULT 'product',
  `discount_type` enum('fixed','percentage') NOT NULL DEFAULT 'fixed',
  `discount_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_order_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_items` int(11) NOT NULL DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `discount_coupons`
--

INSERT INTO `discount_coupons` (`id`, `title`, `coupon_type`, `discount_type`, `discount_value`, `min_order_value`, `min_items`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'GIAMGIA', 'product', 'fixed', 20.00, 200000.00, 1, '2025-12-24 11:28:00', '2026-01-01 11:28:00', 1, '2025-12-24 04:28:59', '2025-12-24 04:28:59'),
(2, 'UUDAI', 'product', 'fixed', 50000.00, 500000.00, 1, '2025-12-24 11:44:00', '2026-01-01 11:44:00', 1, '2025-12-24 04:44:43', '2025-12-24 04:44:43'),
(3, 'GIAMGIASAU', 'product', 'percentage', 60.00, 1500000.00, 1, '2025-12-24 11:45:00', '2026-01-24 11:46:00', 1, '2025-12-24 04:46:14', '2025-12-24 04:46:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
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
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`MaDonHang`, `user_id`, `TenNguoiNhan`, `Email`, `SoDienThoai`, `DiaChi`, `GhiChu`, `TongTien`, `PhuongThucThanhToan`, `TrangThai`, `NgayDat`, `NgayCapNhat`) VALUES
(1, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'dđ', 'dd', 66000.00, 'online', 'cancelled', '2025-12-11 18:24:53', '2025-12-22 18:20:22'),
(2, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'Đường B2', 'giao nhanh nha', 172000.00, 'COD', 'completed', '2025-12-22 12:44:18', '2025-12-22 18:05:25'),
(3, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'Đường B2', '', 295200.00, 'COD', 'completed', '2025-12-22 18:18:15', '2025-12-22 18:18:38'),
(4, 1, 'Administrator', 'admin@mieowshop.com', '0888941220', 'Đường B2', '', 463200.00, 'COD', 'completed', '2025-12-22 18:34:14', '2025-12-22 18:35:08'),
(5, 1, 'Administrator', 'tieubaoboi532005@gmail.com', '0888941220', 'Duc Lieu, Bu Dang, Binh Phuoc', 'Ship nhanh giúp em nhé', 505000.00, 'online', 'completed', '2025-12-23 18:30:07', '2025-12-23 18:31:02'),
(6, 1, 'Administrator', 'tieubaoboi532005@gmail.com', '0888941220', 'Duc Lieu, Bu Dang, Binh Phuoc', 'huhu | Voucher: SHOPMTT08S', 242600.00, 'online', 'completed', '2025-12-23 19:17:53', '2025-12-23 19:58:56'),
(7, 1, 'N', 'tieubaoboi532005@gmail.com', '0886941220', 'Duc Lieu, Bu Dang, Binh Phuoc', 'dd | Voucher: SHOPMUIPSZ', 265100.00, 'online', 'completed', '2025-12-23 19:57:35', '2025-12-23 19:58:52'),
(8, 1, 'Administrator', 'admin@mieowshop.com', '0886941220', 'Duc Lieu, Bu Dang, Binh Phuoc', '', 365000.00, 'COD', 'pending', '2025-12-23 20:13:01', '2025-12-23 20:13:01'),
(9, 1, 'Administrator', 'tieubaoboi532005@gmail.com', '0886941220', 'Duc Lieu, Bu Dang, Binh Phuoc', '| Voucher: SHOPMUIPSZ', 392000.00, 'online', 'pending', '2025-12-23 20:37:19', '2025-12-23 20:37:19'),
(10, 1, 'Mieow', 'tieubaoboi532005@gmail.com', '0886941220', 'Duc Lieu, Bu Dang, Binh Phuoc', 'ddd', 1094700.00, 'online', 'pending', '2025-12-24 01:48:31', '2025-12-24 01:48:31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `popup_announcements`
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
-- Đang đổ dữ liệu cho bảng `popup_announcements`
--

INSERT INTO `popup_announcements` (`id`, `title`, `subtitle`, `icon`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Chào mừng bạn đến với MieowShop', 'Khuyến mãi đặc biệt dành cho bạn!', 'fas fa-gift', 1, 1, '2025-12-13 09:16:11', '2025-12-13 09:16:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `popup_offers`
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
-- Đang đổ dữ liệu cho bảng `popup_offers`
--

INSERT INTO `popup_offers` (`id`, `icon`, `text`, `highlight`, `is_special`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'fas fa-star', 'Khách hàng mới: Giảm ngay ', '10% cho đơn đầu', 0, 1, 1, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(2, 'fas fa-fire', 'Đơn hàng từ 500k: Giảm thêm ', '5%', 0, 1, 2, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(3, 'fas fa-crown', 'Mua 3 tặng 1: Áp dụng cho ', 'các bộ truyện Hot', 0, 1, 3, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(4, 'fas fa-gem', 'Combo tiết kiệm: Mua 5 cuốn chỉ từ ', '199k', 1, 1, 4, '2025-12-13 09:16:11', '2025-12-13 09:16:11'),
(5, 'fas fa-bolt', 'ĐẶC BIỆT: Freeship toàn quốc cho ', 'đơn từ 300k!!!', 1, 1, 5, '2025-12-13 09:16:11', '2025-12-13 09:16:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sach`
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
-- Đang đổ dữ liệu cho bảng `sach`
--

INSERT INTO `sach` (`MaSach`, `TenSach`, `TacGia`, `MoTa`, `GioiThieu`, `AnhBia`, `NgayCapNhat`, `SoLuongBan`, `SoLuong`, `GiaBan`, `MaCD`, `MaNXB`, `NgayThem`, `IsMoi`, `IsGiamGia`, `PhanTramGiam`, `IsHot`, `IsNoiBat`) VALUES
(1, 'Bánh Xe Vận Mệnh Tại Hogwarts', 'Nhất mộng', 'Ta trông thấy... một bóng mạo danh. Vận may chứng kiến kẻ giả dối ấy, nhưng nụ cười của hắn chỉ gieo rắc tai ương xuống tận Canh Mệnh của người đời. Một Quái Vật, mắt thấu suốt đất trời, trỗi dậy. Bao linh hồn lạc lối, bao kiếp người chưa từng được yên ổn, giờ đây cuộn xoáy trong nỗi kinh hoàng vô tận.', 'Ta trông thấy... một bóng mạo danh. Vận may chứng kiến kẻ giả dối ấy, nhưng nụ cười của hắn chỉ gieo rắc tai ương xuống tận Canh Mệnh của người đời. Một Quái Vật, mắt thấu suốt đất trời, trỗi dậy. Bao linh hồn lạc lối, bao kiếp người chưa từng được yên ổn, giờ đây cuộn xoáy trong nỗi kinh hoàng vô tận.\r\n\r\nNăm thứ nhất – chàng trai trẻ phá tan Tử Xà nguy hiểm. Không chỉ cứu bạn, cứu trường, mà còn phá vỡ tà thuật, rửa sạch oan khiên. Năm thứ hai – chàng giải thoát kẻ bị giam cầm oan uổng, xóa sạch khúc quanh oan trái của quá khứ, mở toang cánh cổng ngục tù tăm tối.\r\n\r\nNhưng Vòng Quay Bí Ẩn nào có chịu ngừng nghỉ? Bánh răng Định Mệnh cứ quay... quay triền miên. Và giữa vòng xoáy lạc lối ấy, một cái tên hiện lên như một vết nứt trên vũ trụ: Tristan. Tristan – Kẻ Khởi Thủy? Hắn đứng đó, giữa mê cung định mệnh, mù mờ không thấy lối về.\r\n\r\nRồi Người trở lại. Không phải để chinh phục, mà để bảo vệ. Che chở bốn bề Hogwarts thân yêu, là thành trì cho bạn bè phù thủy gần xa. Dưới ánh sáng chói lòa của Chiếc Mũ Phân Loại cổ xưa, một sức mạnh thức tỉnh. Chính nơi đây, nơi sinh ra bao quái vật, sẽ là nơi chúng bị phá tan tành.\r\n\r\nHành lang ngàn năm chìm trong bóng tối bỗng rực sáng muôn phần. Bóng đêm ngàn năm như tan biến, lùi xa vào dĩ vãng xa xôi. Máu hòa lẫn lệ phép thuật, đầy rồi lại vơi. Tiếng chuông thiêng nơi Đại Sảnh v·út cao, vang vọng khắp chốn, một khúc ca ngợi chiến thắng hay một lời ai điếu?\r\n\r\nSong, trái tim kẻ ác chẳng hề nao núng. Thanh Kiếm Tương Lai, lạnh lùng và sắc bén, đã áp sát sau lưng người hùng. Vận may im lìm, như thể đã cạn kiệt. Và Bánh Xe Số Mệnh, với tiếng răng rắc kinh hoàng, chuyển mình lẫy lừng. Gang hòa thép chảy, một dòng định mệnh mới hình thành. Tristan, kẻ lạc lối, sẽ chứng kiến cảnh huy hoàng? Hay chính hắn là vật tế thần?\r\n\r\nVà trong đống tàn tích cuối cùng... Dưới ánh nhìn thờ ơ, lạnh lẽo của những thế giới đã tàn lụi tự bao giờ, Ta bước qua cánh cửa Hư Vô. Không còn gì nguyên vẹn. Chẳng còn gì toàn bích. Chỉ còn lại Ý Chí. Một ngọn lửa âm ỉ, lặng lẽ, cần mẫn vá víu từng mảnh ký ức rách nát, tơi tả.\r\n\r\nTrong im lặng mênh mông, trong làn sương mờ ảo, giữa giấc mộng lưng chừng chực tỉnh, Ta tái sinh. Không phải là kẻ đã ngã xuống. Mà là một bản thể khác, một hình hài mới, được tôi luyện, đúc kết từ ánh sáng cuối cùng, leo lét của Vận Mệnh.\r\n\r\nCâu chuyện ấy... chưa hề kết thúc. Nó chỉ vừa mới... bắt đầu lại.\r\n\r\nSybill Patricia Trelawney\r\nGhi trong cơn xuất thần, dưới vòm nhà Thiên Văn', 'Kỳ Ảo/Bánh Xe Vận Mệnh Tại Hogwarts/401.jpg', '2025-12-18 14:24:28', 1, 999, 250000.00, 11, NULL, '2025-12-18 14:24:28', 1, 1, 20, 1, 1),
(2, '1854', '1854', 'Mọi người cùng theo chân nhân vật chính, trở lại năm 1854, trước khi Pháp nổ súng xâm lược nước ta.', 'Truyện dã sử đầu tay, tất cả nhân vật sự kiện trong truyện hoàn toàn hư cấu, không phản ánh sự thật lịch sử. Nếu có trùng lặp, chỉ là vô tình, không cố ý.\r\n\r\nKhông đả động ai cũng như bất kỳ tổ chức cá nhân nào. Thế giới trong truyện toàn bộ là hư cấu.', 'Dã Sử/1854/16.jpg', '2025-12-18 14:26:23', 1, 999, 150000.00, 9, NULL, '2025-12-18 14:26:23', 1, 1, 20, 1, 1),
(3, '[18+]Góa Phụ Đồng Trinh', 'Luku', 'Chị gái mà tôi thầm yêu bấy lâu nay đã tự huấn luyện bản thân thành một kiệt tác của nhục dục', 'Câu chuyện kể về cô goá phụ damdang( nhưng còn trinh)\r\nvà cậu hàng xóm( kiêm cựu học sinh phụ đạo của cô goá phụ) may mắn', 'Hentai 18+/Góa Phụ Đồng Trinh/h01.jpg', '2025-12-18 15:32:29', 2, 998, 175000.00, 14, NULL, '2025-12-18 15:26:15', 1, 1, 20, 1, 1),
(4, '[18+] Nàng Hầu Gái Bị Đánh Đập Của Gia Tộc Bá Tước Calley', 'Moshiko', 'Sheila, \r\ncô hầu gái đã chăm sóc cho cô con gái út “rắc rối” Judith của gia tộc bá tước Calley nổi tiếng trong hơn 4 năm.', 'Sheila, \r\ncô hầu gái đã chăm sóc cho cô con gái út “rắc rối” Judith của gia tộc bá tước Calley nổi tiếng trong hơn 4 năm.\r\nMột ngày nọ, Cedric – Con trai cả và cũng là bá tước tương lai trở về, \r\nvà đề nghị với Sheila – Hầu gái phụ trách việc học của Judith, \r\ntrở thành “hầu gái chịu đánh roi”.“Thời hạn là ba tháng. \r\nLương hầu gái chịu đánh roi sẽ được trả riêng, tương đương với lương hầu gái bình thường”.\r\nNghe nói lương sẽ tăng gấp đôi, số tiền này chính là con số mà cô đang âm thầm giấu làm “mục tiêu”, \r\nnên cuối cùng cô đồng ý…“Dựa vào lò sưởi và kéo quần xuống”.\r\nSheila hoàn toàn không hay biết rằng cô đã rơi đúng vào bẫy mà anh ta giăng ra.', 'Hentai 18+/Nàng Hầu Gái Bị Đánh Đập Của Gia Tộc Bá Tước/h2.png', '2025-12-18 15:42:26', 1, 499, 210000.00, 14, NULL, '2025-12-18 15:31:25', 1, 1, 20, 1, 1),
(5, '[18+] Ngắm bắn vì tình yêu', 'Kujiro', 'Cuộc gặp đầu tiên với người được sắp đặt kết hôn.', 'Trái với mọi dự đoán, người mà Jung Yi Hyun đối mặt lại chính là diễn viên Seo An – Người cô đã yêu thích suốt 10 năm qua.\r\nAnh ấy thừa nhận mình chính là đối tượng xem mắt, và nói rằng anh cũng cần kết hôn rồi ly hôn, giống như cô.\r\nTrước lời đó, Yi Hyun đã đồng ý kết hôn.Người cô yêu nhất đời đang cần điều đó. \r\nCô lại có thể là người trao điều đó cho anh ấy, thì kết hôn hay ly hôn có là gì?\r\nDù đối tượng có là một tên ngốc nào đó, cô cũng đã định sẽ kết hôn và ly hôn rồi.\r\nVậy mà người đó lại chính là idol của cô? \r\nNếu không gọi là trúng số độc đắc thì là gì nữa?\r\n“Anh sẽ kết hôn với em chứ?”“…Anh sẽ kết hôn”“Còn ly hôn thì sao?”\r\n“Nếu em muốn…”Nếu người ấy muốn, thì dù có phải hái sao trên trời cô cũng sẽ cố. \r\nChỉ là ly hôn thôi sao? Mười lần cô cũng làm được.\r\nKể cả khi cô yêu anh nhiều hơn cả bây giờ và bị tình yêu nhấn chìm, cô vẫn sẽ giữ lời. \r\nCô sẽ ly hôn.\r\n“Anh sẽ đi đúng không, anh sẽ rời xa em đúng không…”\r\n“Không, anh sẽ không đi. Anh sẽ mãi mãi ở bên cạnh em, Yi Hyun”', 'Hentai 18+/Ngắm Bắn Vì Tình Yêu/h3.png', '2025-12-18 15:49:14', 2, 148, 329000.00, 14, NULL, '2025-12-18 15:49:14', 1, 1, 20, 1, 1),
(6, 'Chế Bá Dị Giới, Bắt Đầu Từ Một Con Rắn', 'Hồng Y Chu Tước', 'Tỉnh lại sau giấc ngủ, La Chân biến thành một con rắn!', 'Ký chủ thức tỉnh, thu hoạch được Thôn Phệ Tiến Hóa Hệ Thống.\r\n\r\nPhía trước phát hiện một con Bạch Long, có hay không thôn phệ? Phải!\r\n\r\nChúc mừng ngươi, thu hoạch được huyết mạch Long tộc, đồng thời tiến hóa thành Thượng Cổ hung thú Cửu Anh!\r\n\r\nLa Chân: Ta muốn ăn các ngươi, ta muốn trở thành Diệt Thế Đại Yêu!', 'Huyền Huyễn/Chế Bá Dị Giới, Bắt Đầu Từ Một Con Rắn/300.jpg', '2025-12-23 23:40:05', 1, 199, 200000.00, 5, NULL, '2025-12-23 23:37:52', 1, 1, 30, 1, 1),
(7, 'Bắc Phái Trộm Mộ Bút Ký', 'Vân Phong', '【Trộm mộ vi phạm, xin chớ lấy thân thử nghiệm 】【 trộm mộ + huyền nghi + Giám Bảo 】', 'Ta là một cái Đông Bắc Sơn Thôn tiểu tử nghèo, đầu thế kỷ hai mươi, vì trở nên nổi bật, ta gia nhập một cái phương bắc phái nhóm người trộm mộ.\r\n\r\nTừ nam đến bắc, giang hồ muôn màu, tam giáo cửu lưu, nhiều năm như vậy từ thiếu niên lăn lộn đến trung niên, tửu lượng tăng trưởng, phí hoài tháng năm, ta từng tiếp xúc qua rất nhiều kỳ nhân dị sự, các vị như có hứng thú, không ngại chuyển đến băng ghế nhỏ, nghe một chút, một vị trộm mộ giang hồ kiến thức.', 'Huyền Nghi/Bắc Phái Trộm Mộ Bút Ký/37.jpg', '2025-12-23 23:48:11', 1, 99, 210000.00, 10, NULL, '2025-12-23 23:48:11', 1, 1, 15, 1, 1),
(8, 'Cực Hàn Tận Thế Bắt Đầu Một Viên Mặt Trời Nhỏ', 'Đảo Huyền Vu Thiên Không Chi Kính', '【 Băng phong tận thế, không sống lại, không khổ đại cừu thâm, không hệ thống, ta chính là Thái Dương 】', 'Không biết hàn lưu từ vũ trụ mà đến, bao phủ lam tinh.\r\nToàn cầu tiến vào thời đại băng hà!\r\nChín mươi phần trăm nhân loại m·ất m·ạng, khi những người sống sót thật vất vả giải quyết vấn đề no ấm kéo dài hơi tàn,\r\nQuỷ dị băng tuyết lại làm cho n·gười c·hết khôi phục, động thực vật biến dị,\r\nTrong vòng một đêm, đủ loại băng sương quái vật ngang ngược, chó cắn áo rách.\r\nNhững người sống sót: Trời sập!\r\nDiệp Phùng Thời, một cái đương đại ngã ngửa sinh viên, thì biểu thị căn bản vốn không cần cân nhắc nhiều như vậy.\r\nNắm giữ một khỏa thể nội Thái Dương hắn chỉ cần tại cái này cực hàn tận thế thỏa thích hưởng thụ là được rồi.\r\nNgười khác không dám đỉnh giá lạnh, ta tùy ý ngang ngược;\r\nNgười khác không lấy được vật tư, ta tùy tiện cầm;\r\nNgười khác không đuổi kịp nữ thần, biết được đều hiểu.\r\nAi, vật tư quá nhiều, ba lô chứa không nổi làm sao bây giờ?\r\nĐơn giản, ta thức tỉnh cái không gian dị năng không được hay sao .\r\nThái Dương vốn là vô địch lộ, nhiều cái không gian nhiều con đường.\r\nCái gì, các ngươi hỏi ta băng sương quái vật xử lý như thế nào?\r\nVậy ta hỏi ngươi nhóm,\r\nBăng sương quái là có thể đỡ được ta một phát Thái Dương Chân Hoả,\r\nVẫn có thể khiêng ta một cái thứ nguyên trảm?\r\nNhững người sống sót: Sáu sáu sáu, muối đều không muối.\r\n...\r\nKhi những người sống sót còn tại cùng băng sương quái vật cảm xúc mạnh mẽ đối tuyến lúc,\r\nThật tình không biết, có được “Hoa viên ” Diệp Phùng Thời đã đem ánh mắt nhìn về phía cực hàn căn nguyên......', 'Khoa Huyễn/Cực Hàn Tận Thế Bắt Đầu Một Viên Mặt Trời Nhỏ/304.jpg', '2025-12-23 23:53:35', 4, 31, 370000.00, 6, NULL, '2025-12-23 23:52:24', 0, 1, 10, 1, 1),
(9, 'Mushoku Tensei - Isekai Ittara Honki Dasu (Thất Nghiệp Chuyển Sinh)', 'Rifujin na Magonote', 'Một otaku vô công rồi nghề 34 tuổi bị đuổi ra khỏi nhà bởi chính gia đình của mình.', 'Nhận ra cuộc đời của bản thân đã lâm vào ngõ cụt cũng như là sự rác rưởi, vô dụng của bản thân; anh ta ước rằng phải chi bản thân khi xưa vượt qua được giai đoạn đen tối của cuộc đời thì bây giờ có lẽ mọi chuyện đã khác. Đúng vào khoảnh khắc hối tiếc đó, anh thấy 1 chiếc xe tải chạy với vận tốc lớn đang lao đến 3 học sinh trung học gần đó. Gom tất cả sức lực còn lại, anh ta cứu được 3 học sinh kia tuy nhiên lại phải bỏ mạng của chính bản thân mình dưới bánh chiếc xe tải đó. Khi mở mắt ra, anh nhận ra rằng mình đã được đầu thai ở thế giới của gươm giáo và phép thuật song hành tồn tại dưới cái tên Rudeus Greyrat. Dưới hình hài mới ở một thế giới mới, Rudeus tự khẳng định với bản thân \" Lần này mình sẽ thực sự sống đến tận cùng cuộc sống này mà không hề tiếc nuối\". Và như thế, cuộc hành trình của anh bắt đầu.', 'Light Novel/Mushoku Tensei - Isekai Ittara Honki Dasu/44.jpg', '2025-12-23 23:59:09', 0, 100, 245000.00, 12, NULL, '2025-12-23 23:59:09', 0, 0, 0, 0, 1),
(10, 'Thôn Phệ Tinh Không Chi Bầy Trùng Chúa Tể', 'Lộ Thượng Đích Lão Ngưu', 'Sách mới « Thôn Phệ Tinh Không chi linh hồn chúa tể », đã có trăm vạn chữ! Chấp chưởng Vạn Hồn phiên, thành lập Hồn Điện!', 'Xuyên qua tinh không, Tần Mục đạt được trùng tộc ấu trùng phân thân.\r\n\r\nChỉ cần phân tích quái thú gen, liền có thể ấp ra đây, cũng có thể hấp thu ưu tú gen vô hạn tiến hóa.\r\n\r\nBước vào hoang dã ấp trùng tổ, vì vô tận bầy trùng thôn phệ quái thú, vì thu hoạch quái thú gen, hoàn thành sinh mệnh tiến hóa.\r\n\r\nThôn phệ thập nhị đỉnh phong huyết mạch Tinh Không Cự Thú, vì Tinh Không Cự Thú thiên phú đồng thời nắm giữ thập đại cơ sở pháp tắc, vì mạnh nhất danh thiên tài bái sư Hỗn Độn thành chủ.\r\n\r\nTại Huyết Lạc Thế Giới hoàn thành thăng hoa, sáng tạo gen chi chủng, làm cho cả nhân loại tộc quần mở gen phi thăng!\r\n\r\nChiến đấu! Chiến đấu! Chiến đấu!\r\n\r\nChỉ cần không ngừng chiến đấu liền có thể hoàn thành tiến hóa, triệt để đả thông nhân loại tiến hóa con đường.\r\n\r\nNghiên cứu phát minh thực trang, sáng tạo không gian truyền thừa...\r\n\r\nThậm chí Thế Giới thụ, Cửu U chi hải thậm chí bát đại trời sinh thú thần và chờ, tất cả Nguyên Thủy Vũ Trụ cường đại nhất, sinh mệnh hết thảy phân tích, hóa thành bầy trùng một thành viên.\r\n\r\nDùng tuyệt đối lực lượng nghiền ép tất cả biển vũ trụ, nắm giữ tuyệt đối tiến hóa lực lượng, xông vào vô hạn đục nguyên không gian.\r\n\r\nChinh chiến vô hạn đục nguyên!\r\n\r\nps: Nhân vật chính trùng tộc không phải quê hương trùng tộc, nhân vật chính là bầy trùng tập thể ý thức\r\n\r\nNhiệt huyết', 'Đồng Nhân/Thôn Phệ Tinh Không Chi Bầy Trùng Chúa Tể/375.jpg', '2025-12-24 00:04:33', 1, 99, 560000.00, 13, NULL, '2025-12-24 00:04:33', 1, 0, 0, 1, 1),
(11, 'Mạt Thế Giáng Lâm Ta Lựa Chọn Làm Kẻ Ác', 'Soa Bất Đa Liễu', '【 Zombie 】【 không phải trùng sinh 】 【 nhẹ hệ thống 】 【 mạt thế sinh tồn 】 【 sát phạt quyết đoán 】 【 không thánh mẫu 】', 'Zombie Virus bộc phát, toàn cầu luân hãm. Văn minh Nhân loại sụp đổ, sống sót chính là khát vọng duy nhất!\r\n\r\nHỏi: Tại mạt thế làm thế nào mới có thể sống sót?\r\n\r\nĐáp: Đầu tiên muốn tàn nhẫn!', 'Đô Thị/Mạt Thế Giáng Lâm Ta Lựa Chọn Làm Kẻ Ác/102.jpg', '2025-12-24 00:06:50', 1, 69, 780000.00, 8, NULL, '2025-12-24 00:06:50', 0, 1, 70, 1, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shipping_partners`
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
-- Đang đổ dữ liệu cho bảng `shipping_partners`
--

INSERT INTO `shipping_partners` (`id`, `partner_name`, `partner_code`, `logo`, `base_fee`, `free_shipping_threshold`, `fee_per_km`, `description`, `is_active`, `display_order`, `created_at`) VALUES
(1, 'GHN - Giao Hàng Nhanh', 'GHN', NULL, 10000.00, 100000.00, 3000.00, 'Giao hàng nhanh trên toàn quốc, uy tín và chuyên nghiệp', 1, 1, '2025-12-13 02:37:25'),
(2, 'GHTK - Giao Hàng Tiết Kiệm', 'GHTK', NULL, 25000.00, 400000.00, 2500.00, 'Dịch vụ giao hàng tiết kiệm, giá rẻ nhất thị trường', 1, 2, '2025-12-13 02:37:25'),
(3, 'J&T Express', 'JNT', NULL, 28000.00, 450000.00, 2800.00, 'Dịch vụ chuyển phát nhanh quốc tế', 1, 3, '2025-12-13 02:37:25'),
(4, 'Viettel Post', 'VTP', NULL, 32000.00, 550000.00, 3200.00, 'Dịch vụ bưu chính viễn thông của Viettel', 1, 4, '2025-12-13 02:37:25'),
(5, 'VNPost', 'VNP', NULL, 27000.00, 400000.00, 2700.00, 'Bưu điện Việt Nam - uy tín lâu năm', 1, 5, '2025-12-13 02:37:25'),
(6, 'Lala Move', 'LALA', NULL, 35000.00, 600000.00, 3500.00, 'Giao hàng nhanh trong ngày tại các thành phố lớn', 1, 6, '2025-12-13 02:37:25'),
(7, 'Ahamove', 'AHA', NULL, 40000.00, 0.00, 4000.00, 'Giao hàng siêu tốc trong 2 giờ', 1, 7, '2025-12-13 02:37:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shop_reviews`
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
-- Đang đổ dữ liệu cho bảng `shop_reviews`
--

INSERT INTO `shop_reviews` (`id`, `user_id`, `rating`, `title`, `comment`, `helpful_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'Shop uy tín', 'iuy', 0, 'approved', '2025-12-22 18:27:34', '2025-12-22 18:27:34');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `site_settings`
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
-- Đang đổ dữ liệu cho bảng `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Shop Truyện Tranh', 'text', '2025-12-13 01:51:50', '2025-12-13 01:51:50'),
(2, 'site_description', 'Cửa hàng truyện tranh uy tín số 1 Việt Nam', 'text', '2025-12-13 01:51:50', '2025-12-13 01:51:50'),
(3, 'site_keywords', 'truyện tranh, manga, comic, sách', 'text', '2025-12-13 01:51:50', '2025-12-13 01:51:50'),
(4, 'contact_email', 'mieowshopsite@gmail.com', 'text', '2025-12-13 01:51:50', '2025-12-24 01:58:09'),
(5, 'contact_phone', '0888941220', 'text', '2025-12-13 01:51:50', '2025-12-13 03:00:19'),
(6, 'contact_address', 'Thuận An, Bình Dương', 'text', '2025-12-13 01:51:50', '2025-12-13 03:00:19'),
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
(20, 'working_hours_weekday', 'Thứ 2 - Thứ 6: 8:00 - 22:00', 'text', '2025-12-13 04:02:55', '2025-12-24 01:58:17'),
(21, 'working_hours_weekend', 'Thứ 7 - CN: 9:00 - 21:00', 'text', '2025-12-13 04:02:55', '2025-12-13 04:08:31'),
(22, 'default_shipping_partner', 'VTP', 'text', '2025-12-13 07:10:30', '2025-12-18 06:16:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `slider`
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
-- Đang đổ dữ liệu cho bảng `slider`
--

INSERT INTO `slider` (`id`, `title`, `description`, `image`, `link`, `display_order`, `status`, `created_at`) VALUES
(5, 'KHUYẾN MÃI ĐẶC BIỆT ', 'Giảm giá lên đến 20% cho tất cả truyện tranh - Mua ngay kẻo lỡ!', 'khaitruong.jpg', '?sale=1', 1, 'active', '2025-12-11 10:13:18'),
(6, 'TRUYỆN MỚI HOT NHẤT 2025', 'Bộ sưu tập truyện mới cập nhật hàng tuần - Đọc ngay!', 'suutap.jpg', '?new=1', 2, 'active', '2025-12-11 10:13:18'),
(7, 'MANGA NHẬT BẢN CHÍNH HÃNG', 'Hàng nghìn đầu truyện Manga từ Nhật Bản - Chất lượng cao!', 'manga.jpg', '?category=Manga', 3, 'active', '2025-12-11 10:13:18'),
(8, 'MANHWA HÀN QUỐC ĐỘC QUYỀN', 'Manhwa hot nhất từ Hàn Quốc - Cập nhật liên tục!', 'manhwa.jpg', '?category=Manhwa', 4, 'active', '2025-12-11 10:13:18'),
(9, 'MANHUA HAY TRUNG QUỐC', NULL, 'manhua.jpg', NULL, 5, 'active', '2025-12-11 13:08:43'),
(10, 'HUYỀN HUYỄN', NULL, 'huyenhuyen.jpg', NULL, 6, 'active', '2025-12-11 13:15:10'),
(11, 'KHOA HUYỄN', NULL, 'khoahuyen.jpg', NULL, 7, 'active', '2025-12-11 13:15:15'),
(12, 'VÕNG DU', NULL, 'vongdu.jpg', NULL, 8, 'active', '2025-12-11 13:15:19'),
(13, 'ĐÔ THỊ', NULL, 'dothi.jpg', NULL, 9, 'active', '2025-12-11 13:18:04'),
(14, 'DÃ SỬ', NULL, 'dasu.jpg', NULL, 10, 'active', '2025-12-11 13:18:16'),
(15, 'KỲ ẢO', NULL, 'kyao.jpg', NULL, 11, 'active', '2025-12-11 13:23:15'),
(16, 'LIGHT NOVEL', NULL, 'light.jpg', NULL, 12, 'active', '2025-12-11 13:24:04'),
(17, 'HENTAI 18+', NULL, '18+.jpg', NULL, 13, 'active', '2025-12-11 13:24:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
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
  `role` enum('admin','staff','customer') DEFAULT 'customer',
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
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `avatar`, `role`, `status`, `ban`, `remember_token`, `reset_token`, `reset_token_expires`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admin@mieowshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', NULL, NULL, 'avatar_1_1766497393.jpg', 'admin', 'active', 0, '318b507dee937ec3019d8a930d55ac86c4ee03fc4e4569f45f22accc1b2299f5', NULL, NULL, '2025-12-11 07:57:36', '2025-12-24 15:44:10', '2025-12-24 22:44:10'),
(2, 'emby', 'EmMieow050325mm@outlook.com.vn', '$2y$10$s6Wr1.r0R7xHVqticSs7zueMjhzfXsYyWfRC/PT9qgvUot6FWk0T.', NULL, NULL, NULL, NULL, 'customer', 'active', 0, '459e08f74b4688fc58c5383c93d2c27caefcb757416901f5118a89231d494e42', NULL, NULL, '2025-12-11 09:27:54', '2025-12-16 07:57:53', '2025-12-11 16:28:33'),
(3, 'local', 'tieubaoboi532001@gmail.com', '$2y$10$BMvHN9aNrAyCt.aJwk6FCeMDc3OsFQ1PqnmGU3ISXbFgtyhi0MXQS', NULL, NULL, NULL, NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-11 09:58:13', NULL, NULL),
(4, 'user1', 'user1@example.com', '$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguy?n Van A', '0987654321', 'TP. HCM', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:16:49', NULL, NULL),
(5, 'user2', 'user2@example.com', '$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tr?n Th? B', '0912345678', 'ðÓ N?ng', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:16:49', NULL, NULL),
(7, 'test1', 'test1@test.com', '$2y$10$ROc21fa.47GfMINGW6I1LuJNHSZFro0shzKAvE.aPVDZQ6aNr9naK', 'Test User 1', '0909123456', 'Cần Thơ', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:17:35', '2025-12-24 15:41:20', '2025-12-24 22:41:20'),
(8, 'test2', 'test2@test.com', '$2y$10$ROc21fa.47GfMINGW6I1LuJNHSZFro0shzKAvE.aPVDZQ6aNr9naK', 'Test User 2', '0909987654', 'Hải Phòng', NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-13 05:17:35', '2025-12-19 09:40:17', '2025-12-19 16:40:17'),
(9, 'admin1', '2@gmail.com', '$2y$10$LWDsR3JCffKIBNiA2S9lF.HvwhvptpQUYig8U1cutAxoupT/uoa.q', NULL, NULL, NULL, NULL, 'customer', 'active', 0, NULL, NULL, NULL, '2025-12-22 12:18:52', NULL, NULL),
(10, 'mieowtest', 'mieow@gmail.com', '$2y$10$3X1It4I/qjlh3bmzBW4qbeAboBs9LtxFrxL0CWi3TkLhxJHSWVlnq', NULL, NULL, NULL, 'avatar_10_1766407010.png', 'customer', 'active', 0, NULL, 'b359f26c9fcf76b219140400a90bb3b1bfe2a9dc9470dc51e5030031cff94f2f', '2025-12-22 20:26:12', '2025-12-22 12:21:11', '2025-12-22 12:36:50', '2025-12-22 19:36:35'),
(11, 'embeyeuu', 'hung@gmail.com', '$2y$10$Q7YoTynhXN.l1ZfUWKvsG.vdn4hWw2oMK0pokmt2LZlvUQRnZUdbS', '', '', NULL, 'avatar_11_1766573595.jpg', 'staff', 'active', 0, NULL, NULL, NULL, '2025-12-24 10:07:07', '2025-12-24 11:58:04', '2025-12-24 18:58:04');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_coupons`
--

CREATE TABLE `user_coupons` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `status` enum('unused','used','expired') NOT NULL DEFAULT 'unused',
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `user_coupons`
--

INSERT INTO `user_coupons` (`id`, `user_id`, `coupon_id`, `status`, `assigned_at`, `used_at`, `order_id`, `discount_amount`) VALUES
(1, 1, 1, 'unused', '2025-12-24 04:28:59', NULL, NULL, 0.00),
(2, 1, 2, 'unused', '2025-12-24 04:44:43', NULL, NULL, 0.00),
(3, 1, 3, 'unused', '2025-12-24 04:46:14', NULL, NULL, 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) DEFAULT 0.00,
  `max_uses` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `discount_type`, `discount_value`, `min_order_value`, `max_uses`, `used_count`, `start_date`, `end_date`, `is_active`, `created_at`) VALUES
(1, 'SHOPMTT08S', 'percentage', 10.00, 10000.00, 100, 1, '2025-12-24 02:03:00', '2026-02-25 01:00:00', 1, '2025-12-23 19:03:42'),
(2, 'SHOPMUIPSZ', 'percentage', 30.00, 200000.00, 100, 2, '2025-12-24 02:56:00', '2026-02-01 02:56:00', 1, '2025-12-23 19:56:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher_usage`
--

CREATE TABLE `voucher_usage` (
  `id` int(11) NOT NULL,
  `voucher_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `voucher_usage`
--

INSERT INTO `voucher_usage` (`id`, `voucher_id`, `user_id`, `order_id`, `discount_amount`, `used_at`) VALUES
(1, 1, 1, 6, 23400.00, '2025-12-23 19:17:53'),
(2, 2, 1, 7, 99900.00, '2025-12-23 19:57:35'),
(3, 2, 1, 9, 168000.00, '2025-12-23 20:37:19');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(6, 1, 6, '2025-12-23 17:01:34'),
(7, 1, 1, '2025-12-23 17:02:03'),
(9, 1, 11, '2025-12-23 18:08:06');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `book_reviews`
--
ALTER TABLE `book_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_book_user` (`book_id`,`user_id`),
  ADD KEY `idx_book` (`book_id`),
  ADD KEY `idx_status` (`status`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_product` (`product_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD KEY `MaDonHang` (`MaDonHang`),
  ADD KEY `MaSach` (`MaSach`);

--
-- Chỉ mục cho bảng `chude`
--
ALTER TABLE `chude`
  ADD PRIMARY KEY (`MaCD`);

--
-- Chỉ mục cho bảng `discount_coupons`
--
ALTER TABLE `discount_coupons`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `idx_donhang_userid` (`user_id`),
  ADD KEY `idx_donhang_trangthai` (`TrangThai`);

--
-- Chỉ mục cho bảng `popup_announcements`
--
ALTER TABLE `popup_announcements`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `popup_offers`
--
ALTER TABLE `popup_offers`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `sach`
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
-- Chỉ mục cho bảng `shipping_partners`
--
ALTER TABLE `shipping_partners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partner_code` (`partner_code`);

--
-- Chỉ mục cho bảng `shop_reviews`
--
ALTER TABLE `shop_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_shop_user` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Chỉ mục cho bảng `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Chỉ mục cho bảng `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `user_coupons`
--
ALTER TABLE `user_coupons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_coupon` (`coupon_id`),
  ADD KEY `idx_order` (`order_id`);

--
-- Chỉ mục cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_code` (`code`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_date` (`start_date`,`end_date`);

--
-- Chỉ mục cho bảng `voucher_usage`
--
ALTER TABLE `voucher_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_voucher` (`voucher_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_order` (`order_id`);

--
-- Chỉ mục cho bảng `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `book_reviews`
--
ALTER TABLE `book_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `MaChiTiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `chude`
--
ALTER TABLE `chude`
  MODIFY `MaCD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `discount_coupons`
--
ALTER TABLE `discount_coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `popup_announcements`
--
ALTER TABLE `popup_announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `popup_offers`
--
ALTER TABLE `popup_offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `sach`
--
ALTER TABLE `sach`
  MODIFY `MaSach` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `shipping_partners`
--
ALTER TABLE `shipping_partners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `shop_reviews`
--
ALTER TABLE `shop_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `user_coupons`
--
ALTER TABLE `user_coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `voucher_usage`
--
ALTER TABLE `voucher_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_product_fk` FOREIGN KEY (`product_id`) REFERENCES `sach` (`MaSach`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `user_coupons`
--
ALTER TABLE `user_coupons`
  ADD CONSTRAINT `user_coupons_coupon_fk` FOREIGN KEY (`coupon_id`) REFERENCES `discount_coupons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_coupons_order_fk` FOREIGN KEY (`order_id`) REFERENCES `donhang` (`MaDonHang`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_coupons_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `voucher_usage`
--
ALTER TABLE `voucher_usage`
  ADD CONSTRAINT `voucher_usage_order_fk` FOREIGN KEY (`order_id`) REFERENCES `donhang` (`MaDonHang`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_usage_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_usage_voucher_fk` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
