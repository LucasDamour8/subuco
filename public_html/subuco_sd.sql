-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 10, 2026 at 12:56 PM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `subuco_sd`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `type` enum('info','success','warning') DEFAULT 'info',
  `status` enum('Active','Draft','Archived') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `type`, `status`, `created_at`) VALUES
(2, 'Summer Rooftop Nights Are Here', 'We are excited to announce the launch of our Summer Rooftop Nights starting this Friday! Guests can enjoy live music, signature cocktails, themed dinners, and panoramic evening views every weekend. Join us for unforgettable nights filled with great entertainment and relaxing vibes.', 'success', 'Active', '2026-05-10 10:23:04'),
(3, 'New Wellness & Spa Experience', 'Our hotel is proud to introduce a newly upgraded wellness experience featuring spa packages, yoga mornings, and relaxing massage treatments designed to help guests recharge and unwind. Special opening discounts will be available throughout the month for all hotel guests.', 'info', 'Active', '2026-05-10 10:23:36'),
(4, 'Family Fun Weekend Event', 'We are hosting a special Family Fun Weekend next month with activities for all ages, including pool games, kids’ entertainment, movie nights, and a Sunday brunch buffet. Whether you’re staying with family or friends, it’s the perfect opportunity to create lasting memories together.', 'info', 'Active', '2026-05-10 10:24:41');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `applicant_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `event_type` varchar(100) DEFAULT NULL,
  `preferred_date` date DEFAULT NULL,
  `details` text DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `status` enum('new','contacted','completed','cancelled') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `applicant_name`, `email`, `phone`, `event_type`, `preferred_date`, `details`, `feedback`, `status`, `created_at`) VALUES
(1, 'Damour', 'damour@subuco.rw', '+2507846578', 'Graduation', '2026-05-09', 'fee', NULL, 'completed', '2026-05-07 11:35:58'),
(4, 'Simba', 'soliver755@gmail.com', '0788990666', 'Conference', '2026-05-30', 'I wanna book a conference hall', 'You are welcome so you should come to office to discus and hold a meeting as welll,\r\nthank you', 'completed', '2026-05-10 10:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(20) DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Damour', 'damour@gmail.com', 'Asking', 'I want to book rooms', 'read', '2026-05-08 08:32:27'),
(4, 'nzisengerimana jean damour', 'nzimanadamour@gmail.com', 'Ask', 'heee', 'New', '2026-05-10 10:05:58'),
(5, 'nzisengerimana jean damour', 'nzimanadamour@gmail.com', 'Ask', 'heeeeeeeeeee', 'New', '2026-05-10 10:07:54');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `body` longtext NOT NULL,
  `category` enum('blog','announcement') NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `title`, `slug`, `summary`, `body`, `category`, `image_path`, `author_id`, `views`, `status`, `created_at`, `updated_at`) VALUES
(3, 'The Sacred Pause: Why Your Team Needs a Retreat', 'the-sacred-pause-why-your-team-needs-a-retreat', 'In a world that celebrates hustle, God still invites us to “Be still”. Psalm 46:10\r\n\r\nAt Subuco, we see it every month. A church team arrives burn', 'In a world that celebrates hustle, God still invites us to “Be still”. Psalm 46:10\r\n\r\nAt Subuco, we see it every month. A church team arrives burned out on Friday. By Sunday, they’re laughing, praying, and planning with clarity again. What changed? They made space.\r\n\r\n3 Reasons a Retreat Isn’t a Luxury:\r\n  \r\n*Perspective Returns in Peace\r\nWhen you step out of the noise, you hear God and each other again. Strategic planning becomes Spirit-led planning.\r\n  \r\n*Relationships Deepen at the Table\r\nMeals shared in our garden have healed team tension more than any boardroom meeting. Food + no agenda = real conversation.\r\n  \r\n*Rest Is Obedience, Not Weakness.\r\nJesus withdrew to quiet places often. Mark 6:31. If He needed it, so do we.\r\n\r\nYour Next Step\r\nYou don’t need a 5-day program. Start with 24 hours. Book a hall, sleep in our quiet rooms, eat fresh food, and let God reset your team.\r\n \r\n[Plan a Retreat at Subuco]', 'blog', 'blog_1778316627.jpg', 4, 6, 'published', '2026-05-09 08:49:55', '2026-05-10 10:46:59'),
(4, 'More Than a Venue: Planning a Wedding That Honors God', 'more-than-a-venue-planning-a-wedding-that-honors-god', 'Your wedding is a worship service. The venue, the vows, the meal – all of it can point to Christ. Here’s how couples at Subuco keep Jesus at the c', 'Your wedding is a worship service. The venue, the vows, the meal – all of it can point to Christ. Here’s how couples at Subuco keep Jesus at the center without losing the celebration.\r\n\r\n1. Start with Prayer, Not Pinterest\r\nBefore you choose colors, pray together. Invite your pastor or a mentor to pray over your venue. We offer a chaplain to bless your ceremony site the morning of your wedding.\r\n\r\n2. Choose a Setting That Speaks Peace\r\nGardens preach without words. Saying “I do” under trees reminds everyone of the Creator who designed marriage. Our ceremony garden faces the mountains for a reason.\r\n\r\n3. Serve Generously\r\nJesus’ first miracle was at a wedding, making sure the celebration didn’t run dry. John 2. Plan a meal that makes guests feel honored. Our buffet means no one leaves hungry.\r\n\r\n4. Build Sabbath Into Your Schedule\r\nDon’t pack the day so tight that you miss each other. Schedule 15 minutes alone after the ceremony. We set up a quiet bridal suite just for that.\r\n\r\nSubuco’s Promise\r\nWe don’t just rent you a hall. Our team prays for your marriage. We’ll help with timelines, weather plans, and the small details so you can be present for the sacred ones.', 'blog', 'blog_1778317092.jpg', 4, 3, 'published', '2026-05-09 08:58:12', '2026-05-10 10:39:32'),
(5, 'Why Excellence in Hospitality Is Spiritual Work', 'why-excellence-in-hospitality-is-spiritual-work', '“Whatever you do, work at it with all your heart, as working for the Lord.” Colossians 3:23\r\nA made bed doesn’t seem spiritual. A hot breakfast ', '“Whatever you do, work at it with all your heart, as working for the Lord.” Colossians 3:23\r\nA made bed doesn\'t seem spiritual. A hot breakfast feels ordinary. \r\nBut at Subuco, we believe hospitality is frontline ministry.\r\n\r\n3 Things We’ve Learned Making Beds and Serving Coffee:\r\n\r\n1. Details Preach\r\nA guest once told us, “I knew God cared about me when I saw the Bible and handwritten note in my room.” Clean towels say, “You’re valued.” That’s the gospel in cotton.\r\n\r\n2. Peace Is a Service\r\nWhen wifi works, when the generator kicks in silently, when check-in takes 3 minutes, you remove obstacles between a person and rest. Rest makes room for God to speak.\r\n\r\n3. Every Guest Is a Ministry Assignment\r\nWe don’t know why someone books a room. Grief? Ministry burnout? A business deal? We treat each check-in like a divine appointment. Sometimes we just make coffee. Sometimes we get to pray. Both matter.\r\n\r\nAn Invitation\r\nNext time you stay with us, look for the small ways God might be serving you through our team. And if you’re in hospitality too, remember: your work is holy.\r\n\r\n\r\n\r\n“Do not forget to show hospitality to strangers, for by so doing some people have shown hospitality to angels without knowing it.” Hebrews 13:2\r\n\r\n[Book a Restful Stay]', 'blog', 'blog_1778317699.jpg', 4, 7, 'published', '2026-05-09 09:08:19', '2026-05-10 10:39:26');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'General',
  `description` text DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_name`, `caption`, `category`, `description`, `uploaded_by`, `created_at`) VALUES
