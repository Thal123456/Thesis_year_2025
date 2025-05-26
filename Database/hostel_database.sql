-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2025 at 04:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hostel_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `fullname` text NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` text NOT NULL,
  `password` text NOT NULL,
  `gender` varchar(50) NOT NULL,
  `idType` text NOT NULL,
  `idnumber` text NOT NULL,
  `photo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `add_facility_management`
--

CREATE TABLE `add_facility_management` (
  `add_facility_id` int(11) NOT NULL,
  `facilityname` text NOT NULL,
  `facilitytype` text NOT NULL,
  `facilitycapacity` text NOT NULL,
  `inside_price_short` text NOT NULL,
  `inside_price_long` text NOT NULL,
  `outside_price_short` text NOT NULL,
  `outside_price_long` text NOT NULL,
  `areasize` text NOT NULL,
  `amenities` text NOT NULL,
  `photos` text DEFAULT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `add_room_management`
--

CREATE TABLE `add_room_management` (
  `add_room_id` int(11) NOT NULL,
  `roomnumber` int(11) NOT NULL,
  `roomtype` text NOT NULL,
  `roomcapacity` text NOT NULL,
  `roomprice` int(11) NOT NULL,
  `bedtype` text NOT NULL,
  `photos` text DEFAULT NULL,
  `roomsize` text NOT NULL,
  `numbed` int(11) NOT NULL,
  `amenities` text NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_reset`
--

CREATE TABLE `admin_reset` (
  `admin_reset_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_reset`
--

INSERT INTO `admin_reset` (`admin_reset_id`, `token`, `created_at`) VALUES
(92, '480977', '2025-01-13 11:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `compose_messages`
--

CREATE TABLE `compose_messages` (
  `message_id` int(100) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Subject` varchar(50) NOT NULL,
  `message_content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `declined_bookings`
--

CREATE TABLE `declined_bookings` (
  `dec_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `roomnumber` int(11) NOT NULL,
  `roomtype` varchar(255) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` text NOT NULL,
  `amount` int(11) NOT NULL,
  `address` text NOT NULL,
  `Totalguest` int(11) NOT NULL,
  `numchild` int(11) NOT NULL,
  `phonenumber` text NOT NULL,
  `accompany` text NOT NULL,
  `downpayment` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `decline_date` timestamp NULL DEFAULT NULL,
  `reason` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `declined_facility`
--

CREATE TABLE `declined_facility` (
  `dec_fa_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `facilityname` varchar(255) NOT NULL,
  `facility_type` varchar(255) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` text NOT NULL,
  `amount` int(255) NOT NULL,
  `address` text NOT NULL,
  `numguest` int(255) NOT NULL,
  `phonenumber` text NOT NULL,
  `downpayment` int(255) NOT NULL,
  `decline_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(11) NOT NULL,
  `mode_payment` varchar(255) NOT NULL,
  `gcashname` varchar(255) NOT NULL,
  `refnum` text NOT NULL,
  `reason` text NOT NULL,
  `photogcash` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `facility_reservation`
--

CREATE TABLE `facility_reservation` (
  `facility_id` int(100) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phonenumber` text NOT NULL,
  `guest_category` text NOT NULL,
  `event` varchar(100) NOT NULL,
  `numguest` int(100) NOT NULL,
  `photo_facility` text NOT NULL,
  `facilityname` varchar(100) NOT NULL,
  `facility_type` varchar(100) NOT NULL,
  `checkin` date DEFAULT NULL,
  `checkout` date DEFAULT NULL,
  `status` varchar(100) NOT NULL,
  `arrival_time` time NOT NULL,
  `departure_time` time NOT NULL,
  `reservation_status` varchar(100) NOT NULL,
  `amount` int(100) NOT NULL,
  `downpayment` int(100) NOT NULL,
  `mode_payment` varchar(255) NOT NULL,
  `gcashname` text NOT NULL,
  `gcashnumber` text NOT NULL,
  `refnum` text NOT NULL,
  `receipt` text NOT NULL,
  `reason` text NOT NULL,
  `photogcash` text NOT NULL,
  `extension_reason` text NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_tbl`
--

CREATE TABLE `feedback_tbl` (
  `feedback_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `rating` tinyint(11) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `status` tinyint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `hostel_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `hostel_image`, `created_at`) VALUES
(29, '679728dc39fe2_635385db692dd737c87de4e5-despicable-me-2-blu-ray.jpg', '2025-01-27 06:34:04'),
(41, '67972a3363a00_squid-game-background-dg2felnhhngxbt6d.jpg', '2025-01-27 06:39:47'),
(45, '67972b054ca75_avengers-vm16xv4a69smdauy.jpg', '2025-01-27 06:43:17'),
(46, '67972e024d0be_COVERED_COURT.jpg', '2025-01-27 06:56:02'),
(47, '67972e0c97d17_FAMILY ROOM.jpg', '2025-01-27 06:56:12'),
(48, '6797326fad1a7_STANDARD ROOM.jpg', '2025-01-27 07:14:55'),
(49, '679732807af5c_VIP ROOM.jpg', '2025-01-27 07:15:12');

-- --------------------------------------------------------

--
-- Table structure for table `general_setting`
--

CREATE TABLE `general_setting` (
  `web_id` int(255) NOT NULL,
  `hostel_logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-video` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-video` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-video` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `facebook-link` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `instagram-link` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `twitter-link` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_setting`
--

INSERT INTO `general_setting` (`web_id`, `hostel_logo`, `first-title`, `first-description`, `first-video`, `second-title`, `second-description`, `second-video`, `third-title`, `third-description`, `third-video`, `facebook-link`, `instagram-link`, `twitter-link`) VALUES
(24, 'navlogo.png', 'CCAT HOSTELs', 'Conveniently located within the vibrant Cavite State University – CCAT Campus, our hostel offers a comfortable and convenient stay for students, faculty, and guests. Experience a welcoming atmosphere at the CvSU CCAT Hostel – your ideal home away from home.', 'Home.mp4', 'Hostel Enjoy', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Praesentium incidunt reprehenderit fuga non voluptas commodi unde voluptates repellat natus nihil explicabo reiciendis veniam exercitationem architecto magnam, eius officiis! Dolorem, neque.', 'slide2.mp4', 'Room Aesthetic', 'Lorems ipsum dolor sit amet consectetur adipisicing elit. Praesentium incidunt reprehenderit fuga non voluptas commodi unde voluptates repellat natus nihil explicabo reiciendis veniam exercitationem architecto magnam, eius officiis! Dolorem, neque.', 'slide3.mp4', 'https://www.facebook.com/CvsuCcatCampusHostel', 'https://www.facebook.com/CvsuCcatCampusHostel', 'https://www.facebook.com/CvsuCcatCampusHostel');

-- --------------------------------------------------------

--
-- Table structure for table `general_setting_section2`
--

CREATE TABLE `general_setting_section2` (
  `id` int(255) NOT NULL,
  `header-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `website-name` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `website-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hostel-image` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_setting_section2`
--

INSERT INTO `general_setting_section2` (`id`, `header-title`, `website-name`, `website-description`, `hostel-image`) VALUES
(10, 'WELCOME', 'Hostel Cavite State University CCAT Campus', '\"Whether you\'re here for academic activities, professional engagements, or simply exploring the area, our hostel provides a secure, clean, and comfortable environment for all guests. With amenities designed to meet your needs and a friendly staff dedicated to assisting you, your stay will be nothing short of exceptional. Experience warm hospitality in a serene campus setting—CvSU CCAT Hostel is where your journey begins.\"', '453891622_7953268548126772_831807723815743926_n.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `general_setting_section3`
--

CREATE TABLE `general_setting_section3` (
  `id` int(255) NOT NULL,
  `first-guide-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-guide-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-guide-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-guide-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-guide-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-guide-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-guide-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-guide-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-guide-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fourth-guide-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fourth-guide-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fourth-guide-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fifth-guide-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fifth-guide-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fifth-guide-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sixth-guide-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sixth-guide-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sixth-guide-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_setting_section3`
--

INSERT INTO `general_setting_section3` (`id`, `first-guide-logo`, `first-guide-title`, `first-guide-description`, `second-guide-logo`, `second-guide-title`, `second-guide-description`, `third-guide-logo`, `third-guide-title`, `third-guide-description`, `fourth-guide-logo`, `fourth-guide-title`, `fourth-guide-description`, `fifth-guide-logo`, `fifth-guide-title`, `fifth-guide-description`, `sixth-guide-logo`, `sixth-guide-title`, `sixth-guide-description`) VALUES
(30, '', 'Create an Account', 'Sign up and create an account to access exclusive features, including booking accommodations, rating your stays, and tracking your booking history.  ', '', 'Find Your Stays', 'Choose your preferred room type (Standard or VIP), select your arrival and departure dates, and book any desired facilities.  ', '', 'Book Your Stay', 'Once you\'ve made your selections, fill out the booking form to confirm your reservation.  ', '', 'Contact Us', 'Communicate with the hostel conveniently through email, phone, or in person. ', '', 'Manage Your Bookings', 'View and manage all your bookings, including upcoming reservations, past check-ins, check-outs, and cancellations.', '', 'Enjoy Your Stay', 'Experience a comfortable and enjoyable stay in a room tailored to your needs.');

-- --------------------------------------------------------

--
-- Table structure for table `general_setting_section4`
--

CREATE TABLE `general_setting_section4` (
  `id` int(255) NOT NULL,
  `first-inc-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-inc-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `first-inc-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-inc-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-inc-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `second-inc-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-inc-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-inc-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `third-inc-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fourth-inc-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fourth-inc-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fourth-inc-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fifth-inc-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fifth-inc-title` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fifth-inc-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_setting_section4`
--

INSERT INTO `general_setting_section4` (`id`, `first-inc-logo`, `first-inc-title`, `first-inc-description`, `second-inc-logo`, `second-inc-title`, `second-inc-description`, `third-inc-logo`, `third-inc-title`, `third-inc-description`, `fourth-inc-logo`, `fourth-inc-title`, `fourth-inc-description`, `fifth-inc-logo`, `fifth-inc-title`, `fifth-inc-description`) VALUES
(7, '', 'Free Wifi Connection', 'Stay connected throughout your stay with our complimentary high-speed Wi-Fi.', '', 'Tables', 'Enjoy dining or working at our conveniently placed tables.', '', 'Chairs', 'Relax comfortably in our comfortable and stylish chairs.', '', 'Philippine Flag', 'Show your national pride with the Philippine Flag proudly displayed in our common area. ', '', 'Sound System', 'Enjoy background music or host small gatherings with our discreet sound system. ');

-- --------------------------------------------------------

--
-- Table structure for table `general_setting_section5`
--

CREATE TABLE `general_setting_section5` (
  `id` int(255) NOT NULL,
  `title-header` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `website-desc` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `video-hostel` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_setting_section5`
--

INSERT INTO `general_setting_section5` (`id`, `title-header`, `website-desc`, `video-hostel`) VALUES
(5, 'Discover The Best Offer And Relaxing Rooms And Facilities', 'This short video invites you to explore the warmth and comfort of the CvSU CCAT Hostel. Join us as we showcase our inviting rooms, convenient facilities, and the welcoming atmosphere that makes us the perfect choice for your stay.', 'slide3.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `general_setting_section6`
--

CREATE TABLE `general_setting_section6` (
  `id` int(255) NOT NULL,
  `footer-logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-address` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-email` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-contact` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-fb` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-ig` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `footer-tw` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_setting_section6`
--

INSERT INTO `general_setting_section6` (`id`, `footer-logo`, `footer-description`, `footer-address`, `footer-email`, `footer-contact`, `footer-fb`, `footer-ig`, `footer-tw`) VALUES
(10, 'navlogo.png', 'Experience warm hospitality in a serene campus setting—CvSU CCAT Hostel is where your journey begins.', 'Tejeros Convention, General Trias, Cavite', 'hostel@gmail.com', '0123456789', 'https://www.facebook.com/CvsuCcatCampusHostel', 'https://www.facebook.com/CvsuCcatCampusHostel', 'https://www.facebook.com/CvsuCcatCampusHostel');

-- --------------------------------------------------------

--
-- Table structure for table `gen_set`
--

CREATE TABLE `gen_set` (
  `id` int(255) NOT NULL,
  `website_name` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hostel_logo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `copyright` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hostel_address` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `email` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `contact` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gen_set`
--

INSERT INTO `gen_set` (`id`, `website_name`, `hostel_logo`, `copyright`, `hostel_address`, `email`, `contact`) VALUES
(1, 'Hostel Cavite State University CCAT Campus', 'navlogo.png', 'Jasper Miclat', 'Tejeros Convention, General Trias, Cavite', 'hostel@gmail.com', '0123456789');

-- --------------------------------------------------------

--
-- Table structure for table `notification_tbl`
--

CREATE TABLE `notification_tbl` (
  `notification_id` int(11) NOT NULL,
  `email` text NOT NULL,
  `name` varchar(255) NOT NULL,
  `caption` text NOT NULL,
  `created_at` time NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` date NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_reservation`
--

CREATE TABLE `room_reservation` (
  `room_id` int(100) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phonenumber` text NOT NULL,
  `Totalguest` int(100) NOT NULL,
  `numchild` int(11) NOT NULL,
  `guestimage` text DEFAULT NULL,
  `roomtype` text NOT NULL,
  `roomnumber` text NOT NULL,
  `checkin` date DEFAULT NULL,
  `checkout` date DEFAULT NULL,
  `num_days` int(11) NOT NULL,
  `arrival_time` time NOT NULL,
  `status` varchar(100) NOT NULL,
  `accompany` text NOT NULL,
  `departure_time` time NOT NULL,
  `reservation_status` varchar(100) NOT NULL,
  `amount` int(100) NOT NULL,
  `downpayment` int(100) NOT NULL,
  `mode_payment` varchar(255) NOT NULL,
  `gcashname` text NOT NULL,
  `gcashnumber` text NOT NULL,
  `refnum` text NOT NULL,
  `reason` text NOT NULL,
  `photogcash` text NOT NULL,
  `extension_reason` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings_tbl`
--

CREATE TABLE `settings_tbl` (
  `id` int(50) NOT NULL,
  `website_name` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hostel_logo` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hostel_address` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `copyright` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `facebook` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `email` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_notification_tbl`
--

CREATE TABLE `user_notification_tbl` (
  `user_notif_id` int(11) NOT NULL,
  `email` text NOT NULL,
  `caption` text NOT NULL,
  `created_at` time NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_tbl`
--

CREATE TABLE `user_tbl` (
  `user_id` int(11) NOT NULL,
  `unique_identifier` text NOT NULL,
  `status` int(50) NOT NULL,
  `fullname` text NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` text NOT NULL,
  `password` text NOT NULL,
  `gender` varchar(10) NOT NULL,
  `idType` varchar(50) NOT NULL,
  `idnumber` text NOT NULL,
  `photo` text NOT NULL,
  `permission` varchar(50) NOT NULL,
  `verification_code` text NOT NULL,
  `email_verify` date DEFAULT NULL,
  `login` datetime DEFAULT NULL,
  `logout` datetime DEFAULT NULL,
  `profile` text NOT NULL,
  `reset_token_hash` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_tbl`
--

INSERT INTO `user_tbl` (`user_id`, `unique_identifier`, `status`, `fullname`, `email`, `phone`, `password`, `gender`, `idType`, `idnumber`, `photo`, `permission`, `verification_code`, `email_verify`, `login`, `logout`, `profile`, `reset_token_hash`) VALUES
(117, '', 1, 'Super Admin', 'admin.master@gmail.com', '09999999998', '$2y$10$BPqCWs7O4CGlEA0JELNAjuEYBeJJed37RNzJycP7KggjzVdU1Sy1.', 'female', '', '', '', 'Super Admin', '', NULL, '2025-05-23 10:53:00', '2025-05-23 11:16:00', '682fd5326eaeb-stock-photo-beautiful-teenage-girl.jpg', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `add_facility_management`
--
ALTER TABLE `add_facility_management`
  ADD PRIMARY KEY (`add_facility_id`);

--
-- Indexes for table `add_room_management`
--
ALTER TABLE `add_room_management`
  ADD PRIMARY KEY (`add_room_id`);

--
-- Indexes for table `admin_reset`
--
ALTER TABLE `admin_reset`
  ADD PRIMARY KEY (`admin_reset_id`);

--
-- Indexes for table `compose_messages`
--
ALTER TABLE `compose_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `declined_bookings`
--
ALTER TABLE `declined_bookings`
  ADD PRIMARY KEY (`dec_id`);

--
-- Indexes for table `declined_facility`
--
ALTER TABLE `declined_facility`
  ADD PRIMARY KEY (`dec_fa_id`);

--
-- Indexes for table `facility_reservation`
--
ALTER TABLE `facility_reservation`
  ADD PRIMARY KEY (`facility_id`);

--
-- Indexes for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_setting`
--
ALTER TABLE `general_setting`
  ADD PRIMARY KEY (`web_id`);

--
-- Indexes for table `general_setting_section2`
--
ALTER TABLE `general_setting_section2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_setting_section3`
--
ALTER TABLE `general_setting_section3`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_setting_section4`
--
ALTER TABLE `general_setting_section4`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_setting_section5`
--
ALTER TABLE `general_setting_section5`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_setting_section6`
--
ALTER TABLE `general_setting_section6`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gen_set`
--
ALTER TABLE `gen_set`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_tbl`
--
ALTER TABLE `notification_tbl`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `room_reservation`
--
ALTER TABLE `room_reservation`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `settings_tbl`
--
ALTER TABLE `settings_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_notification_tbl`
--
ALTER TABLE `user_notification_tbl`
  ADD PRIMARY KEY (`user_notif_id`);

--
-- Indexes for table `user_tbl`
--
ALTER TABLE `user_tbl`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `add_facility_management`
--
ALTER TABLE `add_facility_management`
  MODIFY `add_facility_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `add_room_management`
--
ALTER TABLE `add_room_management`
  MODIFY `add_room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `admin_reset`
--
ALTER TABLE `admin_reset`
  MODIFY `admin_reset_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `compose_messages`
--
ALTER TABLE `compose_messages`
  MODIFY `message_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `declined_bookings`
--
ALTER TABLE `declined_bookings`
  MODIFY `dec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `declined_facility`
--
ALTER TABLE `declined_facility`
  MODIFY `dec_fa_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `facility_reservation`
--
ALTER TABLE `facility_reservation`
  MODIFY `facility_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  MODIFY `feedback_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `general_setting`
--
ALTER TABLE `general_setting`
  MODIFY `web_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `general_setting_section2`
--
ALTER TABLE `general_setting_section2`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `general_setting_section3`
--
ALTER TABLE `general_setting_section3`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `general_setting_section4`
--
ALTER TABLE `general_setting_section4`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `general_setting_section5`
--
ALTER TABLE `general_setting_section5`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `general_setting_section6`
--
ALTER TABLE `general_setting_section6`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `gen_set`
--
ALTER TABLE `gen_set`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notification_tbl`
--
ALTER TABLE `notification_tbl`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `room_reservation`
--
ALTER TABLE `room_reservation`
  MODIFY `room_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `settings_tbl`
--
ALTER TABLE `settings_tbl`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_notification_tbl`
--
ALTER TABLE `user_notification_tbl`
  MODIFY `user_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user_tbl`
--
ALTER TABLE `user_tbl`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
