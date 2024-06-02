-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th6 01, 2024 lúc 06:28 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `cake`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `id_sp` int(11) NOT NULL,
  `soluong` int(11) NOT NULL,
  `id_Size` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`id`, `id_sp`, `soluong`, `id_Size`, `id_user`) VALUES
(28, 34, 1, 1, 8),
(29, 31, 10, 1, 8),
(38, 34, 1, 1, 9),
(46, 34, 1, 1, 6);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cthd`
--

CREATE TABLE `cthd` (
  `id_hd` int(11) NOT NULL,
  `id_sp` int(11) NOT NULL,
  `soluong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `cthd`
--

INSERT INTO `cthd` (`id_hd`, `id_sp`, `soluong`) VALUES
(53, 34, 2),
(54, 19, 17),
(54, 28, 9);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dondathang`
--

CREATE TABLE `dondathang` (
  `id` int(11) NOT NULL,
  `id_kh` int(11) NOT NULL,
  `Tongtien` varchar(100) NOT NULL,
  `Ngaydathang` datetime NOT NULL,
  `diachi` varchar(255) NOT NULL,
  `SDT` int(12) NOT NULL,
  `tinhtrang` varchar(100) NOT NULL,
  `hoten` varchar(666) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `dondathang`
--

INSERT INTO `dondathang` (`id`, `id_kh`, `Tongtien`, `Ngaydathang`, `diachi`, `SDT`, `tinhtrang`, `hoten`) VALUES
(53, 6, '200000', '2024-05-30 10:19:36', 'VietNam', 909989898, 'chờ duyệt', 'uu'),
(54, 6, '2600000', '2024-05-31 00:01:52', 'VietNam', 0, 'chờ duyệt', 'aa');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loai`
--