(2, '1778406430_gallery.jpeg', 'Room', 'Publications', 'We are announcing new room', 1, '2026-05-10 09:47:10'),
(3, '1778408101_gallery.jpeg', 'Hall', 'Advertisment', 'We are advertising our new hall of wedding and conferances', 1, '2026-05-10 10:15:01'),
(5, '1778409227_gallery.jpeg', 'Branding', 'Restaurent', 'A restaurant is a place where food and drinks are prepared, served, and enjoyed by customers.\r\nIt provides dining experiences that can range from casual meals to fine dining and special events.', 1, '2026-05-10 10:33:47');

-- --------------------------------------------------------

--
-- Table structure for table `interactions`
--

CREATE TABLE `interactions` (
  `id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `visitor_name` varchar(100) NOT NULL,
  `visitor_email` varchar(150) DEFAULT NULL,
  `type` enum('like','comment','question') NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','approved','hidden') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interactions`
--

INSERT INTO `interactions` (`id`, `content_id`, `visitor_name`, `visitor_email`, `type`, `message`, `status`, `created_at`) VALUES
(1, 3, 'DamourN', 'nzimanadamour@gmail.com', 'comment', 'This interesting news', 'approved', '2026-05-10 07:26:48'),
(2, 3, 'NZISENGERIMANA Jean D\'amour', 'nzimanadamour@gmail.com', 'comment', 'hgel;lloooo', 'pending', '2026-05-10 10:46:59');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `user_involved` varchar(255) NOT NULL,
  `status` enum('Completed','Pending','Cancelled') DEFAULT 'Completed',
  `event_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `profile_img` varchar(255) DEFAULT 'default_user.png',
  `role` enum('admin','staff') DEFAULT 'admin',
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `profile_img`, `role`, `status`, `last_login`, `created_at`) VALUES
(1, 'Damour', 'info@subuco.rw', '$2y$10$pTf7v/Fm0FilPlcCIG3kFe4hNtKFTly5lwUzMGkKa037YztBVu.ty', 'user_1_1778176369.png', 'admin', 'active', '2026-05-07 12:01:41', '2026-05-07 09:55:14'),
(4, 'Soliver', 'simba@subuco.rw', '$2y$10$KbujtLxo90hwQoa3yfVZiusBHMYSZ2msTholUgUCyF.3Kyvs41Vgq', '1778149751_simba.png', 'admin', 'active', NULL, '2026-05-07 10:29:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `interactions`
--
ALTER TABLE `interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `content_id` (`content_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `interactions`
--
ALTER TABLE `interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `content`
--
ALTER TABLE `content`
  ADD CONSTRAINT `content_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `gallery_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `interactions`
--
ALTER TABLE `interactions`
  ADD CONSTRAINT `interactions_ibfk_1` FOREIGN KEY (`content_id`) REFERENCES `content` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
