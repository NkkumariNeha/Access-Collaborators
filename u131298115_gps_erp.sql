-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 14, 2026 at 05:09 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u131298115_gps_erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `exam_type`
--

CREATE TABLE `exam_type` (
  `id` int(11) NOT NULL,
  `exam_type` varchar(100) DEFAULT NULL,
  `session` varchar(20) DEFAULT NULL,
  `date_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_type`
--

INSERT INTO `exam_type` (`id`, `exam_type`, `session`, `date_time`, `status`) VALUES
(1, 'final exam 2025', '2025-26', '2026-02-27 11:44:49.000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `final_exam_2025`
--

CREATE TABLE `final_exam_2025` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(30) NOT NULL,
  `exam_id` bigint(20) NOT NULL,
  `session` varchar(20) NOT NULL,
  `class` varchar(20) NOT NULL,
  `hindi` varchar(100) NOT NULL,
  `english` varchar(100) NOT NULL,
  `math` varchar(100) NOT NULL,
  `drowing` varchar(100) NOT NULL,
  `evs` varchar(100) NOT NULL,
  `science` varchar(100) NOT NULL,
  `sst` varchar(100) NOT NULL,
  `gk` varchar(100) NOT NULL,
  `computer` varchar(100) NOT NULL,
  `game` varchar(50) NOT NULL,
  `handcrafted` varchar(100) NOT NULL,
  `sanskrit` varchar(100) NOT NULL,
  `urdu` varchar(100) NOT NULL,
  `naitik_shiksha_and_samayanye_gyan` varchar(100) NOT NULL,
  `no_of_days` int(11) NOT NULL,
  `total_days` int(11) NOT NULL,
  `rank` int(11) NOT NULL,
  `remaks` varchar(100) NOT NULL,
  `date_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL,
  `date_of_issue` timestamp(6) NOT NULL,
  `print_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `final_exam_2025`
--

INSERT INTO `final_exam_2025` (`id`, `reg_no`, `exam_id`, `session`, `class`, `hindi`, `english`, `math`, `drowing`, `evs`, `science`, `sst`, `gk`, `computer`, `game`, `handcrafted`, `sanskrit`, `urdu`, `naitik_shiksha_and_samayanye_gyan`, `no_of_days`, `total_days`, `rank`, `remaks`, `date_time`, `status`, `date_of_issue`, `print_status`) VALUES
(1, 'GPS2026580', 1, '2025-26', 'KG 1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, '', '2026-02-27 11:45:10.000000', 1, '2026-02-27 11:54:41.000000', 'Printed'),
(2, 'GPS2026539', 1, '2025-26', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, '', '2026-02-27 22:57:36.000000', 1, '0000-00-00 00:00:00.000000', '');

-- --------------------------------------------------------

--
-- Table structure for table `jwt_blacklist`
--

CREATE TABLE `jwt_blacklist` (
  `id` int(11) NOT NULL,
  `token` text NOT NULL,
  `logout_time` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jwt_blacklist`
--

INSERT INTO `jwt_blacklist` (`id`, `token`, `logout_time`) VALUES
(1, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJzY2hvb2wtZXJwIiwiaWF0IjoxNzcyMjAzOTQyLCJleHAiOjE3NzIyMTExNDIsInN1YiI6MSwidXNlcm5hbWUiOiJtZGFzaHJhZjkxMzVAZ21haWwuY29tIiwibmFtZSI6IkFzcmFmIEFsaSBCYWx5YXZpIiwicm9sZSI6ImFkbWluIiwicm9sZV9pZCI6IjAifQ.35rKr7BssS6qEFM7hbJZkdaUROiSxwEBClo-mmPmf70', '2026-02-27 14:52:33'),
(2, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJzY2hvb2wtZXJwIiwiaWF0IjoxNzcyMjEyOTkwLCJleHAiOjE3NzIyMjAxOTAsInN1YiI6MSwidXNlcm5hbWUiOiJtZGFzaHJhZjkxMzVAZ21haWwuY29tIiwibmFtZSI6IkFzcmFmIEFsaSBCYWx5YXZpIiwicm9sZSI6ImFkbWluIiwicm9sZV9pZCI6IjAifQ.1vpDOz9P49UeRFEHXwONT8iEk3BwZwlmmkiZi-aQygw', '2026-02-27 17:31:57'),
(3, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJzY2hvb2wtZXJwIiwiaWF0IjoxNzcyMjU0MjQzLCJleHAiOjE3NzIyNjE0NDMsInN1YiI6MSwidXNlcm5hbWUiOiJtZGFzaHJhZjkxMzVAZ21haWwuY29tIiwibmFtZSI6IkFzcmFmIEFsaSBCYWx5YXZpIiwicm9sZSI6ImFkbWluIiwicm9sZV9pZCI6IjAifQ.tug9kAwkHslhCxtKz-JxzcNYRI05wVU5fKWPA2JAm5E', '2026-02-28 05:44:15'),
(4, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJzY2hvb2wtZXJwIiwiaWF0IjoxNzczMjQ1Mjc5LCJleHAiOjE3NzMyNTI0NzksInN1YiI6MSwidXNlcm5hbWUiOiJtZGFzaHJhZjkxMzVAZ21haWwuY29tIiwibmFtZSI6IkFzcmFmIEFsaSBCYWx5YXZpIiwicm9sZSI6ImFkbWluIiwicm9sZV9pZCI6IjAifQ.Kzgh3R2hFjv611T2EKmmHDF0S_nTEUC_fXahKJH0QD8', '2026-03-11 16:10:12'),
(5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJzY2hvb2wtZXJwIiwiaWF0IjoxNzc1MzI0NzQ0LCJleHAiOjE3NzUzMzE5NDQsInN1YiI6MSwidXNlcm5hbWUiOiJtZGFzaHJhZjkxMzVAZ21haWwuY29tIiwibmFtZSI6IkFzcmFmIEFsaSBCYWx5YXZpIiwicm9sZSI6ImFkbWluIiwicm9sZV9pZCI6IjAifQ.w14u8W6O8r0qu71QbO-Yh2ok29MVypu4yYP9BchLDAg', '2026-04-04 17:51:05');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `mname` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `altmobile` bigint(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `bgroup` varchar(2) NOT NULL,
  `adhar` bigint(20) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `parmanent_address` longtext NOT NULL,
  `present_address` longtext NOT NULL,
  `class` varchar(20) NOT NULL,
  `section` varchar(10) NOT NULL,
  `roll` int(11) NOT NULL,
  `registration_date` timestamp(6) NOT NULL,
  `admission_date` timestamp(6) NOT NULL,
  `registration_fee` int(11) NOT NULL,
  `session` varchar(20) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `parents_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `reg_no`, `name`, `fname`, `mname`, `dob`, `mobile`, `altmobile`, `email`, `bgroup`, `adhar`, `gender`, `religion`, `category`, `parmanent_address`, `present_address`, `class`, `section`, `roll`, `registration_date`, `admission_date`, `registration_fee`, `session`, `image`, `status`, `parents_id`) VALUES
(1, 'GPS2026580', 'asraf ali', 'shabbir ansari', 'test', '2000-10-10', 9135467672, 0, 'mdashraf9135@gmail.com', 'na', 222222222222, 'male', 'islam', 'other', 'Deoria West Baliya', 'Deoria West Baliya', 'KG 1', 'A', 1, '2026-02-27 09:56:16.000000', '2026-02-27 09:58:24.000000', 500, '2025-26', '69a16a4035a5a_8c6240f6-6e1b-4078-85f8-76ced3c7fb98-removebg-preview (1).png', 1, 0),
(2, 'GPS2026539', 'test', 'test', 'test', '2025-10-01', 9987654323, 0, 'test@test.com', 'A+', 111111111111, 'male', 'islam', 'st', 'test', 'test', '1', 'A', 11, '2026-02-27 22:55:40.000000', '2026-02-28 22:56:48.000000', 100, '2025-26', '69a1d394473cb_logo.jpg', 1, 0),
(3, 'GPS2026855', 'demo', 'demo', 'demo', '2005-11-11', 9576437340, 1221111111, 'demo@gamil.com', 'a+', 111111111111, 'male', 'hindu', 'sc', 'Shreerampur', 'Shreerampur', '1', 'A', 10, '2026-03-10 20:13:00.000000', '2026-03-10 20:15:56.000000', 0, '2025-26', '69b02df4a28ee_WhatsApp Image 2026-03-07 at 12.39.19 PM.jpeg', 1, 0),
(4, 'GPS2026219', 'Vivek Kumar ', 'Rakesh Kumar ', 'Lakshmi kumari ', '2013-11-21', 9113347493, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Bangra patti ', 'Village Bangra patti ', '4', 'A', 2, '2026-03-15 11:58:37.000000', '2026-03-15 12:02:32.000000', 0, '2025-26', '69b65195026df_17735559765412726655407966576777.jpg', 1, 0),
(5, 'GPS2026997', 'Aryan Kumar ', 'Sudhir Ray', 'T', '2014-03-16', 9801862412, 0, 'rakesh997354@gmail.com', 'B', 0, 'male', 'hindu', 'obc', 'Village Kashichhapra ', 'Village Kashichhapra ', '4', '', 0, '2026-03-16 12:37:48.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7ac44bf397_17736444525022036969718477616238.jpg', 0, 0),
(6, 'GPS2026790', 'Ayushi Kumari ', 'Sudhir Ray', 'T', '2016-03-16', 9801862412, 0, 'rakesh997354@gmail.com', 'B', 0, 'female', 'hindu', 'obc', 'Village Kashichhapra ', 'Village Kashichhapra ', '3', '', 0, '2026-03-16 12:42:27.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7ad5be33a9_17736450120092949876112202101612.jpg', 0, 0),
(7, 'GPS2026930', 'Rohan KUMAR ', 'RAKESH Thakur ', 'Mamta devi', '2015-03-16', 9113347493, 0, 'rakesh997354@gmail.com', 'B', 0, 'male', 'hindu', 'st', 'Village Kashichhapra ', 'Village Kashichhapra ', '3', '', 0, '2021-03-16 12:47:54.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7aea27cc0b_17736453518027947653774480015575.jpg', 0, 0),
(8, 'GPS2026624', 'Chhoty Kumari ', 'Ranjeet Chaudhary ', 'Babita  devi', '2016-03-03', 9939322661, 0, 'rakesh997354@gmail.com', 'A', 0, 'female', 'hindu', 'obc', 'Village Srirampur chowk Muz ', 'Village Srirampur chowk Muz ', '2', '', 0, '2026-03-01 12:52:24.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7afb0e04a7_17736456592923943406043264405840.jpg', 0, 0),
(9, 'GPS2026238', 'Shreya Kumari ', 'Ramesh Tiwari ', 'Pinki devi', '2016-03-01', 9771096652, 0, 'rakesh997354@gmail.com', 'B', 0, 'female', 'hindu', 'general', 'Village Madhopur [Madhu] Muz. ', 'Village Madhopur [Madhu] Muz. ', '3', '', 0, '2026-03-01 12:56:38.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7b0aef3099_17736459010934514193190033264264.jpg', 0, 0),
(10, 'GPS2026995', 'Saksham KUMAR ', 'Ramesh Tiwari ', 'Pinki devi', '2016-03-31', 9771096652, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'general', 'Village Madhopur Madhu Muz.', 'Village Madhopur Madhu Muz.', '1', '', 0, '2026-03-01 13:00:14.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7b1860982a_17736461124357986761950290926726.jpg', 0, 0),
(11, 'GPS2026137', 'Anshu KUMARI ', 'Umesh ray ', 'Ranju devi ', '2014-03-01', 7250186676, 0, 'rakesh997354@gmail.com', 'B', 0, 'female', 'hindu', 'obc', 'Village Srisiya jagdish Muz.', 'Village Srisiya jagdish Muz.', '2', '', 0, '2026-03-01 13:04:49.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7b2993e99c_17736464105143791734432447573049.jpg', 0, 0),
(12, 'GPS2026398', 'Ujjval KUMAR ', 'Umesh ray ', 'Ranju devi ', '2017-03-01', 7250186676, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Srisiya Jagdish Muz ', 'Village Srisiya Jagdish Muz ', '2', '', 0, '2026-03-01 13:07:58.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7b356d4404_17736465720932178496131879134181.jpg', 0, 0),
(13, 'GPS2026371', 'Anmol KUMAR ', 'Ravindra RAY ', 'Poonam devi ', '2014-03-01', 7030657881, 0, 'rakesh997354@gmail.com', 'B', 0, 'male', 'hindu', 'obc', 'Village Srisiya Jagdish Muz. ', 'Village Srisiya Jagdish Muz. ', '4', '', 0, '2026-03-01 13:11:43.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7b437a1aa5_17736468089028138178521999889895.jpg', 0, 0),
(14, 'GPS2026506', 'Dipanshu KUMAR ', 'Ravindra RAY ', 'Poonam devi ', '2015-03-01', 7030657881, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Srisiya Jagdish Muz. ', 'Village Srisiya Jagdish Muz. ', '2', '', 0, '2026-03-01 13:14:51.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7b4f3cdf9a_17736470228056496107836587095443.jpg', 0, 0),
(15, 'GPS2026538', 'Niranjan Kumar ', 'Birendra Thakur ', 'Sarita devi', '2013-03-01', 9113347493, 0, 'rakesh997354@gmail.com', 'B', 0, 'male', 'hindu', 'st', 'Village Srisiya Jagdish Muz. ', 'Village Srisiya Jagdish Muz. ', '4', '', 0, '2026-03-01 13:37:13.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7ba312db9a_17736483396462369750186830035468.jpg', 0, 0),
(16, 'GPS2026989', 'Shivam KUMAR ', 'Birendra Thakur ', 'Sarita devi', '2015-03-16', 9113347493, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'st', 'Village Srisiya Jagdish Muz. ', 'Village Srisiya Jagdish Muz. ', '2', '', 0, '2026-03-01 13:40:30.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7baf610694_17736485476659059247401795896912.jpg', 0, 0),
(17, 'GPS2026547', 'Sonakshi kumari ', 'Arun Mahto ', 'Renu DEVI ', '2015-03-01', 9572688098, 0, 'rakesh997354@gmail.com', 'B', 0, 'female', 'hindu', 'obc', 'Village Madhopur Madhu Muz. ', 'Village Madhopur Madhu Muz. ', '3', '', 0, '2026-03-01 13:45:01.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7bc0547201_17736488226902696260907571983506.jpg', 0, 0),
(18, 'GPS2026287', 'Aish KUMAR ', 'Sanjay RAY ', 'Pinki devi', '2016-03-16', 9113347493, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Srisiya Jagdish Muz. ', 'Village Srisiya Jagdish Muz. ', '2', '', 0, '2026-03-01 13:48:17.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7bcc977545_1773649024380777976626386375073.jpg', 0, 0),
(19, 'GPS2026167', 'Varsha Kumari ', 'Rakesh Kumar ', 'Lakshmi kumari ', '2016-08-09', 9113347493, 0, 'rakesh997354@gmail.com', 'B', 0, 'female', 'hindu', 'obc', 'Village Bangra patti Muz. ', 'Village Bangra patti Muz. ', '2', '', 0, '2026-03-01 13:51:23.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7bd83d3e39_17736492013272386235763893928087.jpg', 0, 0),
(20, 'GPS2026650', 'Vishal KUMAR ', 'Rakesh Kumar ', 'Lakshmi kumari ', '2018-10-20', 9113347493, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Bangra patti Muz. ', 'Village Bangra patti Muz. ', 'ukg', '', 0, '2026-03-01 14:01:25.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7bfdd7b283_1773649424488658667963532913964.jpg', 0, 0),
(21, 'GPS2026454', 'Sugan Kumari ', 'Sanjay RAY ', 'Pinki devi', '2015-03-16', 9113347493, 0, 'rakesh997354@gmail.com', 'B', 0, 'female', 'hindu', 'obc', 'Srisiya Jagdish Muz.', 'Srisiya Jagdish Muz.', '1', '', 0, '2026-03-01 14:05:27.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69b7c0cf2ffa9_17736500594464247884139605124513.jpg', 0, 0),
(22, 'GPS2026485', 'Rishu raj', 'Santosh RAY ', 'Rina devi ', '2014-03-24', 7091670559, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Srisiya jagdish', 'Village Srisiya jagdish', '2', '', 0, '2026-03-24 19:58:04.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69c29f74a27d4_17743623803153918636095542906547.jpg', 0, 0),
(23, 'GPS2026865', 'Kishan KUMAR ', 'Santosh RAY ', 'Rina devi ', '2016-03-24', 7091670559, 0, 'rakesh997354@gmail.com', 'B', 0, 'male', 'hindu', 'obc', 'Village Srisiya Jagdish ', 'Village Srisiya Jagdish ', 'ukg', '', 0, '2026-03-24 20:02:01.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69c2a06135d08_17743626172898638771690140803184.jpg', 0, 0),
(24, 'GPS2026807', 'Ashok Kumar ', 'Raju Mahto ', 'Manju devi ', '2015-03-24', 9931126741, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village  Madhopur Madhu', 'Village  Madhopur Madhu', 'ukg', '', 0, '2026-03-24 20:10:44.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69c2a26c871fa_17743628462806074865089685892228.jpg', 0, 0),
(25, 'GPS2026593', 'Saurya KUMAR ', 'Sanjeet singh', 'Niddhi Kumari ', '2015-03-24', 9771777612, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'general', 'Village Srirampur ', 'Village Srirampur ', 'ukg', '', 0, '2026-03-24 20:17:57.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69c2a41d8ea09_17743634760186393144555893264008.jpg', 0, 0),
(26, 'GPS2026623', 'Ashutosh KUMAR ', 'Indal Mahto ', 'LALITA devi ', '2016-03-24', 7294079490, 0, 'rakesh997354@gmail.com', 'A', 0, 'male', 'hindu', 'obc', 'Village Srirampur ', 'Village Srirampur ', '2', '', 0, '2026-03-24 20:26:13.000000', '0000-00-00 00:00:00.000000', 0, '2025-26', '69c2a60db562a_17743638462425354036046689330459.jpg', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `registration_02_10_2025`
--

CREATE TABLE `registration_02_10_2025` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `mname` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `altmobile` bigint(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `bgroup` varchar(2) NOT NULL,
  `adhar` bigint(20) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `parmanent_address` longtext NOT NULL,
  `present_address` longtext NOT NULL,
  `class` varchar(20) NOT NULL,
  `section` varchar(10) NOT NULL,
  `roll` int(11) NOT NULL,
  `registration_date` timestamp(6) NOT NULL,
  `admission_date` timestamp(6) NOT NULL,
  `registration_fee` int(11) NOT NULL,
  `session` varchar(20) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `parents_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_demand`
--

CREATE TABLE `tbl_demand` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `session` varchar(20) NOT NULL,
  `tution_fee` bigint(20) NOT NULL,
  `transport_and_other_fee` bigint(20) NOT NULL,
  `back_dues` bigint(20) NOT NULL,
  `other_fee` varchar(500) NOT NULL,
  `total` bigint(20) NOT NULL,
  `paid` bigint(20) NOT NULL,
  `advance_month` int(11) NOT NULL,
  `advance_amount` bigint(20) NOT NULL,
  `discount` bigint(20) NOT NULL,
  `rest_dues` bigint(20) NOT NULL,
  `month_year` varchar(30) NOT NULL,
  `date_and_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL,
  `print_status` enum('Not Printed','Printed','Reprinted') DEFAULT 'Not Printed',
  `print_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_demand`
--

INSERT INTO `tbl_demand` (`id`, `student_id`, `reg_no`, `session`, `tution_fee`, `transport_and_other_fee`, `back_dues`, `other_fee`, `total`, `paid`, `advance_month`, `advance_amount`, `discount`, `rest_dues`, `month_year`, `date_and_time`, `status`, `print_status`, `print_count`) VALUES
(1, 1, 'GPS2026580', '2025-26', 500, 100, 0, '', 600, 0, 0, 0, 0, 0, 'February 2026', '2026-02-27 09:58:35.000000', 1, 'Not Printed', 0),
(2, 2, 'GPS2026539', '2025-26', 100, 100, 0, '', 200, 100, 0, 0, 0, 100, 'February 2026', '2026-02-27 22:57:59.000000', 1, 'Not Printed', 0),
(3, 1, 'GPS2026580', '2025-26', 500, 100, 0, 'Back Due 600', 1200, 500, 0, 0, 0, 700, 'March 2026', '2026-03-09 21:31:22.000000', 1, 'Not Printed', 0),
(4, 2, 'GPS2026539', '2025-26', 100, 100, 0, 'Back Due 100', 300, 0, 0, 0, 0, 0, 'March 2026', '2026-03-09 21:31:22.000000', 1, 'Not Printed', 0),
(5, 3, 'GPS2026855', '2025-26', 400, 300, 0, '', 700, 0, 0, 0, 0, 0, 'March 2026', '2026-03-10 20:20:21.000000', 1, 'Not Printed', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_demand_copy`
--

CREATE TABLE `tbl_demand_copy` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `session` varchar(20) NOT NULL,
  `tution_fee` bigint(20) NOT NULL,
  `transport_and_other_fee` bigint(20) NOT NULL,
  `back_dues` bigint(20) NOT NULL,
  `other_fee` varchar(500) NOT NULL,
  `total` bigint(20) NOT NULL,
  `paid` bigint(20) NOT NULL,
  `advance_month` int(11) NOT NULL,
  `advance_amount` bigint(20) NOT NULL,
  `discount` bigint(20) NOT NULL,
  `rest_dues` bigint(20) NOT NULL,
  `month_year` varchar(30) NOT NULL,
  `date_and_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL,
  `print_status` enum('Not Printed','Printed','Reprinted') DEFAULT 'Not Printed',
  `print_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fees`
--

CREATE TABLE `tbl_fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `session` varchar(20) NOT NULL,
  `tution_fee` bigint(20) NOT NULL,
  `transport_and_other_fee` bigint(20) NOT NULL,
  `back_dues` bigint(20) NOT NULL,
  `total` bigint(20) NOT NULL,
  `month_year` varchar(20) NOT NULL,
  `date_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_fees`
--

INSERT INTO `tbl_fees` (`id`, `student_id`, `reg_no`, `session`, `tution_fee`, `transport_and_other_fee`, `back_dues`, `total`, `month_year`, `date_time`, `status`) VALUES
(1, 1, 'GPS2026580', '2025-26', 500, 100, 0, 600, 'February 2026', '2026-02-27 09:58:24.000000', 1),
(2, 2, 'GPS2026539', '2025-26', 100, 100, 0, 200, 'February 2026', '2026-02-27 22:56:48.000000', 1),
(3, 3, 'GPS2026855', '2025-26', 400, 300, 0, 700, 'March 2026', '2026-03-10 20:15:56.000000', 1),
(4, 4, 'GPS2026219', '2025-26', 350, 0, 0, 350, 'February 2026', '2026-03-15 12:02:32.000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fees_copy`
--

CREATE TABLE `tbl_fees_copy` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `session` varchar(20) NOT NULL,
  `tution_fee` bigint(20) NOT NULL,
  `transport_and_other_fee` bigint(20) NOT NULL,
  `back_dues` bigint(20) NOT NULL,
  `total` bigint(20) NOT NULL,
  `month_year` varchar(20) NOT NULL,
  `date_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_parents`
--

CREATE TABLE `tbl_parents` (
  `id` int(11) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `fphone` bigint(20) NOT NULL,
  `femail` varchar(30) NOT NULL,
  `fadhar` varchar(30) NOT NULL,
  `foccupation` varchar(30) NOT NULL,
  `fdesignation` varchar(20) NOT NULL,
  `department` varchar(30) NOT NULL,
  `monthly_income` varchar(20) NOT NULL,
  `fimage` varchar(300) NOT NULL,
  `mname` varchar(20) NOT NULL,
  `mphone` bigint(20) NOT NULL,
  `madhar` varchar(10) NOT NULL,
  `moocupation` varchar(20) NOT NULL,
  `mdesignation` varchar(30) NOT NULL,
  `mdepartment` varchar(20) NOT NULL,
  `m_monthly_income` varchar(20) NOT NULL,
  `mimgage` varchar(300) NOT NULL,
  `present_address` longtext NOT NULL,
  `parmanent_adress` longtext NOT NULL,
  `no_of_student` int(11) NOT NULL,
  `student_reg_no` int(11) NOT NULL,
  `emergency_contact_person` bigint(20) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `relation` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payments`
--

CREATE TABLE `tbl_payments` (
  `id` int(11) NOT NULL,
  `demand_id` bigint(20) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `student_id` bigint(20) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `session` varchar(20) NOT NULL,
  `total_amount` bigint(20) NOT NULL,
  `month_year` varchar(30) NOT NULL,
  `no_of_advance_month` int(11) NOT NULL,
  `advance_amount` bigint(20) NOT NULL,
  `discount_amount` bigint(20) NOT NULL,
  `grant_total` bigint(20) NOT NULL,
  `paid_amount` bigint(20) NOT NULL,
  `rest_dues` bigint(20) NOT NULL,
  `paid_by` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_by` varchar(50) DEFAULT NULL,
  `check_no` varchar(40) NOT NULL,
  `payment_status` varchar(20) NOT NULL,
  `date_and_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_payments`
--

INSERT INTO `tbl_payments` (`id`, `demand_id`, `reg_no`, `student_id`, `invoice_no`, `session`, `total_amount`, `month_year`, `no_of_advance_month`, `advance_amount`, `discount_amount`, `grant_total`, `paid_amount`, `rest_dues`, `paid_by`, `transaction_id`, `payment_by`, `check_no`, `payment_status`, `date_and_time`, `status`) VALUES
(1, 2, 'GPS2026539', 2, 'INV270226549', '2025-26', 200, 'February 2026', 0, 0, 0, 200, 100, 100, 'online', 'test', '', '', '', '2026-02-27 22:58:46.000000', 0),
(2, 3, 'GPS2026580', 1, 'INV100326184', '2025-26', 1200, 'March 2026', 0, 0, 0, 1200, 500, 700, 'cash', '', 'Father', '', '', '2026-03-10 20:27:18.000000', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payments_copy`
--

CREATE TABLE `tbl_payments_copy` (
  `id` int(11) NOT NULL,
  `demand_id` bigint(20) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `student_id` bigint(20) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `session` varchar(20) NOT NULL,
  `total_amount` bigint(20) NOT NULL,
  `month_year` varchar(30) NOT NULL,
  `no_of_advance_month` int(11) NOT NULL,
  `advance_amount` bigint(20) NOT NULL,
  `discount_amount` bigint(20) NOT NULL,
  `grant_total` bigint(20) NOT NULL,
  `paid_amount` bigint(20) NOT NULL,
  `rest_dues` bigint(20) NOT NULL,
  `paid_by` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_by` varchar(50) DEFAULT NULL,
  `check_no` varchar(40) NOT NULL,
  `payment_status` varchar(20) NOT NULL,
  `date_and_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_question_paper`
--

CREATE TABLE `tbl_question_paper` (
  `id` int(11) NOT NULL,
  `class` varchar(50) NOT NULL,
  `section` varchar(10) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `session` varchar(10) NOT NULL,
  `exam_type` varchar(100) NOT NULL,
  `full_marks` int(11) NOT NULL,
  `question` longtext NOT NULL,
  `time` varchar(10) NOT NULL,
  `date_of_examination` date NOT NULL,
  `date_and_time` timestamp(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_question_paper`
--

INSERT INTO `tbl_question_paper` (`id`, `class`, `section`, `subject`, `session`, `exam_type`, `full_marks`, `question`, `time`, `date_of_examination`, `date_and_time`, `status`) VALUES
(1, 'KG 1', 'all', 'English', '2025-26', 'Final Exam 2025', 100, '<p>What is this</p>', '1', '2026-02-27', '2026-02-27 11:48:21.000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `pass` varchar(100) DEFAULT NULL,
  `created_at` datetime(6) NOT NULL,
  `updated_at` datetime(6) NOT NULL,
  `role` enum('admin','teacher','student','accountant','admission executive','examination executive') NOT NULL,
  `class` varchar(20) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `username`, `pass`, `created_at`, `updated_at`, `role`, `class`, `status`) VALUES
(1, '0', 'Asraf Ali Balyavi', 'mdashraf9135@gmail.com', '$2y$10$5T2NEVbIKUBwPgLM3UplueJDDCi/qcn3hOE.c0zpoXO0yj6YBNzi.', '2025-08-22 05:09:45.000000', '0000-00-00 00:00:00.000000', 'admin', '', 1),
(2, '0', 'Golden Public School', 'kumarrakesh10021991@gmail.com', '$2y$10$ZPBCnff5MhKWVQlazGTHteuiSU99l3Q8/MhKHTKG4axVLIlXIwbHy', '2026-02-28 10:22:08.000000', '0000-00-00 00:00:00.000000', 'admin', '', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `exam_type`
--
ALTER TABLE `exam_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `final_exam_2025`
--
ALTER TABLE `final_exam_2025`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_exam` (`reg_no`,`session`,`exam_id`);

--
-- Indexes for table `jwt_blacklist`
--
ALTER TABLE `jwt_blacklist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_reg_session` (`reg_no`,`session`);

--
-- Indexes for table `registration_02_10_2025`
--
ALTER TABLE `registration_02_10_2025`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_reg_session` (`reg_no`,`session`);

--
-- Indexes for table `tbl_demand`
--
ALTER TABLE `tbl_demand`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_demand_copy`
--
ALTER TABLE `tbl_demand_copy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_fees`
--
ALTER TABLE `tbl_fees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fee_entry` (`reg_no`,`session`);

--
-- Indexes for table `tbl_fees_copy`
--
ALTER TABLE `tbl_fees_copy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fee_entry` (`reg_no`,`session`);

--
-- Indexes for table `tbl_parents`
--
ALTER TABLE `tbl_parents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email` (`femail`);

--
-- Indexes for table `tbl_payments`
--
ALTER TABLE `tbl_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_payments_copy`
--
ALTER TABLE `tbl_payments_copy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_question_paper`
--
ALTER TABLE `tbl_question_paper`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exam_type`
--
ALTER TABLE `exam_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `final_exam_2025`
--
ALTER TABLE `final_exam_2025`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jwt_blacklist`
--
ALTER TABLE `jwt_blacklist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `registration_02_10_2025`
--
ALTER TABLE `registration_02_10_2025`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_demand`
--
ALTER TABLE `tbl_demand`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_demand_copy`
--
ALTER TABLE `tbl_demand_copy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_fees`
--
ALTER TABLE `tbl_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_fees_copy`
--
ALTER TABLE `tbl_fees_copy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_parents`
--
ALTER TABLE `tbl_parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payments`
--
ALTER TABLE `tbl_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_payments_copy`
--
ALTER TABLE `tbl_payments_copy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_question_paper`
--
ALTER TABLE `tbl_question_paper`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
