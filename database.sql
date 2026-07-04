

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Cơ sở dữ liệu: `if0_41991495_thegreen`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `youtube_url` varchar(500) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `activities`
--

INSERT INTO `activities` (`id`, `title`, `description`, `youtube_url`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'NÔNG TRẠI THE GREEN WAY BÀ RỊA VŨNG TÀU', '\"Sản phẩm xanh - Con đường xanh - Hạnh phúc xanh\" Hệ thống Sản xuất và Phân phối THE GREEN WAY Hotline: +84 937336601', 'https://www.youtube.com/watch?v=ALji2jTMZ6w', 1, 1, '2026-05-22 15:37:17', '2026-05-29 11:29:05'),
(2, 'THE GREEN WAY ĐỒNG NAI', '\"Sản phẩm xanh - Con đường xanh - Hạnh phúc xanh\"\r\nHệ thống Sản xuất và Phân phối THE GREEN WAY\r\nHotline: +84 937336601', 'https://www.youtube.com/watch?v=V-LxS3uXoIw', 2, 1, '2026-05-23 03:19:03', '2026-05-29 11:28:47'),
(3, 'NÔNG TRẠI THE GREEN WAY VŨNG TÀU', '\"Sản phẩm xanh - Con đường xanh - Hạnh phúc xanh\"\r\nHệ thống Sản xuất và Phân phối THE GREEN WAY\r\nHotline: +84 937336601', 'https://www.youtube.com/watch?v=2sybRvL7G54', 0, 1, '2026-05-23 03:37:18', '2026-05-29 11:28:32');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(2, 'admin', '$2y$10$vI8Bv7/T5B2W9FmG/m.06uJvJ5q5Lp9pQ6pY0N1pQ9pQ9pQ9pQ9pQ'),
(3, 'binh', '$2y$10$e./QpRCR.QAqKm7PqtbRWuo90EAr7iSFCwJ6q1vOcuZ2DImMm5bki');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `vacancy_id` int(11) DEFAULT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `careers`
--

CREATE TABLE `careers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(100) NOT NULL,
  `job_type` varchar(50) NOT NULL,
  `salary` varchar(100) NOT NULL,
  `deadline` date NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `community_items`
--

CREATE TABLE `community_items` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `community_items`
--

INSERT INTO `community_items` (`id`, `title`, `description`, `image_url`, `display_order`, `status`, `created_at`) VALUES
(1, 'Hỗ trợ giáo dục', 'Trao cơ hội học tập cho trẻ em vùng khó khăn.', 'assets/images/community/community_1779435454_b12a9b1bf071c2be.png', 1, 1, '2026-05-22 07:32:53'),
(2, 'Bảo vệ môi trường', 'Trồng cây xanh, giảm thiểu rác thải nhựa, bảo vệ hành tinh.', 'assets/images/community/community_1779435478_bb8633a2e5a41785.png', 2, 1, '2026-05-22 07:32:53'),
(3, 'Hỗ trợ cộng đồng', 'Đồng hành cùng các hoàn cảnh khó khăn, lan tỏa yêu thương.', 'assets/images/community/community_1779435501_5658539b883b332a.png', 3, 1, '2026-05-22 07:32:53'),
(4, 'Tình nguyện viên', 'Đội ngũ nhân sự tích cực tham gia hoạt động xã hội.', 'assets/images/community/community_1779435517_562cd447d1a77957.png', 4, 1, '2026-05-22 07:32:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `community_projects`
--

CREATE TABLE `community_projects` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `community_section`
--

CREATE TABLE `community_section` (
  `id` int(11) NOT NULL,
  `subtitle` varchar(255) NOT NULL DEFAULT 'Vì cộng đồng',
  `title` varchar(255) NOT NULL DEFAULT 'Chúng tôi phát triển – Cộng đồng phát triển',
  `description` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT 'Xem các hoạt động cộng đồng',
  `button_url` varchar(255) DEFAULT '#'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `community_section`
--

INSERT INTO `community_section` (`id`, `subtitle`, `title`, `description`, `button_text`, `button_url`) VALUES
(1, 'Vì cộng đồng', 'Chúng tôi phát triển – Cộng đồng phát triển', 'The Green Way luôn đặt cộng đồng làm trung tâm trong mọi hoạt động. Chúng tôi cam kết đóng góp tích cực cho xã hội thông qua các chương trình thiết thực.', 'Xem các hoạt động cộng đồng', '#');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `company_title` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `companies`
--

INSERT INTO `companies` (`id`, `company_title`, `name`, `description`, `icon_url`, `website_url`, `display_order`) VALUES
(3, 'DIVALAND', 'Bất động sản', 'Mua - Bán - Cho thuê Bất Động Sản', 'company_icon_1779550375_a75b9987e9a109bf.png', 'https://divaland.vn/', 11),
(16, 'KYNANG360', 'Đào tạo nhân sự', 'Học viện thực chiến', 'company_icon_1779550431_cfbcaaa0878153a2.png', 'https://kynang360.com/', 8),
(17, 'PA VIETNAM', 'Sản xuất - Phân phối', '', 'company_icon_1779699660_c58ca2d7e345e255.png', '', 1),
(18, 'JOBWIDE', 'Tuyển dụng nhân sự', 'Tuyển dụng hàng đầu', 'company_icon_1779550489_c41d8d08f7eb17ba.png', 'https://jobwide.vn/', 9),
(19, 'PA VINA', 'Xuất nhập khẩu', '', 'company_icon_1779550511_730756810548916a.png', '', 7),
(20, 'DIVA SOLUTIONS', 'Truyền thông MKT', 'Không chỉ là Marketing . Chúng tôi tạo ra giá trị thật.', 'company_icon_1779550540_0d8de4cdfe997100.png', 'https://divasolutions.vn/', 3),
(21, 'FINDNEAR', 'Công nghệ giao nhận & gọi xe', 'Ứng dụng đa tiện ích bảo mật thế hệ mới', 'company_icon_1779550572_d541bbce9e542e05.png', 'https://findnear.vn/', 5),
(22, 'BÁCH HÓA VINA', 'Chuỗi cửa hàng', 'Nơi mua sắm của gia đình Việt', 'company_icon_1780053033_bb4a3f49d8b0574e.png', 'https://bachhoavina.rf.gd/', 2),
(23, 'DEEPPRO', 'Truy xuất nguồn gốc', 'Giải pháp công nghệ', 'company_icon_1779698310_2f6cf3862ef2f62b.png', 'https://deepprotech.com/', 6),
(24, 'LOGISTICS & E-COMMERCE', 'Logistics & E-Commerce', '', 'company_icon_1779699121_1ee338139ce0e34e.png', 'https://binhnehihi.lovestoblog.com/', 4),
(25, 'FITA', 'Tài chính - Kế toán', '', 'company_icon_1779699169_56f5809360f604eb.png', 'https://binhnehihi.lovestoblog.com/', 8),
(26, 'XÂY DỰNG - NỘI THẤT', 'Xây dựng - Nội thất', '', 'company_icon_1779699196_7e6a353c990846fc.png', 'https://binhnehihi.lovestoblog.com/', 10);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','read') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `working_hours` varchar(255) DEFAULT NULL,
  `map_iframe` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `contact_info`
--

INSERT INTO `contact_info` (`id`, `address`, `phone`, `email`, `working_hours`, `map_iframe`) VALUES
(1, 'Hà Nội, Việt Nam', '1900 xxxx', 'info@thegreenway.vn', 'Thứ 2 - Thứ 7: 08:00 - 17:30', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hero_background_settings`
--

