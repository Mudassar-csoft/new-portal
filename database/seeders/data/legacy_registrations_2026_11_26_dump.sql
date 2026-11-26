-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 26, 2026 at 09:33 AM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u800447295_career_olda`
--

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `registration_number` varchar(255) NOT NULL,
  `primary_contact` varchar(255) NOT NULL,
  `guardian_name` varchar(255) NOT NULL,
  `guardian_contact` varchar(255) NOT NULL,
  `cnic` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `education` varchar(255) NOT NULL,
  `remarks` varchar(5000) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `campus_id` bigint(20) UNSIGNED NOT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `name`, `user_id`, `registration_number`, `primary_contact`, `guardian_name`, `guardian_contact`, `cnic`, `email`, `address`, `dob`, `gender`, `education`, `remarks`, `created_at`, `updated_at`, `campus_id`, `lead_id`, `status`) VALUES
(3133, 'Alishba Ubaid', 77, 'CIFSD06-1224-01', '03035921117', 'M Ubaid', 'NA', '9040301941857', 'nadiasheikh00@gmail.com', 'P 528 D Naumat colony no 1 FSD', '2007-10-06', 'Female', 'NA', 'C4 admission', '2024-12-13 07:23:04', '2025-01-01 10:35:06', 20, 9601, 'Enrolled'),
(3134, 'Hira Shafique', 77, 'CIFSD06-1224-02', '03236601699', 'Muhammad Ashraf', '03417827802', '3740534884354', 'nabeela.ashraf@gmail.com', 'GulistaN colony fsd', '2005-06-05', 'Male', 'NA', 'Akti Student', '2024-12-13 11:25:56', '2024-12-13 11:36:50', 20, 9605, 'Enrolled'),
(3135, 'Muhammad Faizan', 77, 'CIFSD06-1224-03', '03428334129', 'Muhammad Ashraf', '03428334129', '3310075926587', 'nabeela.ashraf@gmail.com', 'Gulistan colony fsd', '2006-06-05', 'Male', 'NA', 'Akti student', '2024-12-13 11:38:34', '2024-12-13 11:39:25', 20, 9620, 'Enrolled'),
(3136, 'Muhammad Ramzan', 77, 'CIFSD06-1224-04', '03001057115', 'Arif Ali', '03001057115', '3310380488417', 'themuhammadramzan@gmail.com', 'Rao Khan FSD', '2003-08-25', 'Male', 'NA', 'Akti student', '2024-12-13 11:43:59', '2024-12-13 11:48:40', 20, 9621, 'Enrolled'),
(3137, 'Syed Hamza Bukhari', 77, 'CIFSD06-1224-05', '03068497100', 'Arshad Hussain shah', '03126688040', '3310438885849', 'hamza.syed394@gmail.com', 'Housing colony jaranwala', '2002-04-30', 'Male', 'fsc', 'Akti student', '2024-12-13 11:51:12', '2024-12-13 11:51:48', 20, 9623, 'Enrolled'),
(3138, 'Sadia Waheed', 77, 'CIFSD06-1224-06', '03478493083', 'Junaid Shahid', '03478493081', '3610108833624', 'sadiawaheed0@gmail.com', 'jahania khanewal', '2000-01-10', 'Male', 'NA', '03478493081 num change', '2024-12-13 11:54:29', '2024-12-13 11:55:35', 20, 9624, 'Enrolled'),
(3139, 'Sufyan Asif', 77, 'CIFSD06-1224-07', '03081056276', 'Asif mehmood', '03081056276', '3310411136225', 'sufyanasif@gmail.com', 'nayab colony', '1988-03-18', 'Male', 'bsc', 'Akti student', '2024-12-13 11:57:25', '2024-12-13 11:58:10', 20, 9626, 'Enrolled'),
(3140, 'Savera', 77, 'CIFSD06-1224-08', '03337119382', 'Faraz ahmed', '03337119382', '4180205967994', 'savera.memon07@gmail.com', 'Madina town fsd', '1999-10-30', 'Female', 'Bachelor', 'akti student', '2024-12-13 12:00:05', '2024-12-13 12:01:41', 20, 9627, 'Enrolled'),
(3141, 'Zaid Akram', 80, 'CIFSD06-1224-08-2', '03271887000', 'M. Akram', '03072971987', '3550302135479', 'zaidakram20@gmail.com', 'Sangla hill', '2005-08-14', 'Male', 'BS', 'done', '2024-12-13 12:01:57', '2024-12-14 07:01:12', 20, 9625, 'Enrolled'),
(3142, 'Samiullah', 77, 'CIFSD06-1224-09', '03294258610', 'Maqsood Ahmad', '03294258610', '3310320172219', 'bluelush504@gmail.com', 'Jaranwala road', '2004-06-05', 'Male', 'BA', 'akti student', '2024-12-13 12:03:52', '2024-12-13 12:04:39', 20, 9629, 'Enrolled'),
(3143, 'Muzalfa', 80, 'CIFSD06-1224-11', '03284765682', 'Mashooq Hussain', '03284765682', '3330359357714', 'muzalfahussain0@gmail.com', 'Asaish Girls Hostel', '2003-12-13', 'Female', 'BS', 'Done', '2024-12-13 12:06:04', '2024-12-14 07:54:03', 20, 9649, 'Enrolled'),
(3144, 'Shaista', 77, 'CIFSD06-1224-11-2', '03354139225', 'Adnan', '03118816172', '3310243552496', 'shaistaadnan8383449@gmail.com', 'mirpur azad kashmir', '2000-12-11', 'Female', 'Bachelor', 'akti student', '2024-12-13 12:07:24', '2024-12-13 12:08:21', 20, 9630, 'Enrolled'),
(3146, 'Fatima Ijaz', 80, 'CIFSD06-1224-13', '03317699737', 'Ijaz Nasir', '03009656681', '3540330507362', 'fatimaijaz083@gmail.com', 'Imran road Khayaban colony No 2 Nisar house 566 madina town Faisalabad', '2005-01-12', 'Female', 'BS', 'Admission Done', '2024-12-13 12:20:47', '2025-02-17 09:32:54', 20, 9648, 'Enrolled'),
(3147, 'Tehreem Talib', 80, 'CIFSD06-1224-14', '03008514333', 'Talib Hussain', '03007934933', '3310452142206', 'tehreemalvi0@gmail.com', 'Chak # 229 R.B Makuana', '2005-10-07', 'Female', 'B.A', 'Admission Done', '2024-12-13 12:27:12', '2024-12-14 07:51:22', 20, 9628, 'Enrolled'),
(3148, 'Zoha Asif', 80, 'CIFSD06-1224-15', '03285682243', 'Asif Zia', '03103114915', '3310261070872', 'zohaasif00@gmail.com', 'P29, Garden colony Faisalabad', '2002-07-30', 'Female', 'B.A', 'Admission Done', '2024-12-13 12:31:14', '2025-02-17 09:35:31', 20, 9647, 'Enrolled'),
(3149, 'Hafsa Asim', 51, 'CIFSD06-1224-16', '03088502050', 'Aism Ikram', '03088502050', '3310266276354', 'hafsaasim1997@gmail.com', 'House # 24 street # 11 block x Madina Town Faisalabad', '2007-06-29', 'Female', 'F.A', 'Admission Done', '2024-12-13 12:42:30', '2025-01-08 11:45:06', 20, 9645, 'Enrolled'),
(3150, 'Hadi Nadeem', 77, 'CIFSD06-1224-17', '03099903248', 'Nadeem ahmad', '03068666553', '0000000000001', 'mianhadi628@gmail.com', 'Madina Town', '2005-07-18', 'Male', 'Metric', 'akti student', '2024-12-13 12:47:04', '2024-12-13 12:48:01', 20, 9631, 'Enrolled'),
(3151, 'Rayan Saeed', 77, 'CIFSD06-1224-18', '03397860222', 'Saeed Amir Awan', '03357822007', '3650162260121', 'ryansaeedamir@gmail.com', 'Eden valley', '2006-11-20', 'Male', 'FA', 'akti student', '2024-12-13 12:52:07', '2024-12-13 12:54:54', 20, 9632, 'Enrolled'),
(3152, 'Fariha Jamil', 51, 'CIFSD06-1224-19', '03306852770', 'Amjad Jameel', '03346868055', '3310258946578', 'saadjameel20@gmail.com', 'Faisalabad', '2000-11-21', 'Female', 'F.A', 'Admission Done', '2024-12-13 12:56:14', '2024-12-14 07:55:33', 20, 9644, 'Enrolled'),
(3153, 'M Ahsan zia `', 77, 'CIFSD06-1224-19-2', '03035891905', 'Muhamamd Zia', '03035891905', '0000000000022', 'ahsanzia@gmail.com', 'pindi bhatiyan', '1995-09-10', 'Male', 'BA', 'akti students', '2024-12-13 12:56:40', '2024-12-13 12:57:39', 20, 9633, 'Enrolled'),
(3154, 'Anas Afzal', 77, 'CIFSD06-1224-21', '03058664455', 'Muhammad Afzal', '03058664455', '3330111574289', 'anasafzal@gmail.com', 'Gojra', '2004-09-01', 'Male', 'Bachelor', 'akti fsd', '2024-12-13 12:59:13', '2025-10-07 11:00:08', 20, 9634, 'Enrolled'),
(3155, 'Mansoor-ur-Rehman', 77, 'CIFSD06-1224-22', '03154822933', 'Muhammad Arshad', '03042804259', '3330131122279', 'mansoorur8713@gmail.com', 'Gojra TTS', '2004-03-07', 'Male', 'BA', 'Akti student', '2024-12-13 13:05:28', '2024-12-13 13:06:12', 20, 9635, 'Enrolled'),
(3156, 'Hiba laraib', 77, 'CIFSD06-1224-23', '03260087396', 'Mahmood Aslam', '03260087396', '3310210070432', 'saiqamalik396@gmail.com', 'Peoples colony no 1', '1998-11-22', 'Female', 'Bachelor', 'akti student', '2024-12-13 14:43:12', '2024-12-13 14:43:56', 20, 9622, 'Enrolled'),
(3157, 'Sadia Bibi', 77, 'CIFSD06-1224-24', '03085809663', 'Muhammad Bashir', '03085809663', '3220156891312', 'sadianoor@gmail.com', 'District layyah punjab', '2001-03-24', 'Female', 'Bachelor', 'admission done', '2024-12-13 14:45:40', '2024-12-13 14:47:49', 20, 9619, 'Enrolled'),
(3158, 'Qamar Zia', 77, 'CIFSD06-1224-25', '03017270958', 'Zulfiqar Ali', '03027270958', '3310460127657', 'qamarzia8911@gmail.com', 'Ahmad park jaranwala', '1978-02-01', 'Male', 'BA', 'Akti student', '2024-12-14 06:41:46', '2024-12-14 06:49:28', 20, 9637, 'Enrolled'),
(3159, 'Rasikh Shahzad', 77, 'CIFSD06-1224-26', '03168032274', 'Ahsan Haider', '03137682874', '0000000000023', 'rasikh.shahzad@gmail.com', 'Millat rd faisalabad', '2002-12-04', 'Male', 'Metric', 'Akti student', '2024-12-14 06:48:13', '2024-12-14 06:51:22', 20, 9636, 'Enrolled'),
(3160, 'Haseeb Ur Rehman', 77, 'CIFSD06-1224-27', '03095619812', 'Muhammad Amjad', '03095619812', '3740698151869', 'hassishakh321@gmail.com', 'Gulshan e madina', '2002-08-22', 'Male', 'Metric', 'Admission done', '2024-12-14 06:56:40', '2024-12-14 06:58:14', 20, 9615, 'Enrolled'),
(3161, 'Momin Nisar', 77, 'CIFSD06-1224-28', '03497534323', 'Bilal Ahmad', '03497534323', '3310034209903', 'mominnisar32@gmail.com', 'people\'s colony', '2006-05-29', 'Male', 'Metric', 'admission done', '2024-12-14 07:01:24', '2024-12-14 07:02:35', 20, 9612, 'Enrolled'),
(3162, 'Ghulam Nasir Ul Din', 77, 'CIFSD06-1224-29', '03228690751', 'Mustufa Ahmad', '03228690751', '3310077963289', 'gghulamnasiruldin@gmail.com', 'Madina Town Faisalabad', '1986-09-05', 'Male', 'Bachelor', 'ADMISSION DONE', '2024-12-14 07:04:59', '2024-12-14 07:05:40', 20, 9611, 'Enrolled'),
(3163, 'Asif Amin', 80, 'CIFSD06-1224-29-2', '03212626983', 'Amin', '03212626983', '3550301223217', 'amintraders@yahoo.com', 'Madina Town', '1979-05-22', 'Male', 'BS', 'Done', '2024-12-14 07:05:26', '2024-12-14 07:08:06', 20, 9643, 'Enrolled'),
(3164, 'M. Zain Rauf', 77, 'CIFSD06-1224-31', '03157121856', 'Abdul Rauf', '03157121856', '3310295705747', 'raufzain210@gmail.com', 'Usman Town Faisalabad', '2001-07-11', 'Male', 'Bachelor', 'Akti student', '2024-12-14 07:07:09', '2024-12-14 07:09:55', 20, 9610, 'Enrolled'),
(3165, 'Sher Bano', 77, 'CIFSD06-1224-32', '03208881412', 'Mohsin Ali', '03208881412', '3520281761028', 'shehrbano1214@gmail.com', 'Model city faisalabad', '1993-03-13', 'Female', 'Bachelor', 'Admission done', '2024-12-14 07:10:01', '2024-12-14 07:12:03', 20, 9609, 'Enrolled'),
(3166, 'Abdullah Rauf', 80, 'CIFSD06-1224-33', '03007662973', 'Rauf Abid', '03007662973', '3310006749173', 'raufabdullah720@gmail.com', '635K block Ghulistan Colony', '2006-04-14', 'Male', 'BS', 'done', '2024-12-14 07:16:33', '2024-12-14 07:20:10', 20, 9639, 'Enrolled'),
(3167, 'M. Subhan Farooq', 77, 'CIFSD06-1224-33-2', '03006611533', 'Muhammad Farooq', '03006611533', '3310084840837', 'ssubhanfarooq80@gmail.com', 'Madina town faisalabad', '1996-09-15', 'Male', 'Bachelor', 'Admission done', '2024-12-14 07:17:12', '2024-12-14 07:18:02', 20, 9608, 'Enrolled'),
(3168, 'Zunaira Rafique', 77, 'CIFSD06-1224-35', '03215659481', 'Muhammad Rafique', '03081303423', '3310285230072', 'szoinain@gmail.com', 'Madina town fsd', '1992-07-07', 'Female', 'Bachelor', 'Akti fsd', '2024-12-14 07:19:38', '2024-12-14 07:20:54', 20, 9607, 'Enrolled'),
(3169, 'Neelma Hussain', 80, 'CIFSD06-1224-36', '03312770069', 'Iqbal Murtaza', '03327774033', '6110102739044', 'noshiiqbal42@gmail.com', 'HOuse# 09, Shadman Colony # 1', '1987-02-13', 'Female', 'B.A', 'done', '2024-12-14 07:23:56', '2024-12-14 07:38:43', 20, 9642, 'Enrolled'),
(3170, 'Nouman Ijaz', 77, 'CIFSD06-1224-36-2', '03216633892', 'Ijaz Ahmad', '03216637892', '3310297897429', 'rananauman6469@gmail.com', 'Amin Town', '2002-02-10', 'Male', 'fsc', 'Akti student', '2024-12-14 07:24:22', '2024-12-14 07:25:11', 20, 9616, 'Enrolled'),
(3171, 'Ahmad Zaheer', 80, 'CIFSD06-1224-38', '03110980539', 'Zaheer', '03110980539', '3310094108617', 'Darkaimme78@gmail.com', 'Chak No 197 R.B', '1994-04-07', 'Male', 'BS', 'done', '2024-12-14 07:26:53', '2025-02-17 09:30:33', 20, 9641, 'Enrolled'),
(3172, 'M. Hamza', 77, 'CIFSD06-1224-38-2', '03007246325', 'M Zulfiqar', '03007246325', '3310104848917', 'hamzazulfiqar@gmail.com', 'Lodra', '2004-07-20', 'Male', 'fsc', 'akti student', '2024-12-14 07:27:26', '2024-12-14 07:28:10', 20, 9613, 'Enrolled'),
(3173, 'Faraz Anjum', 80, 'CIFSD06-1224-39', '03217860914', 'Anjum Rehan', '03217860914', '3310082343097', 'farazanjum914@gmail.com', 'House no 914 D-type Colony Saddique Chowk', '1998-11-28', 'Male', 'BS', 'Done', '2024-12-14 07:28:52', '2024-12-14 07:40:58', 20, 9638, 'Enrolled'),
(3174, 'M. Zain', 80, 'CIFSD06-1224-41', '03006660040', 'M. Haseem', '03006660040', '3310021890041', 'm.zain.office.it@gmail.com', 'Susan Road', '1995-04-20', 'Male', 'BS', 'done', '2024-12-14 07:34:42', '2024-12-14 07:41:44', 20, 9640, 'Enrolled'),
(3175, 'Waqas Sarfraz', 77, 'CIFSD06-1224-41-2', '03214800062', 'Sarfraz ahmad', '03214800062', '3310043198175', 'waqassarfraz@gmail.com', 'Abdullahpur', '1988-07-17', 'Male', 'Bachelor', 'Akti student', '2024-12-14 07:35:01', '2024-12-14 07:36:07', 20, 9683, 'Enrolled'),
(3176, 'Haram Naseer', 80, 'CIFSD06-1224-43', '03047234070', 'Naseer Ahmad', '03214891111', '3310266587124', 'haramnaseer20@gmail.com', 'Batala Colony Hameed Palace House no 5\\A', '2005-04-15', 'Male', 'FSC', 'done', '2024-12-14 07:36:58', '2025-04-21 10:41:50', 20, 9650, 'Enrolled'),
(3177, 'Rabia Bibi', 77, 'CIFSD06-1224-44', '03365866936', 'Muhammad Waseem', '03365866936', '6110140157046', 'rabiabibi@gamail.com', 'Chibah gali', '1996-07-20', 'Female', 'Bachelor', 'Admission done', '2024-12-14 08:02:02', '2024-12-14 08:03:33', 20, 9686, 'Enrolled'),
(3178, 'Saira Anwer', 77, 'CIFSD06-1224-45', '03000190677', 'Muhammad anwer', '0300190677', '0000000000024', 'sairamughal032@gmail.com', 'Canal road faisalabad', '2003-06-17', 'Female', 'fsc', 'registration done', '2024-12-14 08:06:41', '2024-12-14 08:07:43', 20, 9691, 'Enrolled'),
(3179, 'Naseer Ahmed', 80, 'CIFSD06-1224-45-2', '03007833876', 'M. Ahmed', '03007833876', '3330164511411', 'naserahmed@gmail.com', 'Madina Town', '1986-06-08', 'Male', 'BS', 'Done', '2024-12-14 08:07:32', '2024-12-14 08:33:38', 20, 9687, 'Enrolled'),
(3180, 'Hadi Nadeem', 77, 'CIFSD06-1224-47', '03068666553', 'Nadeem Ahmad', '03068666553', '0000000000025', 'mianhaddi628@gmail.com', 'Madina town', '2005-07-18', 'Male', 'Metric', 'Registration done', '2024-12-14 08:11:31', '2024-12-14 08:12:22', 20, 9692, 'Enrolled'),
(3181, 'Saima Bibi', 77, 'CIFSD06-1224-48', '03423954472', 'Ali Asghar', '03423954472', '3550331533486', 'samnns115@gmail.com', 'Sangla hill', '1990-09-12', 'Female', 'Bachelor', 'Registration done', '2024-12-14 08:15:34', '2024-12-14 08:17:18', 20, 9693, 'Enrolled'),
(3182, 'Shahzaib Naseer', 80, 'CIFSD06-1224-49', '03046881324', 'M. Naseer', '03046881324', '3112423534656', 'shahzaibnaseer20@gmail.com', 'Madina Town', '1985-12-05', 'Male', 'BS', 'Done', '2024-12-14 08:22:38', '2024-12-14 08:32:51', 20, 9688, 'Enrolled'),
(3183, 'Saira', 77, 'CIFSD06-1224-49-2', '03143054430', 'M Saleem', '03236680689', '3310226424420', 'sairasaleem331@gmail.com', 'Hajvairi town', '2001-01-02', 'Female', 'Bachelor', 'Registration done', '2024-12-14 08:22:41', '2024-12-14 08:24:33', 20, 9695, 'Enrolled'),
(3184, 'M. Kamran Ashaq', 80, 'CIFSD06-1224-51', '03046416969', 'Ashiq ALi', '03046416969', '3540273816009', 'kamaranmian2013@gmail.com', 'Defence View Jarawala', '1975-03-04', 'Male', 'BS', 'Done', '2024-12-14 08:27:00', '2024-12-14 08:35:17', 20, 9690, 'Enrolled'),
(3185, 'Abdul Basit', 80, 'CIFSD06-1224-52', '03083538975', 'M. Asraf', '03083538975', '3310094112621', 'Abdulbasit20@gmail.com', 'Madina Town', '1986-10-02', 'Male', 'BS', 'Done', '2024-12-14 08:31:29', '2024-12-14 08:34:38', 20, 9689, 'Enrolled'),
(3186, 'Ghous Ahmad', 77, 'CIFSD06-1224-53', '03099903249', 'M Ahmad', '03099903249', '3310206914307', 'mianghous150@gmail.com', 'jinnah colont', '2006-09-07', 'Male', 'Metric', 'registration done', '2024-12-14 08:42:28', '2024-12-14 08:43:14', 20, 9697, 'Enrolled'),
(3187, 'Muhammad Zyan nasir', 77, 'CIFSD06-1224-54', '03020360303', 'Abdul ghaffar', '03006641931', '3310012695919', 'zyannasir@gmail.com', 'Sammundri road fsd', '2005-11-06', 'Male', 'Metric', 'akti fsd', '2024-12-14 08:52:38', '2024-12-14 08:54:23', 20, 9701, 'Enrolled'),
(3188, 'Haider Ali khan', 77, 'CIFSD06-1224-55', '03054671888', 'Muhammad Arjmand khan', '03054671888', '3310212681635', 'rajputhaider@gmail.com', 'People\'s colony', '2002-06-21', 'Male', 'Bachelor', 'Registration done', '2024-12-14 08:58:29', '2024-12-14 09:01:43', 20, 9708, 'Enrolled'),
(3189, 'M junaid', 77, 'CIFSD06-1224-56', '03014751954', 'Sultan Mehmood', '03014751954', '3310073533927', 'junaidsultan@gmail.com', 'bhaiwal', '2005-09-08', 'Male', 'Metric', 'registration done', '2024-12-14 09:08:40', '2024-12-14 09:09:44', 20, 9712, 'Enrolled'),
(3190, 'Muhammad Hamza Asif', 77, 'CIFSD06-1224-57', '03294454104', 'Muhammad Asif', '03227734204', '3310008473203', 'gmasif79@gmail.com', 'satyana road fsd', '2010-01-07', 'Male', 'internideate', 'akti student', '2024-12-14 09:14:51', '2024-12-14 09:16:10', 20, 9713, 'Enrolled'),
(3191, 'Ahmad Mustafa', 77, 'CIFSD06-1224-58', '03128669977', 'Farooq Mustufa', '03128669975', '3310097930199', 'ahmad1496@gmail.com', 'canal road', '2005-04-30', 'Male', 'inter', 'reg done', '2024-12-14 09:20:54', '2024-12-14 09:21:25', 20, 9715, 'Enrolled'),
(3192, 'Atiqa Anwar', 80, 'CIFSD06-1224-59', '03316878830', 'M. Anwar', '03316878830', '3840342137190', 'Atiqaanwar73@gmail.com', 'Plot No 73', '1991-03-02', 'Male', 'BS', 'Done', '2024-12-14 09:50:38', '2024-12-14 10:53:25', 20, 9724, 'Enrolled'),
(3193, 'Amna Usman', 80, 'CIFSD06-1224-60', '03229662032', 'M usman', '03229662032', '3310099814986', 'amnamaan83@gmail.com', '198  B officer\'s Colony', '1986-01-07', 'Male', 'BS', 'Done', '2024-12-14 09:55:39', '2024-12-14 10:51:59', 20, 9722, 'Enrolled'),
(3194, 'Uswa Hanif', 80, 'CIFSD06-1224-61', '03086357818', 'M Hanif', '03086357818', '3310682166142', 'uswahanif36@gmail.com', 'Buurewala', '1996-03-06', 'Female', 'BS', 'Done', '2024-12-14 09:58:01', '2024-12-14 10:55:53', 20, 9721, 'Enrolled'),
(3195, 'Maryam Shoukat', 80, 'CIFSD06-1224-62', '03412445801', 'Shoukat Hayat', '03412445801', '3310142138864', 'maryamshoukat@gmail.com', 'Islam pura Street no 3 chak jhumra', '1995-08-23', 'Female', 'BS', 'Done', '2024-12-14 10:00:27', '2024-12-14 10:54:38', 20, 9719, 'Enrolled'),
(3196, 'M. Usman', 80, 'CIFSD06-1224-63', '03217660850', 'Imran', '03217660850', '3310008664111', 'usmani83@gmail.com', '198 b Officer\'s Colony', '1983-09-11', 'Male', 'BS', 'Done', '2024-12-14 10:04:00', '2024-12-14 10:51:06', 20, 9711, 'Enrolled'),
(3197, 'Ahmad bin Shahid', 80, 'CIFSD06-1224-64', '03153979997', 'Shahid Mahmood', '03153979997', '3660382206795', 'ahmadbinshahid78@gmail.com', 'new Haseeb Shaheed Colony', '2004-09-25', 'Male', 'BS', 'Done', '2024-12-14 10:08:18', '2024-12-14 10:50:08', 20, 9710, 'Enrolled'),
(3198, 'Husnain Khan', 80, 'CIFSD06-1224-65', '03020070857', 'M. Riaz', '03016883454', '3310043728109', 'HK21300000@gmail.com', '213 Vishon Singh Wala', '2003-11-15', 'Male', 'BS', 'Dono', '2024-12-14 10:11:55', '2024-12-14 10:49:28', 20, 9709, 'Enrolled'),
(3199, 'Muhammad Umer Niaz', 80, 'CIFSD06-1224-66', '03290720002', 'Niaz Ali', '03189654608', '3310282438303', 'umerch536@gmail.com', 'Niamat Colony no. 2', '2002-05-12', 'Male', 'BS', 'done', '2024-12-14 10:14:36', '2024-12-14 10:31:01', 20, 9707, 'Enrolled'),
(3200, 'M. Ahmad Akram', 80, 'CIFSD06-1224-67', '03338671266', 'Hamid Ali', '03338671266', '3310427099841', 'ranaahmadakram110@gmail.com', 'Paradise Valley', '2006-12-22', 'Male', 'BS', 'Done', '2024-12-14 10:18:11', '2024-12-14 10:30:16', 20, 9704, 'Enrolled'),
(3201, 'M Awais', 80, 'CIFSD06-1224-68', '03028702269', 'Ramzan', '03028702269', '3310051715107', 'mawaais8247@gmail.com', 'House no 519 Street no 05', '1995-04-04', 'Male', 'BS', 'Done', '2024-12-14 10:20:14', '2024-12-14 10:29:15', 20, 9702, 'Enrolled'),
(3202, 'M. Zeeshan', 80, 'CIFSD06-1224-69', '03304168761', 'Shafique', '03304168761', '3310268804839', 'zaxhan255@gmail.com', 'House # p-69', '1997-11-13', 'Male', 'BS', 'Done', '2024-12-14 10:21:48', '2024-12-14 10:27:43', 20, 9700, 'Enrolled'),
(3203, 'Hassan Zia', 80, 'CIFSD06-1224-70', '03120390197', 'Zia Ullah', '03228772477', '3330134940847', 'hassanzia.hz97@gmail.com', 'House no 96-97A', '2000-12-23', 'Male', 'BS', 'Done', '2024-12-14 10:23:42', '2024-12-14 10:26:53', 20, 9696, 'Enrolled'),
(3204, 'Rashida Naheed', 80, 'CIFSD06-1224-71', '03361064444', 'Farooq Ahmad', '03276226288', '3330221961264', 'rarashidanaheed25@gmail.com', 'House # 27-A Street no 1', '1971-04-20', 'Female', 'BS', 'Done', '2024-12-14 10:25:18', '2024-12-14 10:57:04', 20, 9698, 'Enrolled');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_number` (`registration_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6017;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