CREATE TABLE `loai` (
  `id` int(11) NOT NULL,
  `ten_loai` varchar(255) NOT NULL,
  `mota` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `loai`
--

INSERT INTO `loai` (`id`, `ten_loai`, `mota`) VALUES
(1, 'Bánh sinh nhật', 'banhsinhnhat'),
(2, 'Phụ kiện ', 'phukien');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhanxet`
--

CREATE TABLE `nhanxet` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_sp` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `title` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhanxet`
--

INSERT INTO `nhanxet` (`id`, `id_user`, `id_sp`, `rating`, `title`) VALUES
(1, 1, 1, 5, 'ok'),
(2, 1, 10, 5, 'gh'),
(3, 1, 8, 5, 'yu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `id` int(12) NOT NULL,
  `ten_sp` varchar(255) NOT NULL,
  `gia` bigint(255) NOT NULL,
  `anh` varchar(255) NOT NULL,
  `mota` varchar(255) NOT NULL,
  `trangthai` int(1) NOT NULL,
  `id_loai` int(11) NOT NULL,
  `luot_ban` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`id`, `ten_sp`, `gia`, `anh`, `mota`, `trangthai`, `id_loai`, `luot_ban`) VALUES
(1, 'bánh kem ok', 300000, 'banh1.png', 'Chiếc bánh kem hương vani ngọt ngào: Một lớp kem vani mịn màng bao bọc bên ngoài chiếc bánh kem này, tạo nên một hương vị thơm ngon và ngọt ngào. Khi cắn vào, vị kem vani êm dịu tràn ngập khẩu vị, kết hợp với độ ẩm và mềm mịn của bánh, tạo nên một trải ng', 0, 1, 100),
(6, 'Bánh kem', 1, 'banh2.png', 'Bánh kem hương dâu tây tươi mát: Với lớp kem tươi phủ trên bề mặt và những lát dâu tươi thơm ngon, chiếc bánh kem này mang đến hương vị tươi mát và hấp dẫn. Màu đỏ tươi sặc sỡ của dâu tươi tạo nên một cảm giác tươi mới và hứng thú khi nhìn vào bánh, và hư', 0, 1, 100),
(7, 'Bánh kem\r\n', 2, 'banh3.png', 'Bánh kem sô-cô-la đắng nồng: Với lớp phủ sô-cô-la ...', 0, 2, 100),
(8, 'Bánh kem', 4, 'banh5.png', 'Bánh trang trí hoạ tiết hoa văn tinh tế: Chiếc bánh này được phủ bởi những hoa văn tinh xảo và chi tiết, tạo nên một tác phẩm nghệ thuật trên bề mặt bánh. Hoa văn được thiết kế tỉ mỉ và tinh tế, tạo nên một trải nghiệm thị giác đẹp mắt và lôi cuốn. Mỗi bô', 0, 1, 122),
(9, 'Bánh kem', 5, 'banh5.png', 'Bánh trang trí hoạ tiết hoa văn nổi bật: Với những hoa văn sắc nét và màu sắc tươi sáng, chiếc bánh này thu hút mọi ánh nhìn. Hoa văn được làm nổi bật trên bề mặt bánh, tạo nên một hiệu ứng 3D và tạo độ sâu cho bánh. Màu sắc tươi sáng của hoa văn kết hợp ', 0, 1, 100),
(10, 'Bánh kem', 6, 'banh6.png', 'Bánh trang trí hoạ tiết hoa văn tinh tế và sang trọng: Chiếc bánh này mang đến một cảm giác sang trọng và thanh lịch. Hoa văn được thiết kế với những đường nét mềm mại và tinh tế, tạo ra một bức tranh hoa văn lộng lẫy trên bề mặt bánh. Màu sắc và sự kết h', 0, 1, 100),
(11, 'Bánh kem', 7, 'banh7.png', 'Bánh trang trí hoạ tiết hoa văn ngọt ngào: Với những hoa văn nhẹ nhàng và màu sắc pastel, chiếc bánh này mang đến một cảm giác ngọt ngào và dễ thương. Hoa văn được thiết kế với những đường cong mềm mại, tạo nên một không gian mộng mơ và đáng yêu trên bề m', 0, 1, 100),
(12, 'Bánh kem', 8, 'banh8.png', 'Bánh trang trí hoạ tiết hoa văn hiện đại: Chiếc bánh này mang đến một cái nhìn đương đại và sành điệu. Hoa văn được thiết kế với những đường nét sắc sảo và hình học, tạo nên một cảm giác hiện đại và phóng khoáng trên bề mặt bánh. Màu sắc táo bạo và sự kết', 0, 1, 100),
(13, 'Bánh kem', 9, 'banh9.png', '6. Bánh trang trí hoạ tiết hoa văn tinh tế và sang trọng: Chiếc bánh này mang đến một cảm giác sang trọng và thanh lịch. Hoa văn được thiết kế với những đường nét mềm mại và tinh tế, tạo ra một bức tranh hoa văn lộng lẫy trên bề mặt bánh. Màu sắc và sự kế', 0, 1, 100),
(14, 'Bánh kem', 10, 'banh10.png', '8. Bánh trang trí hoạ tiết hoa văn hiện đại: Chiếc bánh này mang đến một cái nhìn đương đại và sành điệu. Hoa văn được thiết kế với những đường nét sắc sảo và hình học, tạo nên một cảm giác hiện đại và phóng khoáng trên bề mặt bánh. Màu sắc táo bạo và sự ', 0, 1, 100),
(15, 'Bánh kem', 11, 'banh11.png', '4. Bánh trang trí hoạ tiết hoa văn tinh tế: Chiếc bánh này được phủ bởi những hoa văn tinh xảo và chi tiết, tạo nên một tác phẩm nghệ thuật trên bề mặt bánh. Hoa văn được thiết kế tỉ mỉ và tinh tế, tạo nên một trải nghiệm thị giác đẹp mắt và lôi cuốn. Mỗi', 0, 1, 100),
(16, 'Bánh kem', 12, 'banh12.png', '8. Bánh trang trí hoạ tiết hoa văn hiện đại: Chiếc bánh này mang đến một cái nhìn đương đại và sành điệu. Hoa văn được thiết kế với những đường nét sắc sảo và hình học, tạo nên một cảm giác hiện đại và phóng khoáng trên bề mặt bánh. Màu sắc táo bạo và sự ', 0, 1, 1000),
(17, 'Bánh kem', 13, 'banh13.png', '2. Bánh kem hương dâu tây tươi mát: Với lớp kem tươi phủ trên bề mặt và những lát dâu tươi thơm ngon, chiếc bánh kem này mang đến hương vị tươi mát và hấp dẫn. Màu đỏ tươi sặc sỡ của dâu tươi tạo nên một cảm giác tươi mới và hứng thú khi nhìn vào bánh, và', 0, 1, 100),
(18, 'Bánh kem', 100000, 'banh14.png', '4. Bánh trang trí hoạ tiết hoa văn tinh tế: Chiếc bánh này được phủ bởi những hoa văn tinh xảo và chi tiết, tạo nên một tác phẩm nghệ thuật trên bề mặt bánh. Hoa văn được thiết kế tỉ mỉ và tinh tế, tạo nên một trải nghiệm thị giác đẹp mắt và lôi cuốn. Mỗi', 0, 1, 100),
(19, 'Bánh kem', 100000, 'banh15.png', '3. Bánh kem sô-cô-la đắng nồng: Với lớp phủ sô-cô-la đắng bóng loáng, chiếc bánh kem này mang đến hương vị sô-cô-la đậm đà và nồng nàn. Vị đắng của sô-cô-la cùng với độ mềm mịn của kem tạo nên một trải nghiệm thưởng thức tinh tế và gợi cảm.', 0, 1, 100),
(20, 'Bánh kem', 100000, 'banh16.png', '4. Bánh trang trí hoạ tiết hoa văn tinh tế: Chiếc bánh này được phủ bởi những hoa văn tinh xảo và chi tiết, tạo nên một tác phẩm nghệ thuật trên bề mặt bánh. Hoa văn được thiết kế tỉ mỉ và tinh tế, tạo nên một trải nghiệm thị giác đẹp mắt và lôi cuốn. Mỗi', 0, 1, 100),
(21, 'Bánh kem', 100000, 'banh17.png', '5. Bánh trang trí hoạ tiết hoa văn nổi bật: Với những hoa văn sắc nét và màu sắc tươi sáng, chiếc bánh này thu hút mọi ánh nhìn. Hoa văn được làm nổi bật trên bề mặt bánh, tạo nên một hiệu ứng 3D và tạo độ sâu cho bánh. Màu sắc tươi sáng của hoa văn kết h', 0, 1, 100),
(22, 'Bánh kem', 100000, 'banh18.png', '8. Bánh trang trí hoạ tiết hoa văn hiện đại: Chiếc bánh này mang đến một cái nhìn đương đại và sành điệu. Hoa văn được thiết kế với những đường nét sắc sảo và hình học, tạo nên một cảm giác hiện đại và phóng khoáng trên bề mặt bánh. Màu sắc táo bạo và sự ', 0, 1, 100),
(23, 'Bánh kem', 100000, 'banh19.png', '8. Bánh trang trí hoạ tiết hoa văn hiện đại: Chiếc bánh này mang đến một cái nhìn đương đại và sành điệu. Hoa văn được thiết kế với những đường nét sắc sảo và hình học, tạo nên một cảm giác hiện đại và phóng khoáng trên bề mặt bánh. Màu sắc táo bạo và sự ', 0, 1, 100),
(24, 'Bánh kem', 100000, 'banh20.png', '6. Bánh trang trí hoạ tiết hoa văn tinh tế và sang trọng: Chiếc bánh này mang đến một cảm giác sang trọng và thanh lịch. Hoa văn được thiết kế với những đường nét mềm mại và tinh tế, tạo ra một bức tranh hoa văn lộng lẫy trên bề mặt bánh. Màu sắc và sự kế', 0, 1, 100),
(25, 'Bánh kem', 100000, 'banh21.png', '8. Bánh trang trí hoạ tiết hoa văn hiện đại: Chiếc bánh này mang đến một cái nhìn đương đại và sành điệu. Hoa văn được thiết kế với những đường nét sắc sảo và hình học, tạo nên một cảm giác hiện đại và phóng khoáng trên bề mặt bánh. Màu sắc táo bạo và sự ', 0, 1, 100),
(26, 'Bánh kem', 100000, 'banh22.png', '4. Bánh trang trí hoạ tiết hoa văn tinh tế: Chiếc bánh này được phủ bởi những hoa văn tinh xảo và chi tiết, tạo nên một tác phẩm nghệ thuật trên bề mặt bánh. Hoa văn được thiết kế tỉ mỉ và tinh tế, tạo nên một trải nghiệm thị giác đẹp mắt và lôi cuốn. Mỗi', 0, 1, 100),
(27, 'Bánh kem', 100000, 'banh23.png', '5. Bánh trang trí hoạ tiết hoa văn nổi bật: Với những hoa văn sắc nét và màu sắc tươi sáng, chiếc bánh này thu hút mọi ánh nhìn. Hoa văn được làm nổi bật trên bề mặt bánh, tạo nên một hiệu ứng 3D và tạo độ sâu cho bánh. Màu sắc tươi sáng của hoa văn kết h', 0, 1, 100),
(28, 'Bánh kem', 100000, 'banh24.png', '7. Bánh trang trí hoạ tiết hoa văn ngọt ngào: Với những hoa văn nhẹ nhàng và màu sắc pastel, chiếc bánh này mang đến một cảm giác ngọt ngào và dễ thương. Hoa văn được thiết kế với những đường cong mềm mại, tạo nên một không gian mộng mơ và đáng yêu trên b', 0, 1, 100),
(29, 'Bánh kem', 100000, 'banh25.png', '4. Bánh trang trí hoạ tiết hoa văn tinh tế: Chiếc bánh này được phủ bởi những hoa văn tinh xảo và chi tiết, tạo nên một tác phẩm nghệ thuật trên bề mặt bánh. Hoa văn được thiết kế tỉ mỉ và tinh tế, tạo nên một trải nghiệm thị giác đẹp mắt và lôi cuốn. Mỗi', 0, 1, 100),
(30, 'Bánh kem', 100000, 'banh26.png', '3. Bánh kem sô-cô-la đắng nồng: Với lớp phủ sô-cô-la đắng bóng loáng, chiếc bánh kem này mang đến hương vị sô-cô-la đậm đà và nồng nàn. Vị đắng của sô-cô-la cùng với độ mềm mịn của kem tạo nên một trải nghiệm thưởng thức tinh tế và gợi cảm.', 0, 1, 100),
(31, 'Bánh kem', 100000, 'banh27.png', '5. Bánh trang trí hoạ tiết hoa văn nổi bật: Với những hoa văn sắc nét và màu sắc tươi sáng, chiếc bánh này thu hút mọi ánh nhìn. Hoa văn được làm nổi bật trên bề mặt bánh, tạo nên một hiệu ứng 3D và tạo độ sâu cho bánh. Màu sắc tươi sáng của hoa văn kết h', 0, 1, 100),
(34, 'Bánh kem', 100000, 'banh28.png', '6. Bánh trang trí hoạ tiết hoa văn tinh tế và sang trọng: Chiếc bánh này mang đến một cảm giác sang trọng và thanh lịch. Hoa văn được thiết kế với những đường nét mềm mại và tinh tế, tạo ra một bức tranh hoa văn lộng lẫy trên bề mặt bánh. Màu sắc và sự kế', 0, 1, 100),
(36, 'Bánh kem', 100000, 'banh26.png', '3. Bánh kem sô-cô-la đắng nồng: Với lớp phủ sô-cô-la đắng bóng loáng, chiếc bánh kem này mang đến hương vị sô-cô-la đậm đà và nồng nàn. Vị đắng của sô-cô-la cùng với độ mềm mịn của kem tạo nên một trải nghiệm thưởng thức tinh tế và gợi cảm.', 0, 1, 100);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `size`
--

CREATE TABLE `size` (
  `id` int(11) NOT NULL,
  `id_sp` int(11) NOT NULL,
  `ten_size` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `size`
--

INSERT INTO `size` (`id`, `id_sp`, `ten_size`) VALUES
(1, 1, '20'),
(4, 6, '20'),
(5, 7, '20'),
(6, 8, '20'),
(7, 9, '20'),
(8, 10, '20'),
(9, 11, '50'),
(10, 12, '20'),
(11, 13, '20'),
(12, 14, '20'),
(13, 15, '50'),
(14, 16, '20'),
(15, 17, '20'),
(16, 18, '20'),
(17, 19, '20'),
(18, 20, '50'),
(19, 21, '20'),
(20, 22, '20'),
(21, 23, '20'),
(22, 24, '50'),
(23, 25, '20'),
(24, 26, '20'),
(25, 27, '20'),
(26, 28, '50'),
(27, 29, '20'),
(28, 30, '20'),
(29, 31, '20'),
(30, 34, '20'),
(31, 30, '20'),
(32, 31, '20'),
(33, 34, '20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `quyen` int(11) NOT NULL DEFAULT 1,
  `sdt` int(100) NOT NULL,
  `gioitinh` int(11) NOT NULL,
  `diachi` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`id`, `ten`, `pass`, `email`, `quyen`, `sdt`, `gioitinh`, `diachi`) VALUES
(1, 'long', '111', 'long', 0, 0, 0, ''),
(3, 'dog', '$2y$10$qp6SGjXF91d6mll8/1iqueNW3GTy0lxikcopUil8l5gek8P9FmnpO', 'long@gmail.com', 0, 0, 0, ''),
(4, 'h', '$2y$10$GyucNAC1tN8NeldkRaL7NuuJ3Xq/9rKTaZ9O1bEXoyGDG0CUbX0hm', 'h@gmail.com', 0, 0, 0, ''),
(5, 'cho', '$2y$10$PcI7qs3i9nGrV3X2enNzMepeA0yeQfcGu83AR9Blbs0ACqbL5PVT2', 'cho@gmail.com', 0, 0, 0, ''),
(6, 'nht', '$2y$10$w4JKr4QoEayhToQS4wN.bu4VDBKWQIkQFl2DutG2FZcSN/4ZRYBLi', 'hungthinhh2003@gmail.com', 0, 9568568, 0, 'ct'),
(7, 'longdaide', '$2y$10$rx//D/MsVd8cuVUax53H4e1.zn2hwdpTx9eGYHruafPMVfU0E2T.a', 'long@gmail.com', 0, 0, 0, ''),
(8, 'mxuyen', '$2y$10$j6Hz1Ns8Nsp5XkFh2.hauOiexLaMnXoPxaJEaqnlCXlFjhfuQKOdu', 'ahdldlkasj@gmail.com', 1, 0, 0, ''),
(9, 'longf', '$2y$10$UiZe/tc5dWsTBgEomGvLh.PrcNjYrHQQibdKohAaS0.AstGTww8kq', 'nhthinh2101518@student.ctuet.edu.vn', 1, 0, 0, ''),
(13, 'cc', '$2y$10$RmDA0ceXOlVrHSVj0BjmLeBA8zz.PsWiE4A5rVNqF.DuKROx78Bn.', '', 0, 1, 0, '');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_user` (`id`),
  ADD KEY `id_Size` (`id_Size`),
  ADD KEY `id_sp` (`id_sp`);

--
-- Chỉ mục cho bảng `cthd`
--
ALTER TABLE `cthd`
  ADD KEY `id_hd` (`id_hd`);

--
-- Chỉ mục cho bảng `dondathang`
--
ALTER TABLE `dondathang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kh` (`id_kh`);

--
-- Chỉ mục cho bảng `loai`
--
ALTER TABLE `loai`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `nhanxet`
--
ALTER TABLE `nhanxet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `constraint_` (`id_user`),
  ADD KEY `constrain_` (`id_sp`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ten_khoa_ngoai` (`id_loai`);

--
-- Chỉ mục cho bảng `size`
--
ALTER TABLE `size`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_sp` (`id_sp`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT cho bảng `dondathang`
--
ALTER TABLE `dondathang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT cho bảng `loai`
--
ALTER TABLE `loai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `nhanxet`
--
ALTER TABLE `nhanxet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT cho bảng `size`
--
ALTER TABLE `size`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_Size`) REFERENCES `size` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`id_sp`) REFERENCES `sanpham` (`id`);

--
-- Các ràng buộc cho bảng `cthd`
--
ALTER TABLE `cthd`
  ADD CONSTRAINT `cthd_ibfk_1` FOREIGN KEY (`id_hd`) REFERENCES `dondathang` (`id`);

--
-- Các ràng buộc cho bảng `dondathang`
--
ALTER TABLE `dondathang`
  ADD CONSTRAINT `dondathang_ibfk_1` FOREIGN KEY (`id_kh`) REFERENCES `user` (`id`);

--
-- Các ràng buộc cho bảng `nhanxet`
--
ALTER TABLE `nhanxet`
  ADD CONSTRAINT `constrain_` FOREIGN KEY (`id_sp`) REFERENCES `sanpham` (`id`),
  ADD CONSTRAINT `constraint_` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `fk_ten_khoa_ngoai` FOREIGN KEY (`id_loai`) REFERENCES `loai` (`id`);

--
-- Các ràng buộc cho bảng `size`
--
ALTER TABLE `size`
  ADD CONSTRAINT `size_ibfk_1` FOREIGN KEY (`id_sp`) REFERENCES `sanpham` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