CREATE TABLE `hero_background_settings` (
  `id` int(11) NOT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `overlay_opacity` decimal(3,2) NOT NULL DEFAULT 0.85,
  `background_position` varchar(100) NOT NULL DEFAULT 'center center',
  `background_size` varchar(50) NOT NULL DEFAULT 'cover',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hero_background_settings`
--

INSERT INTO `hero_background_settings` (`id`, `background_image`, `overlay_opacity`, `background_position`, `background_size`, `status`, `updated_at`) VALUES
(1, 'assets/images/hero-bg/hero_bg_1779740780_3b8898cc4e7fcb7a.png', '0.20', 'center center', 'cover', 1, '2026-05-25 20:30:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `journey`
--

CREATE TABLE `journey` (
  `id` int(11) NOT NULL,
  `year` varchar(20) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `journeys`
--

CREATE TABLE `journeys` (
  `id` int(11) NOT NULL,
  `year_label` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `journeys`
--

INSERT INTO `journeys` (`id`, `year_label`, `title`, `description`, `image_url`, `display_order`, `status`, `created_at`) VALUES
(1, '2016', 'Khởi động', 'The Green Way được thành lập với định hướng xây dựng hệ sinh thái kinh doanh bền vững, lấy cộng đồng và chất lượng làm nền tảng phát triển.', 'assets/images/journey/journey_1779434509_be6afc08daf24b95.png', 1, 1, '2026-05-17 20:40:15'),
(2, '2017', 'Mở rộng', 'Thành lập các công ty thành viên đầu tiên, mở rộng hoạt động sang nhiều lĩnh vực tiềm năng và thiết yếu.', 'assets/images/journey/journey_1779434724_b6dbaac0cd509fed.png', 2, 1, '2026-05-17 20:40:15'),
(3, '2019', 'Tăng tốc', 'Đẩy mạnh phát triển hệ thống, mở rộng mạng lưới phân phối và nâng cao năng lực vận hành.', 'assets/images/journey/journey_1779434866_2d6f28ceacead23c.jpg', 3, 1, '2026-05-17 20:40:15'),
(4, '2021', 'Bứt phá', 'Ứng dụng công nghệ, chuyển đổi số và tối ưu vận hành để mở rộng hoạt động trên toàn quốc.', 'assets/images/journey/journey_1779434882_ee597f3a8fd0a154.jpg', 4, 1, '2026-05-17 20:40:15'),
(5, '2024', 'Lan tỏa', 'Lan tỏa giá trị bền vững đến cộng đồng, đối tác và khách hàng với 11 công ty thành viên đa lĩnh vực.', 'assets/images/journey/journey_1779434889_20ae2d2da1140826.jpg', 5, 1, '2026-05-17 20:40:15'),
(6, '2026+', 'Bùng nổ', 'Tăng tốc mở rộng quy mô, phát triển công nghệ xanh và hướng tới vươn tầm quốc tế.', 'assets/images/journey/journey_1779434896_2f05d43589e15515.jpg', 6, 1, '2026-05-17 20:40:15');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `publish_date` date NOT NULL,
  `summary` text NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'Sự kiện',
  `content` mediumtext DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `news`
--

INSERT INTO `news` (`id`, `title`, `image_url`, `publish_date`, `summary`, `category`, `content`, `is_featured`) VALUES
(4, 'Iran công bố \'5 yêu cầu của Mỹ\' trong đề xuất hòa bình', 'assets/images/news/news_1780061197_09541dfaa32dbc81.webp', '2026-05-17', 'Mỹ đưa ra 5 yêu cầu khi phản hồi đề xuất hòa bình, trong đó Washington từ chối bồi thường và Tehran phải giao nộp uranium, theo truyền thông Iran.', 'Sự kiện', '<p>Mỹ đưa ra 5 y&ecirc;u cầu khi phản hồi đề xuất h&ograve;a b&igrave;nh, trong đ&oacute; Washington từ chối bồi thường v&agrave; Tehran phải giao nộp uranium, theo truyền th&ocirc;ng Iran.</p>\r\n\r\n<p>H&atilde;ng th&ocirc;ng tấn&nbsp;<em>Fars News</em>&nbsp;của Iran h&ocirc;m nay dẫn c&aacute;c nguồn tin am hiểu vấn đề cho biết 5 điều kiện ch&iacute;nh gồm Mỹ kh&ocirc;ng bồi thường bất cứ thiệt hại n&agrave;o xảy ra trong chiến sự, Tehran phải giao nộp 400 kg uranium l&agrave;m gi&agrave;u cao cho Washington, chỉ một cơ sở hạt nh&acirc;n Iran được ph&eacute;p hoạt động.</p>\r\n\r\n<p>Mỹ cũng sẽ kh&ocirc;ng trả cho Iran số t&agrave;i sản của nước n&agrave;y đang bị đ&oacute;ng băng, d&ugrave; chỉ l&agrave; 25%. Washington cũng y&ecirc;u cầu Tehran chấm dứt h&agrave;nh động qu&acirc;n sự tại mọi khu vực để mở đường cho đối thoại.</p>\r\n\r\n<p>&nbsp; &nbsp;&nbsp;<img alt=\"Người Iran mang theo quốc kỳ tham gia mít tinh tại thủ đô Tehran ngày 27/4. Ảnh: AP\" src=\"https://i1-vnexpress.vnecdn.net/2026/05/17/5563187178137269326a-177903109-4086-9843-1779031179.jpg?w=680&amp;h=0&amp;q=100&amp;dpr=1&amp;fit=crop&amp;s=flXHYLn8YfkzI8__lywaNQ\" /></p>\r\n\r\n<p>Người Iran mang theo quốc kỳ tham gia m&iacute;t tinh tại thủ đ&ocirc; Tehran ng&agrave;y 27/4. Ảnh:&nbsp;<em>AP</em></p>\r\n\r\n<p>&quot;Kể cả khi đ&aacute;p ứng to&agrave;n bộ điều kiện, Iran vẫn đối mặt với nguy cơ bị Mỹ v&agrave; Israel tấn c&ocirc;ng. Thay v&igrave; t&igrave;m c&aacute;ch giải quyết vấn đề, Mỹ lại muốn đạt được những mục ti&ecirc;u m&agrave; họ kh&ocirc;ng thể giải quyết trước chiến sự&quot;, Fars News cho hay.</p>\r\n\r\n<p>H&atilde;ng th&ocirc;ng tấn&nbsp;<em>Mehr&nbsp;</em>của Iran cho rằng &quot;Mỹ kh&ocirc;ng đưa ra nhượng bộ cụ thể n&agrave;o, nhưng lại muốn đạt được những mục ti&ecirc;u m&agrave; họ kh&ocirc;ng l&agrave;m được trong chiến sự&quot;, đồng thời cảnh b&aacute;o điều n&agrave;y sẽ dẫn đến bế tắc trong đ&agrave;m ph&aacute;n.</p>\r\n\r\n<p>Abolfazl Shekarchi, ph&aacute;t ng&ocirc;n vi&ecirc;n qu&acirc;n đội Iran, c&ugrave;ng ng&agrave;y cảnh b&aacute;o Tổng thống Mỹ Donald kh&ocirc;ng n&ecirc;n nối lại chiến dịch qu&acirc;n sự nhằm v&agrave;o quốc gia T&acirc;y &Aacute;. &quot;Nếu Iran bị tập k&iacute;ch lần nữa, nguồn lực v&agrave; qu&acirc;n đội Mỹ sẽ đối mặt những kịch bản tấn c&ocirc;ng chưa từng c&oacute;, bất ngờ v&agrave; hỗn loạn&quot;, &ocirc;ng n&oacute;i.</p>\r\n\r\n<p>Ph&oacute; chủ tịch Quốc hội Hamidreza Hajibabaei tuy&ecirc;n bố nước n&agrave;y sẽ thực hiện c&aacute;c biện ph&aacute;p nhằm &quot;ngăn Mỹ v&agrave; thế giới tiếp cận dầu mỏ từ khu vực n&agrave;y trong thời gian d&agrave;i&quot; nếu hạ tầng dầu kh&iacute; của Iran bị tấn c&ocirc;ng.</p>\r\n\r\n<p>Giới chức Mỹ chưa b&igrave;nh luận về th&ocirc;ng tin.</p>\r\n\r\n<p>&nbsp; &nbsp; &nbsp; &nbsp;&nbsp;<img alt=\"Eo biển Hormuz và khu vực lân cận. Đồ họa: Guardian\" src=\"https://i1-vnexpress.vnecdn.net/2026/05/17/5563187178137269188a-177903076-8405-3832-1779031179.jpg?w=680&amp;h=0&amp;q=100&amp;dpr=1&amp;fit=crop&amp;s=hYGQeWn45gn4yFQetW51WQ\" /></p>\r\n\r\n<p>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Eo biển Hormuz v&agrave; khu vực l&acirc;n cận. Đồ họa:<em>&nbsp;Guardian</em></p>\r\n\r\n<p>Mỹ - Israel mở chiến dịch tấn c&ocirc;ng Iran v&agrave;o ng&agrave;y 28/2, k&eacute;o theo c&aacute;c đ&ograve;n đ&aacute;p trả của Iran nhằm v&agrave;o Israel cũng như đồng minh của Mỹ tại v&ugrave;ng Vịnh. Tehran cũng gần như phong tỏa eo biển Hormuz, tuyến h&agrave;ng hải huyết mạch đối với vận chuyển dầu v&agrave; năng lượng của thế giới, từ khi chiến sự b&ugrave;ng ph&aacute;t. Trong khi đ&oacute;, Mỹ cũng &aacute;p phong tỏa với c&aacute;c cảng biển Iran để g&acirc;y sức &eacute;p.</p>\r\n\r\n<p>Lệnh ngừng bắn giữa Mỹ v&agrave; Iran c&oacute; hiệu lực từ ng&agrave;y 8/4 th&ocirc;ng qua vai tr&ograve; trung gian của Pakistan.</p>\r\n\r\n<p>Iran ng&agrave;y 10/5 chuyển cho Pakistan phản hồi đối với đề xuất h&ograve;a b&igrave;nh của Mỹ, trọng t&acirc;m l&agrave; y&ecirc;u cầu kết th&uacute;c chiến sự ở mọi mặt trận, đặc biệt l&agrave; Lebanon. Iran muốn được bồi thường thiệt hại do xung đột v&agrave; nhấn mạnh &quot;quyền chủ quyền&quot; của họ đối với eo biển Hormuz. Tổng thống Trump m&ocirc; tả phản hồi của Iran l&agrave; &quot;ho&agrave;n to&agrave;n kh&ocirc;ng thể chấp nhận được&quot;.</p>\r\n\r\n<p>Trưởng đo&agrave;n đ&agrave;m ph&aacute;n Iran ng&agrave;y 12/5 tuy&ecirc;n bố Washington phải chấp nhận kế hoạch h&ograve;a b&igrave;nh mới nhất của Tehran, nếu kh&ocirc;ng sẽ đối mặt thất bại.</p>', 0),
(5, 'Cập nhật giá vàng sáng 29.5: Giá vàng thế giới bật tăng, vàng trong nước chờ hồi phục', 'assets/images/news/news_1780061322_9165faf439539313.jpg', '2026-05-29', 'Cập nhật giá vàng sáng 29.5: Vàng thế giới đêm qua bật tăng, có thể kéo thị trường trong nước hồi phục vào phiên giao dịch mới.', 'Sự kiện', '<p><strong>Gi&aacute; v&agrave;ng miếng SJC</strong></p>\r\n\r\n<p>T&iacute;nh đến 6h00 ng&agrave;y 29.5,&nbsp;<a href=\"https://laodong.vn/tien-te-dau-tu/gia-vang-van-chiu-ap-luc-du-trien-vong-dai-han-tich-cuc-1699715.ldo\" target=\"_self\">gi&aacute; v&agrave;ng miếng SJC</a>&nbsp;được DOJI ni&ecirc;m yết ở ngưỡng 154,5-157,5 triệu đồng/lượng (mua v&agrave;o - b&aacute;n ra), giảm mạnh 3,2 triệu đồng/lượng cả hai chiều mua v&agrave;o v&agrave; b&aacute;n ra. Ch&ecirc;nh lệch gi&aacute; mua v&agrave;o - b&aacute;n ra ở ngưỡng 3 triệu đồng/lượng.</p>\r\n\r\n<p>Gi&aacute; v&agrave;ng miếng SJC được Bảo T&iacute;n Minh Ch&acirc;u ni&ecirc;m yết ở ngưỡng 154,5-157,5 triệu đồng/lượng (mua v&agrave;o - b&aacute;n ra), giảm mạnh 3,2 triệu đồng/lượng cả hai chiều mua v&agrave;o v&agrave; b&aacute;n ra. Ch&ecirc;nh lệch gi&aacute; mua v&agrave;o - b&aacute;n ra ở ngưỡng 3 triệu đồng/lượng.</p>\r\n\r\n<p><img alt=\"Diễn biến giá vàng SJC những phiên giao dịch gần đây. Biểu đồ: Khương Duy\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/27/1709307/Anh-Man-Hinh-2026-05-02.jpg\" /></p>\r\n\r\n<p>Diễn biến gi&aacute; v&agrave;ng SJC những phi&ecirc;n giao dịch gần đ&acirc;y. Biểu đồ: Khương Duy</p>\r\n\r\n<p>Tập đo&agrave;n V&agrave;ng Bạc Đ&aacute; Qu&yacute; Ph&uacute; Qu&yacute; ni&ecirc;m yết gi&aacute; v&agrave;ng miếng SJC ở ngưỡng 154,5-157,5 triệu đồng/lượng (mua v&agrave;o - b&aacute;n ra), giảm mạnh 3,2 triệu đồng/lượng cả hai chiều mua v&agrave;o v&agrave; b&aacute;n ra. Ch&ecirc;nh lệch gi&aacute; mua v&agrave;o - b&aacute;n ra ở ngưỡng 3 triệu đồng/lượng.</p>\r\n\r\n<p><strong>Gi&aacute; v&agrave;ng nhẫn 9999</strong></p>\r\n\r\n<p>T&iacute;nh đến 6h00 ng&agrave;y 29.5, DOJI ni&ecirc;m yết&nbsp;<a href=\"https://laodong.vn/tien-te-dau-tu/gia-vang-tuan-nay-nhan-du-bao-tich-cuc-tu-nhieu-chuyen-gia-pho-wall-1699708.ldo\" target=\"_self\">gi&aacute; v&agrave;ng nhẫn</a>&nbsp;ở ngưỡng 154,5-157,5 triệu đồng/lượng (mua v&agrave;o - b&aacute;n ra), giảm mạnh 3 triệu đồng/lượng cả hai chiều mua v&agrave;o v&agrave; b&aacute;n ra. Ch&ecirc;nh lệch gi&aacute; mua v&agrave;o - b&aacute;n ra ở ngưỡng 3 triệu đồng/lượng.</p>\r\n\r\n<p>Bảo T&iacute;n Minh Ch&acirc;u ni&ecirc;m yết gi&aacute; v&agrave;ng nhẫn ở ngưỡng&nbsp;154,5-157,5 triệu đồng/lượng (mua v&agrave;o - b&aacute;n ra), giảm mạnh 3,2 triệu đồng/lượng cả hai chiều mua v&agrave;o v&agrave; b&aacute;n ra. Ch&ecirc;nh lệch gi&aacute; mua v&agrave;o - b&aacute;n ra ở ngưỡng 3 triệu đồng/lượng.</p>\r\n\r\n<p><img alt=\"Giá vàng nhẫn trơn tại một số đơn vị kinh doanh. Đơn vị: đồng/lượng. Bảng: Khương Duy\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/27/1709307/Anh-Man-Hinh-2026-05-01.jpg\" /></p>\r\n\r\n<p>Gi&aacute; v&agrave;ng nhẫn trơn tại một số đơn vị kinh doanh. Đơn vị: đồng/lượng. Bảng: Khương Duy</p>\r\n\r\n<p>Tập đo&agrave;n V&agrave;ng Bạc Đ&aacute; Qu&yacute; Ph&uacute; Qu&yacute; ni&ecirc;m yết gi&aacute; v&agrave;ng nhẫn ở ngưỡng 154,5-157,5 triệu đồng/lượng (mua v&agrave;o - b&aacute;n ra), giảm mạnh 3 triệu đồng/lượng cả hai chiều mua v&agrave;o v&agrave; b&aacute;n ra. Ch&ecirc;nh lệch gi&aacute; mua v&agrave;o - b&aacute;n ra ở ngưỡng 3 triệu đồng/lượng.</p>\r\n\r\n<p>Ch&ecirc;nh lệch mua v&agrave;o - b&aacute;n ra v&agrave;ng đang ở ngưỡng rất cao, quanh mức 3 triệu đồng/lượng, tiềm ẩn nguy cơ thua lỗ đối với nh&agrave; đầu tư.</p>\r\n\r\n<p><img alt=\"Giá vàng miếng SJC và nhẫn trơn tại một số đơn vị kinh doanh. Đơn vị: đồng/lượng. Bảng: Khương Duy\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/27/1709307/Anh-Man-Hinh-2026-05.jpeg\" /></p>\r\n\r\n<p>Gi&aacute; v&agrave;ng miếng SJC v&agrave; nhẫn trơn tại một số đơn vị kinh doanh. Đơn vị: đồng/lượng. Bảng: Khương Duy</p>\r\n\r\n<p><strong>Gi&aacute; v&agrave;ng thế giới</strong></p>\r\n\r\n<p>L&uacute;c 23h06 ng&agrave;y 28.5, gi&aacute; v&agrave;ng thế giới ni&ecirc;m yết quanh ngưỡng 4.484,9 USD/ounce, tăng 48,2 USD</p>\r\n\r\n<p><img alt=\"Diễn biến giá vàng thế giới những phiên giao dịch gần đây. Biểu đồ: Khương Duy\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/27/1709374/Anh-Man-Hinh-2026-05.jpg\" /></p>\r\n\r\n<p>Diễn biến gi&aacute; v&agrave;ng thế giới những phi&ecirc;n giao dịch gần đ&acirc;y. Biểu đồ: Khương Duy</p>\r\n\r\n<p><strong>Dự b&aacute;o gi&aacute; v&agrave;ng</strong></p>\r\n\r\n<p>Gi&aacute; v&agrave;ng thế giới đang chịu &aacute;p lực điều chỉnh trong ngắn hạn, song nhiều dữ liệu kinh tế mới c&ocirc;ng bố tại Mỹ cho thấy kim loại qu&yacute; vẫn c&oacute; cơ sở để duy tr&igrave; lực đỡ nhất định.</p>\r\n\r\n<p>Sau khi giảm xuống dưới v&ugrave;ng 4.400 USD/ounce trong phi&ecirc;n, gi&aacute; v&agrave;ng đ&atilde; c&oacute; thời điểm thu hẹp đ&agrave; giảm khi c&aacute;c nh&agrave; đầu tư đ&aacute;nh gi&aacute; lại triển vọng tăng trưởng kinh tế Mỹ v&agrave; khả năng điều chỉnh ch&iacute;nh s&aacute;ch tiền tệ của Cục Dự trữ Li&ecirc;n bang Mỹ (Fed).</p>\r\n\r\n<p>Một trong những t&iacute;n hiệu đ&aacute;ng ch&uacute; &yacute; l&agrave; thị trường nh&agrave; ở Mỹ tiếp tục suy yếu. Doanh số b&aacute;n nh&agrave; mới trong th&aacute;ng 4 giảm 6,2%, xuống mức 622.000 căn theo năm, thấp hơn đ&aacute;ng kể so với dự b&aacute;o 661.000 căn của giới chuy&ecirc;n gia.</p>\r\n\r\n<p>So với c&ugrave;ng kỳ năm trước, doanh số b&aacute;n nh&agrave; mới giảm 11,3%. Diễn biến n&agrave;y phản &aacute;nh &aacute;p lực từ gi&aacute; nh&agrave; cao, l&atilde;i suất vay thế chấp tăng v&agrave; t&acirc;m l&yacute; thận trọng của người mua nh&agrave;.</p>\r\n\r\n<p>C&ugrave;ng thời điểm, số liệu GDP qu&yacute; I của Mỹ cũng được điều chỉnh giảm, cho thấy nền kinh tế tăng trưởng chậm hơn so với ước t&iacute;nh ban đầu.</p>\r\n\r\n<p>Theo b&aacute;o c&aacute;o của Cục Ph&acirc;n t&iacute;ch Kinh tế Mỹ, GDP qu&yacute; I tăng 1,6%, thấp hơn mức 2,0% được c&ocirc;ng bố trước đ&oacute;. Tăng trưởng yếu hơn chủ yếu do đầu tư v&agrave; chi ti&ecirc;u ti&ecirc;u d&ugrave;ng được điều chỉnh giảm.</p>\r\n\r\n<p>C&aacute;c dữ liệu kinh tế k&eacute;m t&iacute;ch cực thường hỗ trợ gi&aacute; v&agrave;ng, do l&agrave;m gia tăng kỳ vọng Fed c&oacute; thể nới lỏng ch&iacute;nh s&aacute;ch tiền tệ. Tuy nhi&ecirc;n, m&ocirc;i trường hiện tại vẫn kh&aacute; phức tạp khi lạm ph&aacute;t chưa trở về mục ti&ecirc;u 2% của Fed.</p>\r\n\r\n<p>Chỉ số gi&aacute; chi ti&ecirc;u ti&ecirc;u d&ugrave;ng c&aacute; nh&acirc;n l&otilde;i - thước đo lạm ph&aacute;t ưa th&iacute;ch của Fed - tăng 0,2% trong th&aacute;ng 4, thấp hơn mức 0,3% của th&aacute;ng trước. D&ugrave; vậy, t&iacute;nh theo năm, lạm ph&aacute;t l&otilde;i vẫn tăng 3,3%.</p>\r\n\r\n<p>Theo &ocirc;ng Jeffrey Roach - chuy&ecirc;n gia kinh tế trưởng tại LPL Financial, d&ugrave; tăng trưởng qu&yacute; I bị điều chỉnh giảm, chi ti&ecirc;u của doanh nghiệp vẫn c&oacute; thể tiếp tục đ&oacute;ng g&oacute;p cho tăng trưởng trong ngắn hạn.</p>\r\n\r\n<p>&Ocirc;ng cũng cho rằng c&aacute;c hạn chế về nguồn cung c&oacute; thể khiến &aacute;p lực lạm ph&aacute;t lan sang cả nh&oacute;m h&agrave;ng h&oacute;a bền vững v&agrave; kh&ocirc;ng bền vững trong v&agrave;i th&aacute;ng tới.</p>\r\n\r\n<p>Trong ngắn hạn, v&agrave;ng vẫn đối mặt &aacute;p lực khi kỳ vọng l&atilde;i suất cao l&agrave;m tăng chi ph&iacute; cơ hội nắm giữ t&agrave;i sản kh&ocirc;ng sinh lời. Tuy nhi&ecirc;n, về d&agrave;i hạn, nhu cầu tr&uacute; ẩn, rủi ro tăng trưởng chậm v&agrave; bất ổn địa ch&iacute;nh trị vẫn l&agrave; những yếu tố c&oacute; thể hỗ trợ gi&aacute; v&agrave;ng.</p>\r\n\r\n<p>&nbsp;</p>', 1),
(6, 'Giá xăng RON95-III giảm sâu từ 15h chiều nay', 'assets/images/news/news_1780061386_8b12be0076c2462a.jpg', '2026-05-29', '', 'Sự kiện', '<p>Trong kỳ điều h&agrave;nh&nbsp;<a href=\"https://laodong.vn/thi-truong/du-bao-gia-xang-dau-chieu-nay-co-the-se-giam-sau-1709377.ldo\" target=\"_self\">gi&aacute; xăng dầu</a>&nbsp;ng&agrave;y 28.5.2026, gi&aacute; xăng dầu trong nước đồng loạt giảm s&acirc;u. Trong đ&oacute;, gi&aacute; xăng RON95-III giảm s&acirc;u nhất 1.395 đồng/l&iacute;t.</p>\r\n\r\n<p><img alt=\"Giá xăng RON95-III giảm sâu từ 15h chiều nay\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/28/1709683/Gia-Xang.jpg?w=660\" /></p>\r\n\r\n<p>Gi&aacute; xăng dầu trong kỳ điều h&agrave;nh gi&aacute; chiều nay đồng loạt giảm. Ảnh: Hải Nguyễn</p>\r\n\r\n<p>Kỳ điều h&agrave;nh h&ocirc;m nay ng&agrave;y 28.5.2026, li&ecirc;n Bộ C&ocirc;ng Thương - T&agrave;i ch&iacute;nh quyết định &aacute;p dụng mức tr&iacute;ch lập, chi sử dụng Quỹ b&igrave;nh ổn gi&aacute; xăng dầu như sau:</p>\r\n\r\n<p>Tr&iacute;ch lập Quỹ b&igrave;nh ổn gi&aacute; xăng dầu (nguồn tạm ứng từ ng&acirc;n s&aacute;ch nh&agrave; nước)</p>\r\n\r\n<p>- Xăng sinh học: 500 đồng/l&iacute;t;</p>\r\n\r\n<p>- Xăng kh&ocirc;ng ch&igrave;: 700 đồng/l&iacute;t;</p>\r\n\r\n<p>- Dầu diesel: 300 đồng/l&iacute;t;</p>\r\n\r\n<p>- Dầu mazut: 700 đồng/kg.</p>\r\n\r\n<p>Sau khi thực hiện việc tr&iacute;ch lập v&agrave; chi sử dụng Quỹ b&igrave;nh ổn gi&aacute; xăng dầu đối với c&aacute;c mặt h&agrave;ng xăng dầu như tr&ecirc;n, gi&aacute; b&aacute;n c&aacute;c mặt h&agrave;ng xăng dầu ti&ecirc;u d&ugrave;ng phổ biến tr&ecirc;n thị trường như sau:</p>\r\n\r\n<p>- Xăng E5RON92: kh&ocirc;ng cao hơn 23.258 đồng/l&iacute;t (giảm 1.082 đồng/l&iacute;t so với gi&aacute; b&aacute;n tối đa hiện h&agrave;nh), thấp hơn xăng RON95-III 896 đồng/l&iacute;t;</p>\r\n\r\n<p>- Xăng RON95-III: kh&ocirc;ng cao hơn 24.154 đồng/l&iacute;t (giảm 1.395 đồng/l&iacute;t so với gi&aacute; b&aacute;n tối đa hiện h&agrave;nh);</p>\r\n\r\n<p>- Dầu diesel 0.05S: kh&ocirc;ng cao hơn 27.651 đồng/l&iacute;t (giảm 1.110 đồng/l&iacute;t so với gi&aacute; b&aacute;n tối đa hiện h&agrave;nh);</p>\r\n\r\n<p>- Dầu mazut 180CST 3.5S: kh&ocirc;ng cao hơn 20.442 đồng/kg (giảm 1.041 đồng/kg so với gi&aacute; b&aacute;n tối đa hiện h&agrave;nh).</p>', 0),
(7, 'Giá heo hơi hôm nay 28.5: Giảm mạnh, mất mốc 70.000 đồng/kg', 'assets/images/news/news_1780061431_95c3d269d6916df6.jpg', '2026-05-29', 'Giá heo hơi hôm nay 28.5 dao động từ 67.000 - 69.000 đồng/kg.', 'Sự kiện', '<p>Tại khu vực miền Bắc,&nbsp;<a href=\"https://laodong.vn/thi-truong/gia-heo-hoi-hom-nay-114-giam-manh-co-noi-giam-2000-dongkg-1683457.ldo\" target=\"_self\">gi&aacute; heo hơi</a>&nbsp;dao động từ 67.000 - 69.000 đồng/kg. Trong đ&oacute;, 5 địa phương c&oacute; gi&aacute; heo hơi giảm 1.000 đồng/kg l&agrave;: L&agrave;o Cai, Điện Bi&ecirc;n (về gi&aacute; 67.000 đồng/kg), H&agrave; Nội, Hải Ph&ograve;ng (về gi&aacute; 68.000 đồng/kg), Hưng Y&ecirc;n (về gi&aacute; 69.000 đồng/kg).</p>\r\n\r\n<p><img alt=\"Giá heo hơi hôm nay 28.5 tại khu vực miền Bắc. Đồ họa: Thùy Linh\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/28/1709500/Mien_Bac_2805-01.jpg\" /></p>\r\n\r\n<p>Gi&aacute; heo hơi h&ocirc;m nay 28.5 tại khu vực miền Bắc. Đồ họa: Th&ugrave;y Linh</p>\r\n\r\n<p><img alt=\"Giá heo hơi hôm nay 28.5 tại khu vực miền Trung. Đồ họa: Thùy Linh\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/28/1709500/Mien_Trung_2805.jpg\" /></p>\r\n\r\n<p>Gi&aacute; heo hơi h&ocirc;m nay 28.5 tại khu vực miền Trung. Đồ họa: Th&ugrave;y Linh</p>\r\n\r\n<p>Tại khu vực miền Trung,&nbsp;<a href=\"https://laodong.vn/thi-truong/gia-heo-hoi-hom-nay-1211-tiep-tuc-truot-doc-cao-nhat-chi-con-50000-dongkg-1607739.ldo\" target=\"_self\">gi&aacute; heo hơi</a>&nbsp;dao động từ 67.000 - 68.000 đồng/kg. Trong đ&oacute;, 3 tỉnh, th&agrave;nh c&oacute; gi&aacute; heo hơi giảm 1.000 đồng/kg, l&agrave; Thanh Ho&aacute;, Nghệ An (về mức gi&aacute; 68.000 đồng/kg), Đắk Lắk (về mức gi&aacute; 67.000 đồng/kg).</p>\r\n\r\n<p><img alt=\"Giá heo hơi hôm nay 28.5 tại khu vực miền Nam. Đồ họa: Thùy Linh\" src=\"https://media-cdn-v2.laodong.vn/storage/newsportal/2026/5/28/1709500/Mien_Nam_2805.jpg\" /></p>\r\n\r\n<p>Gi&aacute; heo hơi h&ocirc;m nay 28.5 tại khu vực miền Nam. Đồ họa: Th&ugrave;y Linh</p>\r\n\r\n<p>Tại khu vực miền Nam,&nbsp;<a href=\"https://laodong.vn/thi-truong/gia-heo-hoi-hom-nay-911-ba-mien-di-ngang-thap-nhat-chi-48000-dongkg-1606191.ldo\" target=\"_self\">gi&aacute; heo hơi</a>&nbsp;dao động từ 67.000 - 68.000 đồng/kg. Trong đ&oacute;, 2 địa phương c&oacute; gi&aacute; heo hơi giảm 1.000 đồng/kg l&agrave;: Cần Thơ (về gi&aacute; 67.000 đồng/kg) v&agrave; Đồng Nai (về gi&aacute; 68.000 đồng/kg).</p>', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `logo_url` varchar(255) NOT NULL DEFAULT 'assets/images/logo.png',
  `logo_alt` varchar(255) NOT NULL DEFAULT 'The Green Way',
  `logo_height` int(11) NOT NULL DEFAULT 45,
  `logo_status` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `site_settings`
--

INSERT INTO `site_settings` (`id`, `logo_url`, `logo_alt`, `logo_height`, `logo_status`, `updated_at`) VALUES
(1, 'assets/images/site/site_logo_1779437509_367679fff327b1a6.jpg', 'The Green Way', 60, 1, '2026-05-22 08:13:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `statistics`
--

CREATE TABLE `statistics` (
  `id` int(11) NOT NULL,
  `label` varchar(100) DEFAULT NULL,
  `value` varchar(50) DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `strategies`
--

CREATE TABLE `strategies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon_class` varchar(100) DEFAULT 'fas fa-star',
  `display_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `strategies`
--

INSERT INTO `strategies` (`id`, `title`, `description`, `icon_class`, `display_order`) VALUES
(1, 'Kết nối', 'Kết nối nguồn lực, con người và công nghệ giữa các công ty thành viên.', 'fas fa-network-wired', 1),
(2, 'Đổi mới', 'Không ngừng đổi mới để tạo ra sản phẩm, dịch vụ chất lượng và khác biệt.', 'far fa-lightbulb', 2),
(3, 'Bền vững', 'Phát triển bền vững hài hòa giữa lợi ích doanh nghiệp, xã hội và môi trường.', 'fas fa-leaf', 3),
(4, 'Cộng hưởng', 'Cộng hưởng sức mạnh của hệ sinh thái để phục vụ khách hàng tốt hơn.', 'fas fa-users', 4),
(5, 'Lan tỏa', 'Lan tỏa giá trị tốt đẹp đến cộng đồng và đóng góp cho sự phát triển chung.', 'fas fa-globe', 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vacancies`
--

CREATE TABLE `vacancies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` enum('active','closed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vision_mission`
--

CREATE TABLE `vision_mission` (
  `id` int(11) NOT NULL,
  `vision_text` text NOT NULL,
  `mission_text` text NOT NULL,
  `core_values` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vision_mission`
--

INSERT INTO `vision_mission` (`id`, `vision_text`, `mission_text`, `core_values`) VALUES
(1, 'Trở thành hệ thống sản xuất và phân phối đa lĩnh vực hàng đầu Việt Nam, tiên phong trong đổi mới, phát triển bền vững và kiến tạo giá trị cho cộng đồng.', 'Mang đến các giải pháp sản xuất, phân phối và dịch vụ chất lượng cao; kết nối doanh nghiệp, đối tác và người tiêu dùng thông qua hệ thống vận hành hiệu quả, hiện đại và bền vững.', 'Phát triển bền vững và lâu dài\r\nKết nối hệ thống đa ngành\r\nLấy khách hàng làm trung tâm\r\nỨng dụng công nghệ và đổi mới sáng tạo\r\nĐồng hành cùng cộng đồng và doanh nghiệp');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Chỉ mục cho bảng `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vacancy_id` (`vacancy_id`);

--
-- Chỉ mục cho bảng `careers`
--
ALTER TABLE `careers`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `community_items`
--
ALTER TABLE `community_items`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `community_projects`
--
ALTER TABLE `community_projects`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `community_section`
--
ALTER TABLE `community_section`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `hero_background_settings`
--
ALTER TABLE `hero_background_settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `journey`
--
ALTER TABLE `journey`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `journeys`
--
ALTER TABLE `journeys`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `statistics`
--
ALTER TABLE `statistics`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `strategies`
--
ALTER TABLE `strategies`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `vacancies`
--
ALTER TABLE `vacancies`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `vision_mission`
--
ALTER TABLE `vision_mission`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `careers`
--
ALTER TABLE `careers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `community_items`
--
ALTER TABLE `community_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `community_projects`
--
ALTER TABLE `community_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `journey`
--
ALTER TABLE `journey`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `journeys`
--
ALTER TABLE `journeys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `statistics`
--
ALTER TABLE `statistics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `strategies`
--
ALTER TABLE `strategies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `vacancies`
--
ALTER TABLE `vacancies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `vision_mission`
--
ALTER TABLE `vision_mission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`vacancy_id`) REFERENCES `vacancies` (`id`) ON DELETE CASCADE;
COMMIT;

