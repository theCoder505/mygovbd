-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 12:21 PM
-- Server version: 11.4.14-MariaDB-log
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `codevent_mygovbd`
--

-- --------------------------------------------------------

--
-- Table structure for table `apostile_documents`
--

CREATE TABLE `apostile_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `front_page` varchar(255) DEFAULT NULL,
  `back_page` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `apostile_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `apostile_documents`
--

INSERT INTO `apostile_documents` (`id`, `front_page`, `back_page`, `date`, `apostile_id`, `created_at`, `updated_at`) VALUES
(6, 'apostilles/documents/PPI5UTgCMrOBsV4iO7h2x7Y39wqSwB0Tj25vVDKT.jpg', NULL, '2026-10-03', 2, '2026-10-03 09:20:21', '2026-10-03 09:20:21'),
(7, 'apostilles/documents/LeSWrEwWEsm6bGGuoMVDoHD33ywehJDUgDzmVAzJ.jpg', NULL, '2026-10-03', 2, '2026-10-03 09:20:21', '2026-10-03 09:20:21'),
(11, NULL, NULL, '2026-10-14', 3, '2026-10-14 15:40:46', '2026-10-14 15:40:46'),
(12, NULL, NULL, '2026-10-14', 3, '2026-10-14 15:40:46', '2026-10-14 15:40:46'),
(13, NULL, NULL, '2026-10-14', 3, '2026-10-14 15:40:46', '2026-10-14 15:40:46'),
(14, 'apostilles/documents/fTX1FYPQK9oHNDgno3KBKJiEiRwI4ECjbtvKoYkn.jpg', NULL, '2026-12-12', 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(15, NULL, NULL, NULL, 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(16, NULL, NULL, NULL, 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(17, NULL, NULL, NULL, 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(18, NULL, NULL, NULL, 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(19, NULL, NULL, NULL, 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(20, NULL, NULL, NULL, 4, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(23, 'apostilles/documents/KDoyu7d0gC1UUukmcEMXa67n3p51VddbBzKMnOzz.jpg', NULL, '2026-12-12', 5, '2026-10-19 14:55:26', '2026-10-25 13:37:03'),
(24, 'apostilles/documents/pOvhGx1pDtCzJRDekVaCJOht05Ephr2tkcAtvwYJ.jpg', NULL, '2026-10-26', 6, '2026-10-27 14:35:50', '2026-10-27 14:35:50'),
(25, 'apostilles/documents/r2bBDtZeadcnWAaVz1QvthfGixtqa1cPq78a8faF.jpg', NULL, '2026-10-07', 7, '2026-10-29 15:53:59', '2026-10-29 15:53:59'),
(26, 'apostilles/documents/gojMfWeuyF5KtQqCfVVH1oYG1MywuhCailXZ1ePv.jpg', NULL, '2026-11-17', 8, '2026-11-17 13:01:57', '2026-11-17 13:01:57'),
(27, 'apostilles/documents/cOsb55d2XIcv0H95ytPPhwCzVXj6SS1aTDBEEgBp.jpg', NULL, '2026-11-17', 8, '2026-11-17 13:01:57', '2026-11-17 13:01:57'),
(28, 'apostilles/documents/VPyJcel8hfSA7UAgS1IbT0fujTS5aroAtkvPzUX4.jpg', NULL, NULL, 9, '2026-11-17 13:02:37', '2026-11-17 13:02:37'),
(29, 'apostilles/documents/sUhylAZDgPG6yBcsPktQ8KwcWhLj7QD6Fdbo6AUU.jpg', NULL, NULL, 9, '2026-11-17 13:38:14', '2026-11-17 13:38:14'),
(30, 'apostilles/documents/aPIApd53NGQgBJ7wSamlVYpmIllj7Aq4VBxJDzHi.jpg', NULL, NULL, 9, '2026-11-17 13:40:52', '2026-11-17 13:40:52'),
(31, 'apostilles/documents/59uwfaTWoI74GlAWuf8eo3eSUUvnqbxwF04OFiFp.jpg', NULL, NULL, 10, '2026-11-17 14:21:27', '2026-11-17 14:21:27'),
(32, 'apostilles/documents/HDAnWzAW211n5iq4COK9A2dlCCRjVtaXTcczobgn.jpg', NULL, NULL, 10, '2026-11-17 14:24:31', '2026-11-17 14:24:31'),
(33, 'apostilles/documents/DLR9aXr6Zo35sBx8nYeqqLkpo273jvKJgOwyBlJ3.jpg', NULL, '2026-11-19', 11, '2026-11-19 21:10:44', '2026-11-19 21:10:44'),
(34, 'apostilles/documents/vNbBnO3m2Qc0MVuT9ixYUPCAbihg1QNhBPIhm9SF.jpg', NULL, '2026-11-27', 12, '2026-11-19 22:23:12', '2026-11-19 22:23:12'),
(35, 'apostilles/documents/PO5wCjMpeeFbbqVXXPjYqhrOFkxuKlU1P7kHuACs.jpg', NULL, '2026-11-19', 13, '2026-11-19 22:29:48', '2026-11-19 22:29:48'),
(36, 'apostilles/documents/LdkDuXrNroAr7hNSACJl9kdwtvitK4RzkcLGPJbo.png', NULL, '2026-11-17', 14, '2026-11-19 22:31:25', '2026-11-19 22:31:25'),
(37, 'apostilles/documents/WkOL5H1R5HfCreGw4VYUqF944ADGbY4IQHGWOJ7j.jpg', NULL, NULL, 15, '2026-11-19 22:33:53', '2026-11-19 22:33:53'),
(38, 'apostilles/documents/ikHWVnFlQ9ReNiwFV4EDt6LX5A6pTZcjo90rYB8M.jpg', NULL, NULL, 16, '2026-11-19 22:55:11', '2026-11-19 22:55:11'),
(39, 'apostilles/documents/mekPbUfHpC9fxbrotDCIR3CEc44Gylb9HWzm5Wmk.jpg', NULL, NULL, 17, '2026-11-20 23:56:33', '2026-11-23 00:23:15'),
(40, 'apostilles/documents/xCuNgkg98JCQvKPGeFF0YrqbXhLvLytVwJu2FBXo.jpg', NULL, NULL, 18, '2026-11-21 13:15:06', '2026-11-23 00:22:48'),
(41, 'apostilles/documents/BLd6C01AVoc7XG7ez9NbkIERHveXCEUAfYbxZXhq.jpg', NULL, NULL, 19, '2026-11-21 13:41:08', '2026-11-23 00:21:06'),
(42, 'apostilles/documents/3RThEgErKKrJBflpz0brjGTmzKvQzbOW6XXUbibc.jpg', NULL, NULL, 20, '2026-11-21 15:27:11', '2026-11-23 00:20:48'),
(43, 'apostilles/documents/laaIR7Rb0Ba3M4lKIGNZfAApMQZ7X57CwnrCER8L.jpg', NULL, NULL, 21, '2026-11-21 15:40:33', '2026-11-23 00:20:33'),
(44, 'apostilles/documents/aCjXX7G52VMKkWheT8PFLf9AknrwKYQTZjA1cigZ.jpg', NULL, NULL, 22, '2026-11-21 15:49:35', '2026-11-23 00:20:14'),
(45, 'apostilles/documents/rlFnWnKUgnEIqWvD4vj93Se0zf2wJRoBv5hvtYFF.jpg', NULL, NULL, 23, '2026-11-21 23:08:06', '2026-11-23 00:18:28'),
(46, 'apostilles/documents/Ghl7w7Mk1DEndafvT6Eg1yhMLaxIafBFcXKdWGfs.jpg', NULL, NULL, 24, '2026-11-21 23:17:50', '2026-11-23 00:16:37'),
(47, 'apostilles/documents/Qs1B5GbjkHKAXZb83B79pckABouOtjujhCl6NgzV.jpg', NULL, NULL, 25, '2026-11-21 23:25:34', '2026-11-23 00:13:47'),
(48, 'apostilles/documents/97BTlnGePUfuSVFvo1yvXmggn0vGY5HUL7tpbSld.jpg', NULL, NULL, 26, '2026-11-21 23:35:28', '2026-11-23 00:14:32'),
(49, 'apostilles/documents/9PO3os0YEcsPpZmiAZrt5R2qQp7DAZIuC72lIOKy.jpg', NULL, NULL, 27, '2026-11-21 23:44:26', '2026-11-23 00:11:23'),
(50, 'apostilles/documents/aVcmFzcspSQReZ2dyWYPHduoHliEJOURbKAftP3y.jpg', NULL, NULL, 28, '2026-11-21 23:45:45', '2026-11-23 00:10:36'),
(51, 'apostilles/documents/QMSViC8L93wI7otRuxM2EHX72DCpZq8mKUuyBZtZ.jpg', NULL, NULL, 29, '2026-11-21 23:57:27', '2026-12-04 01:09:00'),
(52, 'apostilles/documents/RaRS9hhBuPMNy7ixjCRIqpzlCrQ1nMCF3bRF2l0q.jpg', NULL, NULL, 30, '2026-11-22 00:14:09', '2026-11-22 21:39:53'),
(53, 'apostilles/documents/v83FkcPFkA6de7A9MOfOrr83Rdgscf3WjM9Z1msP.jpg', NULL, NULL, 31, '2026-11-22 13:15:56', '2026-11-22 13:15:56'),
(54, 'apostilles/documents/UYZmZDc6N3f0D9Z9OEdtnD49ulXhHZ0GTtVdGWMy.jpg', NULL, NULL, 32, '2026-11-22 13:31:56', '2026-11-22 13:31:56'),
(55, 'apostilles/documents/4Pb4YaAmi8kG2UwJ16uHtvOAmQ3L0NswReVvzuAG.jpg', NULL, NULL, 33, '2026-11-22 13:43:46', '2026-11-23 00:04:44'),
(56, 'apostilles/documents/n7XDSx2jUV7j19U9NyPeP0G8x1O8VVEk7hd9tN6O.jpg', NULL, NULL, 34, '2026-11-22 14:04:29', '2026-11-23 00:03:32'),
(57, 'apostilles/documents/NvsRvVhcvAIMyid9ti2GcfxXz6JCwZ9noVA1uT7g.jpg', NULL, NULL, 35, '2026-11-22 14:38:28', '2026-11-23 00:00:35'),
(58, 'apostilles/documents/LAe21NJRpefQWTujxzf7W7EHK6ptsK3EEOqlAMZD.jpg', NULL, NULL, 36, '2026-11-22 14:49:26', '2026-11-22 23:59:00'),
(59, 'apostilles/documents/vKlhRb8QXJwi9SDOsCfsiuDDBcyZGOqJLNrVTNB4.jpg', NULL, NULL, 37, '2026-11-22 15:02:24', '2026-11-22 23:57:23'),
(60, 'apostilles/documents/bCDnHMe0CEtguBq05e2baMgG5QDGZFdSfdgGdza6.jpg', NULL, NULL, 38, '2026-11-22 15:11:41', '2026-11-22 23:56:22'),
(61, 'apostilles/documents/OE23nECAcI6MIFzHM0CMbhW1sm2eaJpJFNuD1ZqK.jpg', NULL, NULL, 39, '2026-11-22 15:18:44', '2026-11-22 23:53:33'),
(62, 'apostilles/documents/1J5YNf5MJrkU6Wfwb6s6LyVRJyd8OIvYowBdifqd.jpg', NULL, NULL, 40, '2026-11-22 15:30:15', '2026-12-04 01:10:49'),
(63, 'apostilles/documents/LNql15rJdQ8LD6dbnCD6iHQ9kXgDiPtoquy5RWpl.jpg', NULL, '2026-11-22', 41, '2026-11-22 15:35:48', '2026-11-22 23:51:20'),
(64, 'apostilles/documents/Q7u557MELW2QrkUPqGW5JZZxUAbKv1rlbUcqHzAI.jpg', NULL, '2026-11-21', 42, '2026-11-22 16:49:42', '2026-11-22 23:46:23'),
(65, 'apostilles/documents/nIlzRAdMg6cZWuT6qfco1GrAbIHiZ5pPgRzmgU7Z.jpg', NULL, NULL, 43, '2026-11-22 18:38:19', '2026-11-22 21:15:51'),
(66, 'apostilles/documents/CZWtJohqWAyO7CyHTGqMtRqJ9mWIW1WZH5a6CFXt.jpg', NULL, NULL, 44, '2026-11-22 19:14:09', '2026-11-22 19:14:09'),
(67, 'apostilles/documents/L8mIPwp0kkPdrbgd7BcK4QRdJwiLc9vrikmHsNcx.jpg', NULL, NULL, 44, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(68, 'apostilles/documents/NyJlCGCaIikyIsf6ktG0W1C3fp6aPCtGY9DJtv3l.jpg', NULL, NULL, 44, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(69, 'apostilles/documents/0GY3wOy0FBLrkFpH8Ej5pHKRi5E4djTGF3Uso7Y0.jpg', NULL, NULL, 44, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(70, 'apostilles/documents/L1aDy0lLfiZERAHMiwWYjGRXrpHZibmMUOoHNOdA.jpg', NULL, '2026-11-24', 45, '2026-11-24 13:15:26', '2026-12-01 21:52:36'),
(71, 'apostilles/documents/QsbdETETYV5VIRjYdAbsuHDC3wYDph87k8XuqIii.jpg', NULL, NULL, 46, '2026-11-24 15:43:53', '2026-12-01 21:51:16'),
(72, 'apostilles/documents/mlOTHcAiHYgx5KZorg6ocztlTXJoypRXif91P0lj.jpg', NULL, NULL, 47, '2026-11-25 11:27:35', '2026-12-01 21:50:11'),
(73, 'apostilles/documents/2cXqFu2sLF2Y4JrObq5mzlKotCVEDGw6aUsrEIWl.jpg', NULL, NULL, 48, '2026-11-25 11:44:07', '2026-12-01 21:48:35'),
(74, 'apostilles/documents/nmcgWU49T0Ot48ApPlF8HKITgNUcd1U60Nkz80fm.jpg', NULL, '2026-11-25', 49, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(75, 'apostilles/documents/0WQoPlkpaEsngiY9Pm0MMBo3pm8uTg0umbPLv5mB.jpg', NULL, '2026-11-25', 49, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(76, 'apostilles/documents/tHLnDarb0vB04gaO7eNiRoTiyoL8qIXmxncu3YzB.jpg', NULL, NULL, 50, '2026-11-25 15:28:12', '2026-11-25 15:28:12'),
(77, 'apostilles/documents/fN99C0mZIXMAXD3gojpr16FI5hfOgf24gfRohExG.png', NULL, NULL, 51, '2026-11-25 23:39:20', '2026-11-25 23:39:20'),
(78, 'apostilles/documents/aO5dOUtc0NgVlxUxtCGZrwYggGolTZ7TCQZMmP1T.jpg', NULL, NULL, 52, '2026-11-26 00:19:08', '2026-12-01 20:45:26'),
(79, 'apostilles/documents/q1wByV7oGAEdYITz39khFI9Vb3mLRPCT0Aia1Fjm.jpg', NULL, NULL, 53, '2026-11-26 00:28:10', '2026-12-01 20:44:22'),
(80, 'apostilles/documents/7At7t0vjkM4fQqsp5VEs2mZJHYxTcaN0nYTyrFwE.jpg', NULL, NULL, 54, '2026-11-26 00:32:27', '2026-12-01 20:43:26'),
(81, 'apostilles/documents/5iCaWnERLeQ7d3JjKd4ommSndonnC0gwAoHC9FdX.jpg', NULL, NULL, 55, '2026-11-26 00:39:11', '2026-12-01 20:36:14'),
(82, 'apostilles/documents/bfxuMiOlBaB1N5gcHUaPjU6EdU8CRt4e27TDtw5o.jpg', NULL, NULL, 56, '2026-11-26 00:48:58', '2026-11-26 00:48:58'),
(83, 'apostilles/documents/GVEsPQcNDfHjrrgMMSMaoYjqsrG1ykuUxeDqhsXd.jpg', NULL, NULL, 56, '2026-11-26 00:48:58', '2026-11-26 00:48:58'),
(84, 'apostilles/documents/Xjka1ve3gJKH3nnkdPcBF9yoI4e3HIXcNZTz2TW1.jpg', NULL, NULL, 56, '2026-11-26 00:48:58', '2026-11-26 00:48:58'),
(85, 'apostilles/documents/QaC6e53uYbaCrewS3tVvImEQVmxJd9wMJYGLeaFw.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(86, 'apostilles/documents/7JkutSxyecQEEDUO8zPIXn4LYW1cEc6hmkQOrf2d.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(87, 'apostilles/documents/d1w9Vb5RScyRdQmyDqx1H8vJkfrq3NUu9mpYKkk8.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(88, 'apostilles/documents/TqKlw8L2d6IuZ5Np595Ye6xBugZebHEtIouPWEMI.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(89, 'apostilles/documents/PVFMEJjFJI2sIaYO049GMe67xu8NbZT8bn1NBby5.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(90, 'apostilles/documents/Qjqz64R5PCa0QR0TalCDRY337q479H86HvzZkRjK.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(91, 'apostilles/documents/wDrtUK7Ky33T8zl9dmV3F722iuxXk7yQ25Ux2V4k.jpg', NULL, NULL, 56, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(92, 'apostilles/documents/Edc8PCsJmC8bpKIwV6xqk5edAOaiHTdR4i7bNlii.jpg', NULL, NULL, 57, '2026-11-26 01:57:12', '2026-12-01 20:35:34'),
(93, 'apostilles/documents/ajPeme2hv52YyCcnPrKcUvxm5uAimPYtmmBaX2Cf.jpg', NULL, NULL, 58, '2026-11-26 02:04:27', '2026-12-01 20:34:58'),
(94, 'apostilles/documents/pKLV1S9mhswu3XHz6SbSnaaLfujndHPs9LyQf3aP.jpg', NULL, NULL, 59, '2026-11-26 02:11:46', '2026-12-01 20:32:25'),
(95, 'apostilles/documents/vxRk5ZfgfmdwmBYtctW8i4hjm72c19iBnYJwf7zJ.jpg', NULL, NULL, 60, '2026-11-26 02:16:20', '2026-12-01 20:31:46'),
(96, 'apostilles/documents/vQEMOtrghtEIhmvtHf5vGslS5Bt4ry34CQqP1yit.jpg', NULL, NULL, 61, '2026-11-26 02:20:41', '2026-12-01 20:31:06'),
(97, 'apostilles/documents/mhpKZY95QtmRocGShA6uHNoZv6GcBlNrWjrRLpU4.jpg', NULL, NULL, 62, '2026-11-26 15:25:16', '2026-12-01 20:30:28'),
(98, 'apostilles/documents/XxkuF9T4oVZA6Tsu4EZoyjirWt1uMzneut17fjbz.jpg', NULL, NULL, 63, '2026-11-26 15:29:33', '2026-12-01 20:28:56'),
(99, 'apostilles/documents/zHtnzLS0nGAS2yaSo7znWpzMxM70aXHqbED9SUGH.jpg', NULL, NULL, 64, '2026-11-26 15:37:16', '2026-12-01 20:24:09'),
(100, 'apostilles/documents/IxJOwsKUgNH5yuAB1dooVoRfzTMDMCe2aR1PGIoR.jpg', NULL, NULL, 65, '2026-11-26 15:48:09', '2026-12-01 20:23:24'),
(101, 'apostilles/documents/vxH9zfDG1NES3vxttWCXTaFCGPLGl6smdrk3jX3k.jpg', NULL, NULL, 66, '2026-11-26 21:22:09', '2026-12-01 20:20:26'),
(102, 'apostilles/documents/otFdFZYO7hSGiiLgLEDfHg8lfgVK275FFZgQAn4D.jpg', NULL, NULL, 67, '2026-11-26 21:31:48', '2026-12-01 20:17:28'),
(103, 'apostilles/documents/pI3JsxDPaUliI5JNzQgLrZK6COveV1GfNvtC0GOR.jpg', NULL, NULL, 68, '2026-11-26 21:38:32', '2026-12-01 20:16:15'),
(104, 'apostilles/documents/Rv2PvP7i2clR7wHzOcdbeweygPIiubBkP1F4l2JM.jpg', NULL, NULL, 69, '2026-11-28 13:35:45', '2026-12-01 20:15:43'),
(105, 'apostilles/documents/5UWnLYS23qI0jIr4aS64c3DQkLqbokbosaLfZwZv.jpg', NULL, NULL, 70, '2026-11-28 15:23:36', '2026-12-01 20:15:14'),
(106, 'apostilles/documents/ymsxXXVDluzZPRXujCT5vAu5C66a8W4I7hs3u9lB.jpg', NULL, NULL, 71, '2026-11-28 15:28:47', '2026-11-28 15:28:47'),
(107, 'apostilles/documents/bUgHb9ua0FYRfVmf0YFJQ7uJkXB687zmEw5NowCF.jpg', NULL, NULL, 72, '2026-11-28 15:34:00', '2026-11-28 15:34:00'),
(108, 'apostilles/documents/sHa3yC3sNebou8oIrla7TotHayQry7mR55inlQcI.jpg', NULL, NULL, 73, '2026-11-28 15:56:20', '2026-12-01 13:01:15'),
(109, 'apostilles/documents/LGresOzYH1lXnW6VLDLT2m9k0HmqjaJ3p9dcrXqZ.jpg', NULL, NULL, 74, '2026-11-28 16:54:54', '2026-12-01 12:51:57'),
(110, 'apostilles/documents/pMmNSJ0fVDHZGaAgHNxCcgBijGxUlNDLkDEPP2IJ.jpg', NULL, NULL, 75, '2026-11-28 17:11:04', '2026-12-01 12:50:52'),
(111, 'apostilles/documents/dxZsNBAfXYupSzp32OC8wt8JAlewxxZ72zuRo3tP.jpg', NULL, NULL, 76, '2026-11-28 17:22:47', '2026-12-01 12:37:50'),
(112, 'apostilles/documents/O2NNGCT4SDJAoAgTDxziUtGnDy19dsa8eccc3E0f.jpg', NULL, NULL, 77, '2026-11-28 17:29:44', '2026-11-28 17:29:44'),
(113, 'apostilles/documents/eF1dlXC8smLhQnL95NI7PpNMZlIe4gejGZDVE15Z.jpg', NULL, NULL, 78, '2026-11-28 17:50:38', '2026-12-01 00:37:25'),
(114, 'apostilles/documents/beCOhb6zESuhcSUK7ttNmN1kSstYVdLhSJVeqDR9.jpg', NULL, NULL, 79, '2026-11-28 17:58:37', '2026-12-01 12:24:33'),
(115, 'apostilles/documents/Msyk6GTJAI03ouAHkQTub40o5pMYrqar67iqVvDg.jpg', NULL, NULL, 80, '2026-11-28 18:07:28', '2026-12-01 00:46:31'),
(116, 'apostilles/documents/uQUQpd93LdXAgdbPWanuhm7a1kQUbyK8743V34ye.jpg', NULL, NULL, 81, '2026-11-28 18:21:35', '2026-12-01 00:46:05'),
(117, 'apostilles/documents/kqKpbc3D5GzrVrttF0Vfu40S6uf3oYIQjQlq6Q4Q.jpg', NULL, NULL, 82, '2026-11-28 22:24:29', '2026-12-01 00:45:19'),
(118, 'apostilles/documents/8TL1uzoDzF68sniJBvty5nKrsXV02lH0zijUKxg4.jpg', NULL, NULL, 83, '2026-11-29 11:41:20', '2026-12-01 00:44:54'),
(119, 'apostilles/documents/v9JRzZcAMQ57LuiRLMWSAsZ6Ay4jErMaNqa7BHEI.png', NULL, NULL, 84, '2026-11-29 11:43:31', '2026-11-29 11:43:31'),
(120, 'apostilles/documents/iGnDlSjA54mR2fDQjv9HkIcLkFamOQDJHLCoGseJ.jpg', NULL, NULL, 85, '2026-11-29 11:58:34', '2026-11-29 11:58:34'),
(121, 'apostilles/documents/SpRpSC1he2Vio2XFvya41r9zUljHlKHdOs1RCGN9.jpg', NULL, NULL, 86, '2026-11-29 12:06:33', '2026-12-01 00:44:24'),
(122, 'apostilles/documents/msQUYt31b6gdKQg4GHumsbUlijmyNWhPGwuMPIdY.jpg', NULL, NULL, 87, '2026-11-29 12:15:15', '2026-12-01 00:43:31'),
(123, 'apostilles/documents/JHioG0OoVx7zTQHSwa6PEgqynhYbHsF7zh3Ftc7D.jpg', NULL, NULL, 88, '2026-11-29 12:18:40', '2026-12-01 00:42:00'),
(125, 'apostilles/documents/uoouPvDOOV10jQ7G6QLIcrDYfqD91uWOzr8W8bBs.jpg', NULL, NULL, 89, '2026-11-29 12:27:25', '2026-12-01 00:39:30'),
(126, 'apostilles/documents/wh0y9gacerDl96cBpGQHis4EJlTaWhIQ0EYAmCEt.jpg', NULL, NULL, 90, '2026-11-29 12:50:12', '2026-12-01 00:38:35'),
(127, 'apostilles/documents/Lx3F6qJAjmNXZdcq2g5fQUUSwuygdKwBrWfpLZWB.jpg', NULL, NULL, 91, '2026-11-29 12:59:45', '2026-12-01 00:38:05'),
(128, 'apostilles/documents/T148ji6tEHwnHaq9zl9TQMzeGqiYb9qsJmhmsvGX.jpg', NULL, NULL, 92, '2026-11-29 13:19:59', '2026-12-01 00:42:35'),
(129, 'apostilles/documents/hDzwkI9g0nnvxTS7oZ5voKwiITDmWmhr6StV1diA.jpg', NULL, NULL, 93, '2026-11-29 13:26:37', '2026-12-01 22:08:59'),
(130, 'apostilles/documents/KtpnDrmXXIyOJkx3Xd7Qqip7MI73vKMrhpHyjOXX.jpg', NULL, NULL, 94, '2026-11-29 13:30:26', '2026-12-01 22:09:41'),
(131, 'apostilles/documents/3IIPGUTq6mkJ1osfKnlBvHXzPRbeCkrOjPUaZRMN.jpg', NULL, NULL, 95, '2026-11-29 14:30:37', '2026-12-04 00:43:48'),
(132, 'apostilles/documents/Cm39YurdE7aj2DhfIWxM0NwCnkq4zWUaqn14JCBh.jpg', NULL, NULL, 96, '2026-11-29 14:39:04', '2026-12-04 00:56:34'),
(133, 'apostilles/documents/pQMRMvhQ4ccEzVmlRbgAUuYdMoam94lFCwURaW36.jpg', NULL, NULL, 97, '2026-11-29 14:49:47', '2026-12-04 00:49:37'),
(134, 'apostilles/documents/ML52MgGy1SlQegKZV2qOMt8IUoRzjQmfh0ZzGZ6Z.jpg', NULL, NULL, 98, '2026-11-29 14:57:20', '2026-12-04 00:55:26'),
(135, 'apostilles/documents/mNYd9jKxyyN2kD3Gx5EXqBXTaF0b1IxupRSyrEIq.jpg', NULL, NULL, 99, '2026-11-29 15:02:39', '2026-12-04 00:53:18'),
(136, 'apostilles/documents/G63vVfisQz6xmlDn1D9TpNd3IafGLrBqtO1yX2qv.jpg', NULL, NULL, 100, '2026-11-29 16:22:43', '2026-12-01 22:17:00'),
(137, 'apostilles/documents/y8XDn9P49qBtbpd0pJlqvfRZ6Q6oqEUqcKi7PhCn.jpg', NULL, NULL, 101, '2026-11-29 16:28:18', '2026-12-01 22:17:28'),
(138, 'apostilles/documents/775oMDXvkIdFba8WR25SmrKrYbTdPkdYrVIektU3.jpg', NULL, NULL, 102, '2026-11-29 16:38:43', '2026-12-04 00:52:54'),
(139, 'apostilles/documents/ssaLvqZkeNNUu1aAhULncGkR0ysKSbLkFWkY9KtD.jpg', NULL, NULL, 103, '2026-11-29 16:44:47', '2026-12-04 00:50:24'),
(140, 'apostilles/documents/dXldRUeNKLSqizVZPdNN8bfqbhZLLApe3QvDTysh.jpg', NULL, NULL, 104, '2026-11-29 20:40:29', '2026-12-04 00:56:07'),
(141, 'apostilles/documents/4W6fsCFinonhs4qxaEP9V9CU9wx7OD5KdTGcUNql.jpg', NULL, NULL, 105, '2026-11-29 21:14:00', '2026-12-04 00:51:45'),
(142, 'apostilles/documents/Oc4ZBLB2cPtmg54dqj2cx9snpRtTinLjPvwU656d.jpg', NULL, NULL, 106, '2026-11-29 21:21:50', '2026-12-04 01:16:04'),
(143, 'apostilles/documents/ixinaCPnMAD5ykg9nZpbP8hK4tLoHfBUj8BkUdyP.jpg', NULL, NULL, 107, '2026-11-29 21:30:14', '2026-12-03 21:20:55'),
(144, 'apostilles/documents/fV3b4fB5EGifNv7lnPP1wUouPLahdrO2iREw5OjS.jpg', NULL, NULL, 108, '2026-11-30 04:22:30', '2026-12-03 21:18:59'),
(145, 'apostilles/documents/O1ocZu1JCYU33sgZK3U9xKJincG3ZyR8tLrjyAzk.jpg', NULL, NULL, 109, '2026-11-30 12:29:18', '2026-12-04 01:14:28'),
(146, 'apostilles/documents/SJy38UXRFvnUaVVb0O4uQGBwr7CQJlcQQ62U59en.jpg', NULL, NULL, 110, '2026-11-30 14:24:13', '2026-12-03 21:17:58'),
(147, 'apostilles/documents/PNyqFJevBcDoF5h7qLXgjcVvQzj8lxc8dG0GzcIC.jpg', NULL, NULL, 111, '2026-11-30 14:35:36', '2026-12-03 21:20:22'),
(148, 'apostilles/documents/o85Eb1bypCnnJcQmiL3OYqutvtccMSTO1A00ixrh.jpg', NULL, NULL, 112, '2026-11-30 14:56:42', '2026-12-03 21:21:18'),
(149, 'apostilles/documents/We8tr9l9PUlkm4SDCGmgj3fBnx9DQGQoH2D2Sv4C.jpg', NULL, NULL, 113, '2026-11-30 15:06:34', '2026-12-03 21:22:08'),
(150, 'apostilles/documents/hdKSWU5QOu77vOAKJj0rjUmp6wgB7DehZwvmY7ou.jpg', NULL, NULL, 114, '2026-11-30 15:17:54', '2026-12-03 21:24:14'),
(151, 'apostilles/documents/2El47HJSyDs8P71z9YHB1oXPBeExZB7Lei4NPm4R.jpg', NULL, NULL, 115, '2026-11-30 15:23:50', '2026-11-30 15:23:50'),
(152, 'apostilles/documents/gTgKwkIbkOZuS5ueTJAnTPVhi7zA0DRzFXYMtTM5.jpg', NULL, NULL, 116, '2026-11-30 15:29:57', '2026-12-03 21:15:02'),
(153, 'apostilles/documents/NgKtDmO34RFM83tFiiGqqhzAP7Fo75gWzT0gU7x9.jpg', NULL, NULL, 117, '2026-11-30 15:35:12', '2026-12-03 21:14:16'),
(154, 'apostilles/documents/IOM6JNHKRITuOgFcmwp7vuYFNXU7fkfp3WEP5Srf.jpg', NULL, NULL, 118, '2026-11-30 15:39:26', '2026-12-03 21:14:40'),
(155, 'apostilles/documents/RXTtx3yuksIqWCz501YDL3IgqaY9C7lmvUcaXxDK.jpg', NULL, NULL, 119, '2026-11-30 20:15:36', '2026-12-03 21:16:08'),
(156, 'apostilles/documents/VjmCK8s59vj4WDpFuuoDy6JJLCavNoBzTqNYK5Vf.jpg', NULL, NULL, 120, '2026-11-30 21:49:39', '2026-12-04 00:47:18'),
(157, 'apostilles/documents/S61ndD4OR0oWnW252B8fvBkLLqgbk8SlcmN0EuCN.jpg', NULL, NULL, 121, '2026-11-30 21:53:19', '2026-12-04 00:51:00'),
(158, 'apostilles/documents/povwgRw3x8smLgTt0zawge0Mur6GZBEmwPAxoSX1.jpg', NULL, NULL, 122, '2026-12-01 16:58:30', '2026-12-01 16:58:30'),
(159, 'apostilles/documents/P8ZirGxOURTGdO62C9Qs2iG8K4ltdXJibwUZQLf9.jpg', NULL, NULL, 123, '2026-12-01 17:42:08', '2026-12-03 20:50:33'),
(160, 'apostilles/documents/OS7B7zF9svhdZTdSGYjkNb8xbmDf7r8jWJ93Xz94.jpg', NULL, NULL, 124, '2026-12-01 23:44:13', '2026-12-01 23:44:13'),
(161, 'apostilles/documents/b1NoziLuKynfvC7MoRZLhkpVRGaO28dXAAT2nT75.jpg', NULL, NULL, 125, '2026-12-01 23:48:15', '2026-12-01 23:48:15'),
(162, 'apostilles/documents/RtgqaYHal3rkiTXvdJMLorBcLQZnmI4bFujV8APg.jpg', NULL, NULL, 126, '2026-12-01 23:50:58', '2026-12-01 23:50:58'),
(163, 'apostilles/documents/fk0D4dN1Ozvhu23tWrL3hogx0pf3sABuvcj7Ebcx.jpg', NULL, NULL, 127, '2026-12-02 00:10:31', '2026-12-02 00:10:31'),
(164, 'apostilles/documents/gPrBSm3MSsrRZPrbc4O4OMiSbAvgU14dzpKQ2jLO.jpg', NULL, NULL, 128, '2026-12-02 00:43:41', '2026-12-02 00:43:41'),
(165, 'apostilles/documents/6lms7uX7syO0YRZhlZo201NZXZbmHD5V8aNPZYCh.jpg', NULL, NULL, 129, '2026-12-02 00:46:27', '2026-12-02 00:46:27'),
(166, 'apostilles/documents/lFKmugkt40lAVT3f1qM2hAG09T04SzKGKrCWysvN.jpg', NULL, NULL, 130, '2026-12-02 00:57:38', '2026-12-03 20:49:59'),
(167, 'apostilles/documents/Lerjtiz3lsCPnGP79CWLZbqjgQsPq89LMkdd5YN8.jpg', NULL, NULL, 131, '2026-12-02 12:13:38', '2026-12-03 20:52:38'),
(168, 'apostilles/documents/SrGhsOWo1jQ2KXvDSekz9hmEKzEKkyPcfYhdlaKj.jpg', NULL, NULL, 132, '2026-12-02 12:24:40', '2026-12-03 20:51:12'),
(169, 'apostilles/documents/wTf3WkwLwCS7Mb37vuuq3mZntXurrHNSZXVOVka5.jpg', NULL, NULL, 133, '2026-12-02 22:18:02', '2026-12-03 20:44:33'),
(170, 'apostilles/documents/ppDYJ9BHSiWcsbnYPo1wmDi6WmDrOteFFMlTcNa1.png', NULL, NULL, 134, '2026-12-02 23:18:14', '2026-12-02 23:18:14'),
(171, 'apostilles/documents/7QXLKsGqvI15A5nOdq3PGfamDeTGz1sDIyCWkTyZ.jpg', NULL, NULL, 135, '2026-12-02 23:47:54', '2026-12-02 23:47:54'),
(172, 'apostilles/documents/JmLnC4HEn3C5TPS7T9fVvb68M4cCfQ8EEfUXDuKf.jpg', NULL, NULL, 135, '2026-12-02 23:47:54', '2026-12-02 23:47:54'),
(173, 'apostilles/documents/sxQvYBYYSEr4YRya8hYAsaUO7RrD0tJynLmF3Yws.jpg', NULL, NULL, 135, '2026-12-02 23:47:54', '2026-12-02 23:47:54'),
(174, 'apostilles/documents/RZizAZ3SeKxsFttVsOVJgYTdwtPVHemD02Uut8jO.jpg', NULL, NULL, 135, '2026-12-02 23:47:54', '2026-12-02 23:47:54'),
(175, 'apostilles/documents/YE8y4Vfkitmf2LcklMPKQnjUXoNmwrVz3X9DI5Zo.jpg', NULL, NULL, 135, '2026-12-02 23:47:54', '2026-12-02 23:47:54'),
(176, 'apostilles/documents/th4pY023z42GHdy7Yaue9QSC1z0vlrwdYdORauM8.jpg', NULL, NULL, 136, '2026-12-03 12:29:32', '2026-12-03 20:44:07'),
(177, 'apostilles/documents/oaGJG9tg9BlIgdXlOWnZXwOCqJkW6Fe7JuHkkK1O.jpg', NULL, NULL, 137, '2026-12-03 12:46:27', '2026-12-03 20:43:51'),
(178, 'apostilles/documents/Y5bNZkh64cqlhjJrJPxCik9h3CCL965MEu6i0Lux.jpg', NULL, NULL, 138, '2026-12-03 12:56:35', '2026-12-03 20:43:15'),
(179, 'apostilles/documents/f76oXy3XKKoEgaQ292r2D7PBSWOqDfakD0CJ2M1l.jpg', NULL, NULL, 139, '2026-12-03 13:11:33', '2026-12-03 19:06:57'),
(180, 'apostilles/documents/RVk8azVjfokTyo2Tu2s2PMQ8UuS1hsyA1zfJubgI.jpg', NULL, NULL, 140, '2026-12-03 13:54:25', '2026-12-03 20:41:32'),
(181, 'apostilles/documents/997HVXAvzTHnv8Xb25w1QGj8MkNGzQRMz5vL9MYQ.jpg', NULL, NULL, 141, '2026-12-03 14:08:33', '2026-12-03 20:38:32'),
(182, 'apostilles/documents/Zc2tEUKxfwkCtlcHczLcsvB3qb08SfzJEzIxuo0B.jpg', NULL, NULL, 142, '2026-12-03 14:15:28', '2026-12-06 21:03:12'),
(183, 'apostilles/documents/lhMaMvQ73cXAoegmcqz0PTW2tns8xGfI4dL6jFsE.jpg', NULL, NULL, 143, '2026-12-03 16:09:03', '2026-12-03 20:32:39'),
(184, 'apostilles/documents/nJdTX9WIGfKblLIxcTs5ccQp1UYDVJIw2374F3he.jpg', NULL, NULL, 144, '2026-12-03 16:13:28', '2026-12-03 19:12:42'),
(185, 'apostilles/documents/fgv8LtB5FBdwb9jGH07fdJwox7iEJ7S6rAOUTGga.jpg', NULL, NULL, 145, '2026-12-03 21:32:12', '2026-12-03 21:32:12'),
(186, 'apostilles/documents/zZonq9EEHuEUxvyodUrdvuZpOPv5vJrxOXQQ5oeB.jpg', NULL, NULL, 145, '2026-12-03 21:38:58', '2026-12-03 21:38:58'),
(187, 'apostilles/documents/5OmWWvbPh3ZltV16F7JfZdktwRjcXnamvqCpw9wK.jpg', NULL, NULL, 145, '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(188, 'apostilles/documents/hqXffk9X168oeIB2LIeLUqV7dp85CQuODMhe8LsV.jpg', NULL, NULL, 145, '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(189, 'apostilles/documents/G7OZWS0IS0BRSDGdCBLg740nmYlbOhDarGzHitgo.jpg', NULL, NULL, 145, '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(190, 'apostilles/documents/I5TQcCYmal90DHIYsPKyoIQsiYnb8OR9y9wyym7c.jpg', NULL, NULL, 145, '2026-12-03 21:44:51', '2026-12-03 21:48:29'),
(191, 'apostilles/documents/bOEzxkEWKiNAl3Y8yAxrRZZPHaGx3azaAL2Eprib.jpg', NULL, NULL, 145, '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(192, 'apostilles/documents/rFycFls912s0no3LhiQmCQj2SVkMimKcbQX9jHEq.jpg', NULL, NULL, 146, '2026-12-08 11:44:31', '2026-12-10 14:57:04'),
(193, 'apostilles/documents/FCuZGcwShyEbxZDS9BJGYCALeqFNSN6rQfrP9y8V.jpg', NULL, NULL, 147, '2026-12-08 12:14:28', '2026-12-10 15:04:46'),
(194, 'apostilles/documents/xjyXdDJygMFgEdKo9VaPInhLN0KzBmQAQAxFKxMJ.jpg', NULL, NULL, 148, '2026-12-08 12:31:31', '2026-12-10 15:10:05'),
(195, 'apostilles/documents/Vovm9v9Zimqqys0OxE4Du5JDEpfiSM1Pi0hkKspl.jpg', NULL, NULL, 149, '2026-12-08 12:44:28', '2026-12-10 14:59:22'),
(196, 'apostilles/documents/1d1h3DAXj7vghweUEQcR3TodyIZPvT72Uiyzw2r1.jpg', NULL, NULL, 150, '2026-12-08 13:15:15', '2026-12-10 21:36:05'),
(197, 'apostilles/documents/NblGxsZqQwCbSzQcFRAXSOwFijgTIPZtmeCHjW6n.jpg', NULL, NULL, 151, '2026-12-08 13:25:41', '2026-12-10 21:46:08'),
(198, 'apostilles/documents/fXhBrE7jW73AyEUWnpLOf1IHlOH34au0an8yviaf.jpg', NULL, NULL, 152, '2026-12-08 14:45:29', '2026-12-10 15:16:49'),
(199, 'apostilles/documents/HTQL5BGAx7dl8ixPvHDALNeEqWIHkuArpkRo0LEV.jpg', NULL, NULL, 153, '2026-12-08 15:09:21', '2026-12-10 21:11:49'),
(200, 'apostilles/documents/InTJWivVdiOlwqGvv383c1TvB3cBFudJKSPYIw4M.jpg', NULL, NULL, 154, '2026-12-08 15:24:01', '2026-12-10 21:49:59'),
(201, 'apostilles/documents/UuklawdYmogEZO6p2JyAkcmPOE8Rm8PikgiBLBp8.jpg', NULL, NULL, 155, '2026-12-09 01:24:36', '2026-12-10 21:28:17'),
(202, 'apostilles/documents/MFPTL9OTnezaxMzAprXKVs1AY5YznuJlsmg8gCTR.jpg', NULL, NULL, 156, '2026-12-09 01:47:24', '2026-12-10 21:44:47'),
(203, 'apostilles/documents/GdNCb1eWC0kVlLy3nLBoBFlNvZkJDtUqHFAnEMiQ.jpg', NULL, NULL, 157, '2026-12-09 17:57:39', '2026-12-10 21:21:21'),
(204, 'apostilles/documents/YGdctFDpPbHUEOCTi0xaBj3XKDBoD90zgDK4mlJ7.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(205, 'apostilles/documents/XREeNsXrIVoRvzsUMuerbxP7XPBVwhzMQ21mFYUq.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(206, 'apostilles/documents/nloelVt4JMY1INd1DwfmdUJ2zsiIzXg3PAT8QmtH.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(207, 'apostilles/documents/2AhRy3FNWnGOpV8pEej8XnJPOemCTPUh8SVIIrCk.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(208, 'apostilles/documents/2WgbRpyckJI2yc2rmZRw03uBvF1p6UPTp2aCiNXc.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(209, 'apostilles/documents/i8xZucXJKg1LH9q1r38ZUA7xCJ2LKkIRgSfn9tPR.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(210, 'apostilles/documents/W6vjIXeWB5hQVD183uXOyQLsBOBDpH13sHqJFEbR.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(211, 'apostilles/documents/uhAWTQQRk9wGP7aFHnav3gf8a4yEn1KvS8oS1qUE.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(212, 'apostilles/documents/zMIzIfP65zk2oI7lK6mg3zmNouWLiPQaKA9cZfaT.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(213, 'apostilles/documents/Vm80zEmQnUx8I4bSsrpVcvoh3wzsPrB1hvc1E5xN.jpg', NULL, NULL, 158, '2026-12-09 23:07:23', '2026-12-09 23:07:23'),
(214, 'apostilles/documents/5dS5sYOIgc3HLOuNk1kzzaOCQ7SBPI8Lo89iQL7v.jpg', NULL, NULL, 159, '2026-12-10 14:49:49', '2026-12-10 14:50:35'),
(215, 'apostilles/documents/qeJ4Sh4mbsvYTBI7KrVQO0Fr9cipW47fV5Sbv3Bg.jpg', NULL, NULL, 160, '2026-12-12 14:03:54', '2026-12-12 14:03:54'),
(216, 'apostilles/documents/4S6Oq8izwtdvwLXET8lQVX6NErpTykYvdFP8Rezu.jpg', NULL, NULL, 161, '2026-12-12 14:07:25', '2026-12-12 14:07:25');

-- --------------------------------------------------------

--
-- Table structure for table `apostile_document_sections`
--

CREATE TABLE `apostile_document_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `apostile_document_id` bigint(20) UNSIGNED NOT NULL,
  `section_type` varchar(255) DEFAULT NULL,
  `dsb_sign_image` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `apostile_document_sections`
--

INSERT INTO `apostile_document_sections` (`id`, `apostile_document_id`, `section_type`, `dsb_sign_image`, `date`, `name`, `designation`, `location`, `created_at`, `updated_at`) VALUES
(5, 6, 'Attested', 'apostilles/sections/I1UGIpQtbuGxDBkuUQ8NzfaQyYWplMPudsDt92FM.jpg', '2026-10-03', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-10-03 09:20:21', '2026-10-03 09:20:21'),
(6, 7, 'Attested', 'apostilles/sections/livacgPkMaykraIIHvni6PpmOimvn9Kf5DZbHvCV.jpg', '2026-10-03', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-10-03 09:20:21', '2026-10-03 09:20:21'),
(10, 11, 'Attested', NULL, '2026-10-14', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-10-14 15:40:46', '2026-10-14 15:40:46'),
(11, 12, 'Attested', NULL, '2026-10-14', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-10-14 15:40:46', '2026-10-14 15:40:46'),
(12, 13, 'Attested', NULL, '2026-10-14', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-10-14 15:40:46', '2026-10-14 15:40:46'),
(13, 14, 'Attested', 'apostilles/sections/c9pVEeeKxXtS7uRgGD2v1PTvffeB0OzhXjbj6PUG.jpg', '2027-12-12', NULL, 'Assistant Secretary  Law and Justice Division', NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(14, 15, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(15, 16, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(16, 17, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(17, 18, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(18, 19, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(19, 20, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-10-15 21:31:50', '2026-10-15 21:31:50'),
(22, 23, 'Attested', 'apostilles/sections/UOFIoPBVaPwB5mgTAIlQIeamchteTQdu6cfFrBNq.jpg', '2026-12-12', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary  Law and Justice Division', NULL, '2026-10-19 14:55:26', '2026-10-25 13:37:03'),
(23, 24, 'Attested', 'apostilles/sections/IygVwx03H9RmV217YEvAQR3dbvjZoSyPSCf1n2ZB.jpg', '2026-10-25', 'Md. Nasir Uddin Khan', 'Superintendent of police  Dhaka', NULL, '2026-10-27 14:35:50', '2026-10-27 14:37:52'),
(25, 25, 'Verified', 'apostilles/sections/NZ6TELssEWpSU4jKAQUGTpcM6tbgix0FAzmVMZ7Y.png', '2026-12-12', 'Brig Gen Dr. Md. Zahid Hossain (Retd)', 'Controller of Examinations  IUBAT—International University of Business Agriculture and Technology', NULL, '2026-11-16 23:36:20', '2026-11-16 23:36:20'),
(26, 25, 'Verified', 'apostilles/sections/EFBQ5drBtPACA9HK3ovmHGSfsJ73uEVHpLvcSLd1.jpg', '2026-09-09', 'Brig Gen Dr. Md. Zahid Hossain (Retd)', 'Controller of Examinations  IUBAT—International University of Business Agriculture and Technology', NULL, '2026-11-16 23:37:30', '2026-11-16 23:37:30'),
(27, 26, 'Attested', 'apostilles/sections/dANshlxGcHvM8dDUym48L0G8ccKltObdxhqxcG0e.jpg', '2026-11-17', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-11-17 13:01:57', '2026-11-17 13:01:57'),
(28, 27, 'Attested', 'apostilles/sections/PzqZJQhHXyg22zYOQmx4ZeOhI34t1PZ3OMC3RrVx.jpg', '2026-11-17', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-11-17 13:01:57', '2026-11-17 13:01:57'),
(29, 28, 'Attested', 'apostilles/sections/kiacl4dRZ49be65DiFTrypJsJva4Peb7BMXTbLgS.jpg', '2026-11-16', 'Rizna Nahar', 'Attestation officer American International University Bangladesh', NULL, '2026-11-17 13:02:37', '2026-11-17 13:22:04'),
(30, 28, 'Attested', 'apostilles/sections/TirsvimSdmaIsI3Nsb2Pk1b0AEb2YqYLqMtzqHrR.jpg', '2026-11-16', 'Brig Gen Dr. Md. Zahid Hossain (Retd)', 'Controller of Examinations American International University Bangladesh', NULL, '2026-11-17 13:22:04', '2026-11-17 13:22:04'),
(31, 29, 'Attested', 'apostilles/sections/C7Ptuh93rj4I8Bm26j7Wh6mej6vsbbALdrDgGLNq.jpg', '2026-11-16', 'Nasima Akter Khatun', 'Deputy Director University Grants Commission of Bangladesh (UGC)', NULL, '2026-11-17 13:38:14', '2026-11-17 13:38:14'),
(32, 30, 'Attested', 'apostilles/sections/PnBLXFhSn2lSxl0L94FbL6WtvL92lBFqjsfhJZIU.jpg', '2026-11-16', 'Nasima Akter Khatun', 'Deputy Director University Grants Commission of Bangladesh (UGC)', NULL, '2026-11-17 13:40:52', '2026-11-17 13:40:52'),
(33, 31, 'Attested', 'apostilles/sections/dasfGQSRNR9Xj3b0Ns59z4PflxjijEO5WIiHGOjY.jpg', '2026-11-16', 'Rizna Nahar', 'Attestation officer Stamford University Bangladesh', NULL, '2026-11-17 14:21:27', '2026-11-17 14:21:27'),
(34, 31, 'Attested', 'apostilles/sections/y8IzzF4OtSw2fPk4iQSj2qGjc9BlHabtr8CftOQC.jpg', NULL, 'Brig Gen Dr. Md. Zahid Hossain (Retd)', 'Controller of Examinations Stamford University Bangladesh', NULL, '2026-11-17 14:21:27', '2026-11-17 14:21:27'),
(35, 32, 'Attested', 'apostilles/sections/yLUKmU6UhmXXATs9Wea56giyPtVB85GC3buTwAkB.jpg', '2026-11-16', 'Rizna Nahar', 'Attestation officer Stamford University Bangladesh', NULL, '2026-11-17 14:24:31', '2026-11-17 14:24:31'),
(36, 32, 'Attested', 'apostilles/sections/TBCohkPNlKcM37IdT3XW36d51lBl5R75CPJ7rnS5.jpg', '2026-11-16', 'Brig Gen Dr. Md. Zahid Hossain (Retd)', 'Controller of Examinations Stamford University Bangladesh', NULL, '2026-11-17 14:24:31', '2026-11-17 14:24:31'),
(37, 33, 'Attested', 'apostilles/sections/ZvNc8LkH9MbEASgylBy3TcqfcTOo95JfhwPmiDqx.jpg', '2026-11-19', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-11-19 21:10:44', '2026-11-19 21:10:44'),
(38, 34, 'Attested', 'apostilles/sections/a1zrX9hmO5mDpufcE2KX7lokgWVVNHX1dA7aUcPl.jpg', '2026-11-13', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-11-19 22:23:12', '2026-11-19 22:23:12'),
(39, 35, 'Attested', 'apostilles/sections/b0nhzTIpna0oIS10BMIRMh1l1KvZk1N7fKtzsjaU.jpg', '2026-11-19', 'Tapash Kumar Bhowmik', 'Assistant Secretary Law and Justice Division', NULL, '2026-11-19 22:29:48', '2026-11-19 22:29:48'),
(40, 36, 'Attested', 'apostilles/sections/wFbgj0X2Etw76qOx6Dzttr4uBD2cGGkeohW48jh5.png', '2026-11-08', 'MD KAMAL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-19 22:31:25', '2026-11-19 22:31:25'),
(41, 37, 'Attested', 'apostilles/sections/vUyNcNQLOzoymuWnrAncdPaADpNMJ7uGx1UBCc9N.png', '2026-11-17', 'Tapash Kumar Bhowmik', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-19 22:33:53', '2026-11-19 22:37:00'),
(42, 38, 'Attested', 'apostilles/sections/iMop2pXfFNlucP4P6vl6jFEJOneODBxyTPjMmHYX.jpg', '2026-11-17', 'Tapash Kumar Bhowmik', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-19 22:55:11', '2026-11-19 22:55:11'),
(43, 39, 'Attested', 'apostilles/sections/VmslQkMHTx1qMKsrq8l5BXPZJFNjMQLHkLrZjBET.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-20 23:56:33', '2026-11-21 12:32:12'),
(44, 40, 'Attested', 'apostilles/sections/MaEuWyTRrK2cyyT7ehYhSWuygy2EFb8kPdRElr4Z.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 13:15:06', '2026-11-21 13:15:06'),
(45, 41, 'Attested', 'apostilles/sections/wcvuE1wupb5j7DTXJmUsE9vejvKKGp0JHnSMa9AF.jpg', '2026-11-19', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 13:41:08', '2026-11-21 13:41:08'),
(46, 42, 'Attested', 'apostilles/sections/ERkQmHofIXtwwcrWJhuqXWMzdpA4dcsb0K8XPJ4r.jpg', '2026-11-18', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 15:27:11', '2026-11-21 15:27:11'),
(47, 43, 'Attested', 'apostilles/sections/VjvwDCgs9K3l1IwuDE32aiK3ohR7elZc3kf5YTUl.jpg', '2026-11-18', 'MD NAIMUL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 15:40:33', '2026-11-21 15:40:33'),
(48, 44, 'Attested', 'apostilles/sections/cUW7MhfgWBnfPw3VnliIDaIhGOE5blFQrgx4jRnL.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 15:49:35', '2026-11-21 15:49:55'),
(49, 45, 'Attested', 'apostilles/sections/RTG9w5tgKMa4ZuvRBbOGaJrY1EQVUGZtXcEXoFRO.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:08:06', '2026-11-21 23:08:45'),
(50, 46, 'Attested', 'apostilles/sections/gtmjE9GF0RyEhT0iVjyEcCoLnqV5USKxMvlisu1V.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:17:50', '2026-11-21 23:17:50'),
(51, 47, 'Attested', 'apostilles/sections/fsBIIAFnf28n4o1wIDvSIZT0QBMofxu2Dx9SHPEZ.jpg', '2026-11-18', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:25:34', '2026-11-23 00:14:11'),
(52, 48, 'Attested', 'apostilles/sections/VTO6WY5bwv4Mphi4kRHLjsXR1LqoySB7FKq21KuX.jpg', '2026-11-18', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:35:28', '2026-11-21 23:35:28'),
(53, 49, 'Attested', 'apostilles/sections/VPfz7mtpuqKh9XVQ8jAH06SB0ka0lnXguKnnhQv9.jpg', NULL, 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:44:26', '2026-11-21 23:44:26'),
(54, 50, 'Attested', 'apostilles/sections/oBaid4EU91PXyC7kSce6zkzaWUkFQynOetoCk49X.jpg', '2026-11-18', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:45:45', '2026-11-21 23:45:45'),
(55, 51, 'Attested', 'apostilles/sections/xLrKiBTdHjN5GVB6wWq3nF38Y3x9sZbSCSgR4GoN.jpg', '2026-11-18', 'MD KAMAL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-21 23:57:27', '2026-11-21 23:57:27'),
(56, 52, 'Attested', 'apostilles/sections/KpekhoNqrAypC5ypvj5hWJ12kifxcNWFHnI0Ymin.jpg', '2026-11-18', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 00:14:09', '2026-11-22 00:14:09'),
(57, 53, 'Attested', NULL, NULL, 'MD KAMAL HASAN', 'Board of Intermediate and Secondary Education, Comilla', NULL, '2026-11-22 13:15:56', '2026-11-22 13:15:56'),
(58, 54, 'Attested', 'apostilles/sections/SDcgXLclnCf1vpDhaHPr0CCRe1xuoCqjFTpJw7nx.jpg', '2026-11-18', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 13:31:56', '2026-11-22 13:31:56'),
(59, 55, 'Attested', 'apostilles/sections/BzTRNWsagaNEfjz9P6sCdh8gcP1gIR9j4E46kJni.jpg', '2026-11-18', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 13:43:46', '2026-11-22 13:43:46'),
(60, 56, 'Attested', 'apostilles/sections/X469yuhYTJRodLHAkUFpJond1bM40BZQgJqaQgVS.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 14:04:29', '2026-11-22 14:04:29'),
(61, 57, 'Attested', 'apostilles/sections/bSHMIHpbZ5ixoIoLweEWdp3Q84pl1SMSjXoFNnv0.jpg', '2026-11-18', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 14:38:28', '2026-11-22 14:38:28'),
(62, 58, 'Attested', 'apostilles/sections/I6Ta2I2iwfHOOhJJVaxd7wARzJKGsUjWjlqhcr6I.jpg', '2026-11-18', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 14:49:26', '2026-11-22 14:49:26'),
(63, 59, 'Attested', 'apostilles/sections/tgl9sIbdPmWDbVav0N1qpGRxHujF3f4kZ6Tagx6B.jpg', '2026-11-18', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 15:02:24', '2026-11-22 15:02:24'),
(64, 60, 'Attested', 'apostilles/sections/ngTfHOMpUrjsvyiwZsgUXXVY2kS07Df8X5fBQdOS.jpg', '2026-11-18', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 15:11:41', '2026-11-22 15:11:41'),
(65, 61, 'Attested', 'apostilles/sections/yhbQaJPjRIVghEMmuPnhKL32zQbV1OC1nqfwpoAa.jpg', '2026-11-04', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 15:18:44', '2026-11-22 18:44:20'),
(66, 62, 'Attested', 'apostilles/sections/DlikqhceIHIUJXMFUjmpolj3OVAW3WNY4t1pMCAE.jpg', '2026-11-18', 'MD MIJAN RAHMAN', 'Superintendent of Police', 'Noakhali', '2026-11-22 15:30:15', '2026-12-04 01:10:49'),
(67, 63, 'Attested', 'apostilles/sections/NPC7chhJNW02WJpQATKuGo2BskCbB49jzozJeBGC.jpg', '2026-11-21', 'Md Mijan Rahman', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 15:35:48', '2026-11-22 15:47:44'),
(68, 64, 'Attested', 'apostilles/sections/1g27runBQJGCAyMEgx6CMn4ori5D5HfcPY0QYWGB.jpg', '2026-11-18', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 16:49:42', '2026-11-22 16:51:09'),
(69, 65, 'Attested', 'apostilles/sections/NYtDJYzliccgPBThoSEsRTtZfbgYKymqqeLHs6ZH.jpg', '2026-11-04', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-22 18:38:19', '2026-11-22 18:38:59'),
(70, 66, 'Attested', 'apostilles/sections/4C3BXO8SgLrviA16atqtxZ5XfrKco7myxKuSsJGo.jpg', '2026-11-19', 'Tapash Kumar Bhowmik', 'senior Assistant Secretary  Law and Justice Division', NULL, '2026-11-22 19:14:09', '2026-11-22 19:14:09'),
(71, 67, 'Attested', 'apostilles/sections/UIqcGTrZailDhlj25nczKuwIOxguVfWVNFsRrMDN.jpg', '2026-11-19', 'Tapash Kumar Bhowmik', 'senior Assistant Secretary  Law and Justice Division', NULL, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(72, 68, 'Attested', 'apostilles/sections/PVgFTvYJ3Ty7BC1VLOLixtfEjHDivVph1ZbQvCqu.jpg', '2026-11-19', 'Tapash Kumar Bhowmik', 'senior Assistant Secretary  Law and Justice Division', NULL, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(73, 69, 'Attested', 'apostilles/sections/sURwZdRadZwjiIsIExmb648bHbmhCisgbxm5U3Vz.jpg', '2026-11-19', 'Golam Mohammad Faruk', 'Assistant Secretary  Law and Justice Division', NULL, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(74, 69, 'Certified', 'apostilles/sections/y94fXLztn4dMDI8FRuKIJItR0VUSIEWjv925I2mn.jpg', '2026-11-19', 'Zorna mahar', 'Assistant Secretary  Law and Justice Division', NULL, '2026-11-22 19:24:11', '2026-11-22 19:24:11'),
(75, 70, 'Attested', NULL, '2026-11-03', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-24 13:15:26', '2026-11-24 15:38:45'),
(76, 71, 'Attested', 'apostilles/sections/wMHO5HP12RpvBUKiuybwdiAjcmr1quFC3RSCwPPl.jpg', '2026-11-03', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-24 15:43:53', '2026-11-24 15:43:53'),
(77, 72, 'Attested', 'apostilles/sections/MCmkzdlC4I2Z4c3uASfWpgPA6ZrPxWL5LQOl2ONj.jpg', '2026-11-16', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-25 11:27:35', '2026-11-25 11:27:35'),
(78, 73, 'Attested', 'apostilles/sections/PnApufqA97lB4W8j7fw3bOSPwC1CpkCaLpak2O2h.jpg', '2026-11-19', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-25 11:44:07', '2026-11-25 11:44:07'),
(79, 74, 'Attested', 'apostilles/sections/zwFo4R5mLYxsAyIORY7zr87O4XazclTK99DnyZ5V.jpg', '2026-11-25', 'Md. Aklasur Rahaman', 'Assistant Controller of Examinations National University', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(80, 74, 'Attested', 'apostilles/sections/VO3SDhEeOiziXQfs7HsVGY6gkrTGM0CqKAAzJYa3.jpg', '2026-11-25', 'Muhammad Habibur Rahman', 'Deputy Controller of Examinations National University', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(81, 74, 'Attested', 'apostilles/sections/4Xbabg8JNTXqEvaqL3AwreoSr54n9S9I7GMeLvhc.jpg', '2026-11-25', 'Md. Golam Mostafa', 'Additional Director University Grants Commission of Bangladesh (UGC)', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(82, 74, 'Attested', 'apostilles/sections/9uKZafYmxMGIfZO7ImTlUz9EwjtWFshzsatD104T.jpg', '2026-11-25', 'Golam Mohammad Faruk', 'Research Officer Secondary & Higher Education Division', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(83, 75, 'Attested', 'apostilles/sections/NrqdVOwOXPtQwZ62JuOMl3DNnMA2AuTHFRokEdlr.jpg', '2026-11-25', 'Md. Aklasur Rahaman', 'Assistant Controller of Examinations National University', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(84, 75, 'Attested', 'apostilles/sections/uFEOW8FfpRVwGWPHpkXX9f6qTm0GZgAw9I34KPFD.jpg', '2026-11-25', 'Muhammad Habibur Rahman', 'Deputy Controller of Examinations National University', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(85, 75, 'Attested', 'apostilles/sections/Yv0NdmZESMrMLINXuz6uM8HR3wYJtnybBHWCC5vb.jpg', '2026-11-25', 'Md. Golam Mostafa', 'Additional Director University Grants Commission of Bangladesh (UGC)', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(86, 75, 'Attested', 'apostilles/sections/Y7UC7tAYiq92s4q4vVrCf6dtAqQY1Fi9pVfnBeJA.jpg', '2026-11-25', 'Golam Mohammad Faruk', 'Research Officer Secondary & Higher Education Division', NULL, '2026-11-25 14:44:06', '2026-11-25 14:44:06'),
(87, 76, 'Attested', 'apostilles/sections/YeSjuhNjgNvK0vz7eFyjk5Drvv8GXNQccUgFaFhA.jpg', '2026-11-11', 'MD KAMAL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-25 15:28:12', '2026-11-25 15:47:52'),
(88, 77, 'Attested', NULL, NULL, 'SHAMIMA PARVIN', 'Board of Intermediate and Secondary Education, Comilla', NULL, '2026-11-25 23:39:20', '2026-11-25 23:39:20'),
(89, 78, 'Attested', 'apostilles/sections/72j54vo9Y9FmWhNyo0CaO8pOs0TyWZUiaNGhXKAb.jpg', '2026-11-05', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 00:19:08', '2026-11-26 00:19:08'),
(90, 79, 'Attested', 'apostilles/sections/dILpaSdOz3Y8iL0QhsFXb9aAFZCISLYqM3gCluOj.jpg', '2026-11-25', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 00:28:10', '2026-11-26 00:28:10'),
(91, 80, 'Attested', 'apostilles/sections/RyxZyCBeGaUktqiL6mDkBM39VxrE0hhOClR2sMZn.jpg', '2026-11-15', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 00:32:27', '2026-11-26 00:32:27'),
(92, 81, 'Attested', 'apostilles/sections/CmxdMLuJADt0Z3WadlqTELQkXjn1ADvqlJe5Vlu1.jpg', '2026-11-03', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 00:39:11', '2026-11-26 00:39:11'),
(93, 82, 'Attested', 'apostilles/sections/yteDSyNgkH62XJ2ry4Yaj3M4VsaeywedkQ0JFup0.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 00:48:58', '2026-11-26 01:35:28'),
(94, 83, 'Attested', 'apostilles/sections/hbhivZmKluDAZVew8QIHk8JMFRw315O21PwVW98j.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 00:48:58', '2026-11-26 01:35:28'),
(95, 84, 'Attested', 'apostilles/sections/wzFlET3ZJIjz7Lpa45cGI0Iiglo782E4Zd1Xtt1b.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 00:48:58', '2026-11-26 01:35:28'),
(96, 85, 'Attested', 'apostilles/sections/iUHL8N2w4scdAqgLsvdbfE1QVeykS1pBs7QXwGTt.jpg', NULL, 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(97, 86, 'Attested', 'apostilles/sections/9pEW98KLAD5zTi2qdbyCzRdCMbwCPm8K34L3BTyY.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'Md. Nasir Uddin Khan', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(98, 87, 'Attested', 'apostilles/sections/QRJ6vA7wZdHVuaJv4u2DaBweWLVvttAu8vdBF1R2.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(99, 88, 'Attested', 'apostilles/sections/DO6OU6RxG1wKWZTedJ6Gg68DUMyh26MF0BuJ0Sjt.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(100, 89, 'Attested', 'apostilles/sections/07GjdMT5M3wc3gEOY0noTdLVGQDU5lDV60MQRIpW.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(101, 90, 'Attested', 'apostilles/sections/5bz0SPQRlJnhMZIYWe6ewHz6DGEGAJngtUqYol1u.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(102, 91, 'Attested', 'apostilles/sections/Sx8ioIBDhpfKzo6f8S7LRJ927hC3oHOE9s1lYFve.jpg', '2026-11-25', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary Law and Justice Division', NULL, '2026-11-26 01:47:12', '2026-11-26 01:47:12'),
(103, 92, 'Attested', 'apostilles/sections/rL2bpV52qJnBEaVbjGWQGHlG80CVtMYi5NJnN8R1.jpg', '2026-10-29', 'MD SHEIKH JAHID', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 01:57:12', '2026-11-26 01:57:12'),
(104, 93, 'Attested', 'apostilles/sections/LW6B5yoAYKqMTUBZrr7LYB0h6d77cDHz2pCRyVPH.jpg', '2026-11-17', 'MD ANISUZZAMAN PPM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 02:04:27', '2026-11-26 02:04:27'),
(105, 94, 'Attested', 'apostilles/sections/vZ4CNsH73RfHSNEpwIpkI9J1SqgN5K8jwfu4oOU7.jpg', '2026-11-01', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 02:11:46', '2026-11-26 02:11:46'),
(106, 95, 'Attested', 'apostilles/sections/oOwXJbaJacgIOFAzMZEa74yfsmzdjPa2c8FvxjHu.jpg', '2026-11-03', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 02:16:20', '2026-11-26 02:16:20'),
(107, 96, 'Attested', 'apostilles/sections/JYwusnTTVmYWYTaxpWQycTA9KtTTpgsbMwZBrBK2.jpg', '2026-11-09', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 02:20:41', '2026-11-26 02:20:41'),
(108, 97, 'Attested', 'apostilles/sections/lRl47Pjsb9gxqhqgBpHCd1NkOiiRrMHiSzttayGV.jpg', '2026-11-24', 'MD NAIMUL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 15:25:16', '2026-11-26 15:25:16'),
(109, 98, 'Attested', 'apostilles/sections/iMlsYKUOd95vwtAmebNfFJcWx2XMY94q28oj4lKq.jpg', '2026-11-25', 'MD NAIMUL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 15:29:33', '2026-11-26 15:29:33'),
(110, 99, 'Attested', 'apostilles/sections/rQG9Xc6qcwFSsPfOrGsbmKelFanBNq5IA8gp3Mxi.png', '2026-11-12', 'MD SHAHIDUL ISLAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 15:37:16', '2026-11-26 15:37:16'),
(111, 100, 'Attested', 'apostilles/sections/fCwShsyfvHiRYX2wSeqmNk1d9ezT3akqtQErmbkS.png', '2026-11-09', 'MD SHAHIDUL ISLAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 15:48:09', '2026-11-26 15:48:09'),
(112, 101, 'Attested', 'apostilles/sections/EVLeIUq97yYN3fDw3SBef3f5D6SQU0kiExZrkcVS.jpg', '2026-11-25', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 21:22:09', '2026-11-26 21:22:09'),
(113, 102, 'Attested', 'apostilles/sections/x8iarze2ss09gTXb4hQ83NsUTMNvL458DIsRN9kY.jpg', '2026-11-22', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 21:31:48', '2026-11-26 21:31:48'),
(114, 103, 'Attested', 'apostilles/sections/TIpeOAYD6wvLlQ2kZzpNFODlOgFLyBiqRcMJQLYi.jpg', '2026-11-19', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-26 21:38:32', '2026-11-26 21:38:32'),
(115, 104, 'Attested', 'apostilles/sections/knub2A88Q0v87779FJ0karNRTrgSlNzqdCBvBLGF.jpg', '2026-11-28', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 13:35:45', '2026-11-28 13:35:45'),
(116, 105, 'Attested', 'apostilles/sections/ChNOPgfCsoHxiQDrjSTYN8NBMflkCURydv06rc5M.png', '2026-11-28', 'MD SHAHIDUL ISLAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 15:23:36', '2026-11-28 15:23:36'),
(117, 106, 'Attested', 'apostilles/sections/EITyeQDaO7h3rg9ppKRHgTNX2M0I15MaKMpvwKgk.jpg', '2026-11-26', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 15:28:47', '2026-11-28 15:28:47'),
(118, 107, 'Attested', 'apostilles/sections/4GjOK7jvCjzyR6uFKTzpsHcl6iqqeufAw9HkiTG5.jpg', '2026-11-28', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 15:34:00', '2026-11-28 15:34:00'),
(119, 108, 'Attested', 'apostilles/sections/3FAbDAePRp3h4vkBWOSwRwyu6fU9aJF99LLcPQv5.jpg', '2026-11-25', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 15:56:20', '2026-11-28 15:56:20'),
(120, 109, 'Attested', 'apostilles/sections/G2b2WNwy80KOnyzUBf5w4OIbGSDl2P7G8UuvSsLN.png', '2026-11-23', 'ABU SYED MD GOLAM AZAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 16:54:54', '2026-11-28 16:54:54'),
(121, 110, 'Attested', 'apostilles/sections/MkQ0BulnwcvO6VbBImBryA7eC9aIuNOpoMx13kle.png', '2026-11-16', 'ABU SYED MD GOLAM AZAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 17:11:04', '2026-11-28 17:11:04'),
(122, 111, 'Attested', 'apostilles/sections/51QJElSbGQ998FPjAUwSXvjxjHRNqbdvKlqYqO0R.jpg', '2026-11-11', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 17:22:47', '2026-11-28 17:22:47'),
(123, 112, 'Attested', 'apostilles/sections/OYWmslDaX6TtgdQ0hIkEZb5TQeER1IRjhGKMs2LK.jpg', '2026-11-24', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 17:29:44', '2026-11-28 17:29:44'),
(124, 113, 'Attested', 'apostilles/sections/jiRXgj84kwgOHDT8UifGoMy3iHI4yApwlVPRy3MS.png', '2026-11-17', 'ABU SYED MD GOLAM AZAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 17:50:38', '2026-11-28 17:50:38'),
(125, 114, 'Attested', 'apostilles/sections/ofNoqjnK640ekvnwbhfp6LXLOHh1U0djCkiDKf58.jpg', '2026-11-22', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 17:58:37', '2026-11-28 17:58:37'),
(126, 115, 'Attested', 'apostilles/sections/a3W2tLeio27R4IzDDrtDrfhHyebECgETJ7PIKkqr.jpg', '2026-11-19', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 18:07:28', '2026-11-28 18:07:28'),
(127, 116, 'Attested', 'apostilles/sections/gfd14IiudtfBtDGQ3UUosmWtNZTPO5eOANdNa7Ps.jpg', '2026-11-07', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 18:21:35', '2026-11-28 18:21:35'),
(128, 117, 'Attested', 'apostilles/sections/w3Cukf3e6QEVcACI5GlcoJNPmYS4TCqrot1h6Ifw.jpg', '2026-11-18', 'MD NAIMUL HASAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-28 22:24:29', '2026-11-28 22:24:29'),
(129, 118, 'Attested', 'apostilles/sections/yNZzikdzS5OIfDpfv8PsbMlqEbmqwupscT44EVVc.jpg', '2026-11-21', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 11:41:20', '2026-11-29 11:41:20'),
(130, 119, 'Attested', NULL, '2026-11-16', 'SHAMIMA PARVIN', 'Board of Intermediate and Secondary Education, Comilla', NULL, '2026-11-29 11:43:31', '2026-11-29 11:43:31'),
(131, 120, 'Attested', NULL, '2026-11-18', 'MST NASIMA AKTER', 'senior Assistant Secretary  Law and Justice Division', NULL, '2026-11-29 11:58:34', '2026-11-29 11:58:34'),
(132, 121, 'Attested', 'apostilles/sections/ITMCIgDDQOevsydkCSsb75DeY5C7N8kTLpYxErDP.jpg', '2026-11-14', 'MD SHAHIDUL ISLAM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 12:06:33', '2026-11-29 12:06:33'),
(133, 122, 'Attested', 'apostilles/sections/X677f0o8b1ZLOe501XQfj4tmtPLGSmD6NAHBnGkU.jpg', '2026-11-04', 'MD ANISUZZAMAN PPM', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 12:15:15', '2026-11-29 12:15:15'),
(134, 123, 'Attested', 'apostilles/sections/J04WsXCTYfELjjKlqYHmAs73a9q4AmYjI8yClPxD.jpg', '2026-11-18', 'Sk Misbah uddin', 'Md siddiqur Rahman', NULL, '2026-11-29 12:18:40', '2026-11-29 12:18:40'),
(136, 125, 'Attested', 'apostilles/sections/ePMwyXrFFCC4vgksDaqvheCcuyG1oW2spU29jmJt.jpg', '2026-11-28', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 12:27:25', '2026-11-29 12:27:25'),
(137, 126, 'Attested', 'apostilles/sections/kxuvQs8Lv27p57PeMW2IwZljfE1hQKpR2JkAjZcl.jpg', '2026-11-21', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 12:50:12', '2026-11-29 12:50:12'),
(138, 127, 'Attested', 'apostilles/sections/KQAPkidNN9JlxACisiye9gbDUBEr8RI5gs1h7WQQ.jpg', '2026-11-09', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 12:59:45', '2026-11-29 12:59:45'),
(139, 128, 'Attested', 'apostilles/sections/LE9CWl4zZln88FZaZHhWJirWuJYJI0eELurGWk88.jpg', '2026-11-22', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 13:19:59', '2026-11-29 13:19:59'),
(140, 129, 'Attested', 'apostilles/sections/2A2KlkkhdLrPQP8CgXXQo0Znhr60dD2d0CNK0hdS.jpg', '2026-11-15', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 13:26:37', '2026-11-29 13:26:37'),
(141, 130, 'Attested', 'apostilles/sections/CbkoFL15LN64FyHTbNPAlP0at0Xkp0qunCH35IA7.jpg', '2026-11-24', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 13:30:26', '2026-11-29 13:30:26'),
(142, 131, 'Attested', 'apostilles/sections/pQgzfTosjK3PpjBplI9oIETV3KjlheVLT0ZPp1uU.jpg', '2026-11-22', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 14:30:37', '2026-11-29 14:30:37'),
(143, 132, 'Attested', 'apostilles/sections/njVJUwwGxFyt50vcri8hHl5KjfOVPCocCfqZIski.jpg', '2026-11-10', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 14:39:04', '2026-11-29 14:39:04'),
(144, 133, 'Attested', 'apostilles/sections/x1WW7MVLonHNhdVQCXXk9JITOpwr7aiLxZd9Kiry.jpg', '2026-11-28', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 14:49:47', '2026-11-29 14:49:47'),
(145, 134, 'Attested', 'apostilles/sections/E1svlgY7dnHMLGWFaF2S7zlhrlWNfV6Ke7OEnBGs.jpg', '2026-11-17', 'MST NASIMA AKTER', 'Superintendent of police', 'Cumilla', '2026-11-29 14:57:20', '2026-12-04 00:55:26'),
(146, 135, 'Attested', 'apostilles/sections/YdK0qAKuX9J4gu3bgM9kBIqXq83zvFUTfxVTkQOa.jpg', '2026-11-16', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 15:02:39', '2026-11-29 15:02:39'),
(147, 136, 'Attested', 'apostilles/sections/QcbevotInI0s2INVs7K0XqFRW4pASJtQRr6wn4C9.jpg', '2026-11-15', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 16:22:43', '2026-11-29 16:22:43'),
(148, 137, 'Attested', 'apostilles/sections/LZ16paZGYqHclB8xKbFmZY2TOTleNR1HKFM8JV0W.jpg', '2026-11-22', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 16:28:18', '2026-11-29 16:28:18'),
(149, 138, 'Attested', 'apostilles/sections/gitTybnvOLEjcn1A3eGxHzdClaFuminibD1p90d9.jpg', '2026-11-18', 'MD JAHID HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 16:38:43', '2026-11-29 16:38:43'),
(150, 139, 'Attested', 'apostilles/sections/enS1HVRlRAsYpKUe1q5Uob12XZUcOuNDsxUjJIRQ.jpg', '2026-11-28', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 16:44:47', '2026-11-29 16:44:47'),
(151, 140, 'Attested', 'apostilles/sections/uU37OeYvNxlYCbtjrFOErHAc1VgA7lf6wZX3oIUd.jpg', '2026-11-15', 'MD MIJAN RAHMAN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 20:40:29', '2026-11-29 20:40:29'),
(152, 141, 'Attested', 'apostilles/sections/G4RI0Z9l26If026BgYdF90z7bPAZPsEQZuBSSFE9.jpg', '2026-11-16', 'MD SHEIKH JAHID', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 21:14:00', '2026-11-29 21:14:00'),
(153, 142, 'Attested', 'apostilles/sections/wfjAODdkrLpUTRF6sAJiVAtUJwYTV0ZjiUtljXc6.png', '2026-11-24', 'MD ABDULLAH FARUK', 'Superintendent of police', 'Pirojpur', '2026-11-29 21:21:50', '2026-12-04 01:16:40'),
(154, 143, 'Attested', 'apostilles/sections/rIlhDcoXNtMusBfcaOIFTihIwoRh6ZUk2HtvdyDL.jpg', '2026-11-28', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-29 21:30:14', '2026-11-29 21:30:14'),
(155, 144, 'Attested', 'apostilles/sections/R9agVfq3VuBxlvBMPZ5jptI4LEWRoqWnolo3xNRa.jpg', '2026-11-21', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 04:22:30', '2026-11-30 04:22:30'),
(156, 145, 'Attested', 'apostilles/sections/wEGxIWCJ7qYthwmao2zCxiPrGguHmTtAIiOkku5p.jpg', '2026-11-10', 'MD MIJAN RAHMAN', 'Superintendent of Police', 'Rajbari', '2026-11-30 12:29:18', '2026-12-04 01:14:28'),
(157, 146, 'Attested', 'apostilles/sections/h9xr4tdQNG9HEyCVSpUm3nMIcuMjFCj5oSOts307.jpg', '2026-11-15', 'MD KAMRUL HOSSAIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 14:24:13', '2026-11-30 14:24:13'),
(158, 147, 'Attested', 'apostilles/sections/L2t32Qgsv0BwBJX8zSGVFBtBQXPojJjzjbzi0bfe.jpg', '2026-11-17', 'SHAMIMA PARVIN', 'Superintendent of police', 'Munshiganj', '2026-11-30 14:35:36', '2026-12-03 21:20:22'),
(159, 148, 'Attested', 'apostilles/sections/2WuPL6viIccRSRl8oaet40LWYFinZjuz3KrgDj25.jpg', '2026-11-17', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 14:56:42', '2026-11-30 14:56:42'),
(160, 149, 'Attested', 'apostilles/sections/TyCzbyOdGs2hRyagqIq7LzFJmY28t7MXF8SFtQNG.jpg', '2026-11-28', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 15:06:34', '2026-11-30 15:06:34'),
(161, 150, 'Attested', 'apostilles/sections/SidqEs6wzUW3WY9nyarVCafnDsC7EdWoHkJWBmey.jpg', '2026-11-05', 'MST NASIMA AKTER', 'Superintendent of police', 'Mymensingh', '2026-11-30 15:17:54', '2026-12-03 21:24:14'),
(162, 151, 'Attested', 'apostilles/sections/PR2XMW4zUHjx0bLo8tfoLpF9U9XhnwA38WXpCyoc.jpg', '2026-11-25', 'KRISNO KUMAR SP', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 15:23:50', '2026-11-30 15:23:50'),
(163, 152, 'Attested', 'apostilles/sections/LChjAHGUHwe1mQUs6ifTJBE90Nur5EQv8Wac27gD.jpg', '2026-11-21', 'KRISNO KUMAR SP', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 15:29:57', '2026-11-30 15:29:57'),
(164, 153, 'Attested', 'apostilles/sections/1WkEioFW96k7UOQFhnoYhCtpTEcPDQN5PZGiVDsa.jpg', '2026-11-22', 'KRISNO KUMAR SP', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 15:35:12', '2026-11-30 15:35:12'),
(165, 154, 'Attested', 'apostilles/sections/GrMzNgmEYGopqAuX0kqIOXH0imUJMlF4BSkJH7Qg.jpg', '2026-11-29', 'KRISNO KUMAR SP', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 15:39:26', '2026-11-30 15:39:26'),
(166, 155, 'Attested', 'apostilles/sections/H5wn3yGB9hDTRCdmQ1JtDTPVaSFqb1DKIFGjUh63.jpg', '2026-11-22', 'KRISNO KUMAR SP', 'Superintendent of Police', 'Madaripur', '2026-11-30 20:15:36', '2026-12-03 21:16:08'),
(167, 156, 'Attested', 'apostilles/sections/FQEchpC8CUzna7txUxE0o4NXpFsYKPlIoQFCW7jr.png', '2026-11-10', 'ABU SYED MD GOLAM AZAM', 'Superintendent of police', 'Netrokona', '2026-11-30 21:49:39', '2026-12-04 00:47:18'),
(168, 157, 'Attested', 'apostilles/sections/YQyDKVOTHIJOi2dhaHh4R979G3JMWA2FQpv22JqP.jpg', '2026-11-16', 'SHAMIMA PARVIN', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-11-30 21:53:19', '2026-11-30 21:53:19'),
(169, 158, 'Attested', 'apostilles/sections/v5cdJmi8thpwj6RApDRYw91DZ0fUCAEwMxUulbzv.jpg', '2026-12-01', NULL, 'Superintendent Of Police', 'Dhaka, Bangladesh', '2026-12-01 16:58:30', '2026-12-02 00:16:29'),
(170, 159, 'Attested', 'apostilles/sections/6vOBOe744UHeqFGeXbbn2o710ngwL5Ryt0yMo9Pa.jpg', '2026-12-24', 'MST NASIMA AKTER', 'Superintendent of police  Dhaka, Bangladesh', NULL, '2026-12-01 17:42:08', '2026-12-01 17:42:08'),
(171, 163, 'Attested', 'apostilles/sections/44lfm8apZb5jGWdDcJjOm0ltuwEyInnZTg5eq0t1.png', '2026-12-02', 'Tapash Kumar Bhowmik OKKK', 'Superintendent of police', 'Dhaka, Bangladesh', '2026-12-02 00:10:31', '2026-12-02 00:11:21'),
(172, 164, 'Attested', 'apostilles/sections/kEGfydqHPUb9zA8nFGLpuv47jcdlARjua0I4t408.png', '2026-12-15', 'SHAMIMA PARVIN', 'Superintendent of police', 'Dhaka, Bangladesh', '2026-12-02 00:43:41', '2026-12-02 00:43:41'),
(173, 165, 'Attested', 'apostilles/sections/qR7Snqb2cX6d7dsXPjfyc1cRvKQCf3q0y447g669.png', '2026-12-16', 'SHAMIMA PARVIN', 'Superintendent Of Police', 'Dhaka, Bangladesh', '2026-12-02 00:46:27', '2026-12-02 00:46:27'),
(174, 166, 'Attested', 'apostilles/sections/uo6XDa22onllfbFyYWBq6qtA78cGHFmUja0RRFM6.jpg', '2026-12-23', 'MD MIJAN RAHMAN', 'Superintendent of police', 'Dhaka, Bangladesh', '2026-12-02 00:57:38', '2026-12-02 00:57:38'),
(175, 167, 'Attested', 'apostilles/sections/AidivIs241XAvNEMoYvCYErZ2wpLCgxw2qdgggD1.jpg', '2026-11-28', 'SHAMIMA PARVIN', 'Superintendent of police', 'Dhaka', '2026-12-02 12:13:38', '2026-12-02 12:15:51'),
(176, 168, 'Attested', 'apostilles/sections/Vst3PeyNMB9cn1blBRREEdrUXhAyhrbHIM2vUxzN.jpg', '2026-12-01', 'SHAMIMA PARVIN', 'Superintendent of Police', 'Dhaka', '2026-12-02 12:24:40', '2026-12-02 12:24:40'),
(177, 169, 'Attested', 'apostilles/sections/MxGrlJm3IPXJJIFcnNatb8vuGMJbto4DrELlQUo3.jpg', '2026-11-24', 'MD NAIMUL HASAN', 'Superintendent of Police', 'Dhaka', '2026-12-02 22:18:02', '2026-12-03 17:32:16'),
(178, 170, 'Attested', NULL, NULL, NULL, NULL, NULL, '2026-12-02 23:18:14', '2026-12-02 23:18:14'),
(179, 171, 'Attested', 'apostilles/sections/rC9QWhMMb90xFmXBNZTViAF3Sro7DlAxbey0bi0K.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'senior Assistant Secretary', 'Law and Justice Division', '2026-12-02 23:47:54', '2026-12-03 13:44:36'),
(180, 172, 'Attested', 'apostilles/sections/iHTIAWjSkwzfu0P6uIRw4z3RTRiZILWg5CDdxkD7.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-02 23:47:54', '2026-12-03 13:44:36'),
(181, 173, 'Attested', 'apostilles/sections/ZKynXSu3rnpcmjauvl9vBTNnNTwEg8zIPtbAd8qY.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-02 23:47:54', '2026-12-03 13:44:36'),
(182, 174, 'Attested', 'apostilles/sections/MwtV8yrkCVx0LciYHRkMW4lTgPjLD4GslgsTD8s5.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-02 23:47:54', '2026-12-03 13:44:36'),
(183, 175, 'Attested', 'apostilles/sections/yKMbK88K2YYi3u1sYaqRcCPG7ep7hW9tqb2ZuFZp.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-02 23:47:54', '2026-12-03 13:44:36'),
(184, 176, 'Attested', 'apostilles/sections/lADgw3OejxCMhXktCmkdl3rNXIMEqTTukYBRvCmC.jpg', '2026-11-28', 'SHAMIMA PARVIN', 'Superintendent of Police', 'Gazipur', '2026-12-03 12:29:32', '2026-12-03 12:29:32'),
(185, 177, 'Attested', 'apostilles/sections/djzABxJcEKOxOJEO14u7KNDrpD4xaaRM0mGZod3S.jpg', '2026-11-24', 'SHAMIMA PARVIN', 'Superintendent of Police', 'Gazipur', '2026-12-03 12:46:27', '2026-12-03 12:46:27'),
(186, 178, 'Attested', 'apostilles/sections/aVZgt36jGGj2PoF5ZK81JKL33xahMYusC5VaZCaf.jpg', '2026-11-22', 'SHAMIMA PARVIN', 'Superintendent of Police', 'Gazipur', '2026-12-03 12:56:35', '2026-12-03 12:56:35'),
(187, 179, 'Attested', 'apostilles/sections/nLz4pKcvBWOMkokdPnNiD3jkLPqBdmiYUBlMwLWU.jpg', '2026-11-29', 'MD KAMRUL HOSSAIN', 'Superintendent of Police', 'Narayanganj', '2026-12-03 13:11:33', '2026-12-03 14:01:28'),
(188, 180, 'Attested', 'apostilles/sections/XcY56mKPK6o9Zy4qhcYxwd1PHWPdyPgqMcMDJSrV.jpg', '2026-11-28', 'SHAMIMA PARVIN', 'Superintendent of Police', 'Gazipur', '2026-12-03 13:54:25', '2026-12-03 13:54:25'),
(189, 181, 'Attested', 'apostilles/sections/JlX3pOCHtyhCUmY6b2fnl5aFrv96tCSYi3yLmyNO.jpg', '2026-11-29', 'MD KAMRUL HOSSAIN', 'Superintendent of Police', 'Narayanganj', '2026-12-03 14:08:33', '2026-12-03 14:08:33'),
(190, 182, 'Attested', 'apostilles/sections/hXGbzr2lk4OZv6DEgDehZwuGqdvG9KXc0a6rErgR.png', '2026-11-28', 'Md. Samsul Alam Sarkar. PPM', 'Superintendent of Police', 'Tangail', '2026-12-03 14:15:28', '2026-12-08 12:16:26'),
(191, 183, 'Attested', 'apostilles/sections/mxB02NM6NufOTxNYIP5QIUUP07ZocH0PgFbIWxFA.jpg', '2026-11-15', 'Md Anisuzzaman ppm', 'Superintendent of Police', 'MADARIPUR', '2026-12-03 16:09:03', '2026-12-03 16:12:05'),
(192, 184, 'Attested', 'apostilles/sections/XjKOZ0Vq0C8LcWMv7Z7xlsPghPwMrumq64vxtOv3.jpg', '2026-11-02', 'Mst Nasima akter', 'Superintendent of Police', 'Rajbari', '2026-12-03 16:13:28', '2026-12-03 19:12:42'),
(193, 185, 'Attested', 'apostilles/sections/N2YbmvllBDerUYQP19xQ6ks2ibqdakrjXDtkWwRG.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:32:12', '2026-12-03 21:37:03'),
(194, 186, 'Attested', 'apostilles/sections/xwd0BGhmG0EpzM5oipSijeFksGEBnKnG6sAJ0M7Q.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:38:58', '2026-12-03 21:38:58'),
(195, 187, 'Attested', 'apostilles/sections/816CecxvcgAmbhMF1e8CGPtHomrcPdMZR8NNjukV.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(196, 188, 'Attested', 'apostilles/sections/Y8GXWnC0tIYewFraRr1j8n6CIms9QFUf9PW3MBYy.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(197, 189, 'Attested', 'apostilles/sections/174QCR4Bk5ypggZFpyFzMwnxkCd0E6HU55BExIpn.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(198, 190, 'Attested', 'apostilles/sections/Qc0enZyhLcElnmSBf5f5P6wEVHIQJ7WDEhwkrqWC.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(199, 191, 'Attested', 'apostilles/sections/m3o9XffDegzA9okYI89bcn1o65BTpGjB3ubmA8HK.jpg', '2026-12-03', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-03 21:44:51', '2026-12-03 21:44:51'),
(200, 192, 'Attested', 'apostilles/sections/3cwcQlge6acSXvtCKfZa1qyAH3XGYtXZwH06dR1i.jpg', '2026-11-22', 'SHAMIMA PARVIN', 'Superintendent of Police', 'Faridpur', '2026-12-08 11:44:31', '2026-12-10 14:57:04'),
(201, 193, 'Attested', 'apostilles/sections/OUtXYUsh8VQvmGgWkUiGJ4UUwJEOAXbRnsqtnvhj.png', '2026-12-02', 'Md. Falze Elahi', 'Superintendent of Police', 'Madaripur', '2026-12-08 12:14:28', '2026-12-10 15:04:46'),
(202, 194, 'Attested', 'apostilles/sections/brryZHXMoHe2LGgOxnzi4ZvXiUCRTJHraXpuZqRH.jpg', '2026-11-18', 'Shamima Parvin', 'Superintendent of Police', 'Dhaka', '2026-12-08 12:31:31', '2026-12-10 15:10:05'),
(203, 195, 'Attested', 'apostilles/sections/0BbkAR300uA5HyLYjWWH9XqRL3LhB1eFpvvxJczo.jpg', '2026-11-26', 'Shamima Parvin', 'Superintendent of Police', 'Dhaka', '2026-12-08 12:44:28', '2026-12-10 14:59:22'),
(204, 196, 'Attested', 'apostilles/sections/AtBKfKMlVm85o5rtHj8E0FFaqncY7yl4RqBDunYg.jpg', '2026-12-02', 'Mohammad  Abaduzzaman', 'Superintendent of Police', 'Noakhali', '2026-12-08 13:15:15', '2026-12-10 21:36:05'),
(205, 197, 'Attested', 'apostilles/sections/dByd9cCjOAqGpeXKD8xWufS012TkwT5XxFcqYiQK.png', '2026-11-29', 'Rounok Jahan', 'Superintendent of Police', 'Shariatpur', '2026-12-08 13:25:41', '2026-12-10 21:46:08'),
(206, 198, 'Attested', 'apostilles/sections/kebQgwcjS8meZVLMlC3TYuCOmEVwjo1wDJrWibxS.png', '2026-11-24', 'Md. Badruddoza', 'Superintendent of Police', 'Munshiganj', '2026-12-08 14:45:29', '2026-12-10 15:16:49'),
(207, 199, 'Attested', 'apostilles/sections/pXuu8Os4ad9vj3RCCSeVkzS9rVmtMCgZ3JFgrcfH.jpg', '2026-12-02', 'Md. Kamran Hossain', 'Superintendent of Police', 'Munshiganj', '2026-12-08 15:09:21', '2026-12-10 21:11:49'),
(208, 200, 'Attested', 'apostilles/sections/rD8k6puhJQcNG7ANk5fQ9a6Dp1WMIT4W7M99wYcp.png', '2026-12-07', 'Merin Sultana', 'Superintendent of Police', 'Jhalakati', '2026-12-08 15:24:01', '2026-12-10 21:49:59'),
(209, 201, 'Attested', 'apostilles/sections/UbFPmqaeq8Q8zrbzLb4vUXggz7xnEP6x0axDRDii.jpg', '2026-11-26', 'Shamima Parvin', 'Superintendent of Police', 'Dhaka', '2026-12-09 01:24:36', '2026-12-10 21:28:17'),
(210, 202, 'Attested', 'apostilles/sections/RFdV3U8lf0MGsL119mc7g3E9aOsCoFcbq2xqeUYb.png', '2026-11-23', 'Rounok Jahan', 'Superintendent of Police', 'Shariatpur', '2026-12-09 01:47:24', '2026-12-10 21:44:47'),
(211, 203, 'Attested', 'apostilles/sections/1COwYDTEw5cqAsxkXTG9b0E55l2V0tbDhipLkyvw.jpg', '2026-12-06', 'Md. Falze Elahi', 'Superintendent of Police', 'Madaripur', '2026-12-09 17:57:39', '2026-12-10 21:21:21'),
(212, 204, 'Attested', 'apostilles/sections/pBxt1px7thMtzo8gPRK1kmewBkk3jnPkLV5ywWZh.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(213, 205, 'Attested', 'apostilles/sections/8yjA9rgZITB9htT273nsiBpUxIyOaB4WpqncBZsg.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(214, 206, 'Attested', 'apostilles/sections/a4HWXZCIBvlickC4FsCvgnvZBa38IStm9YrdEGso.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(215, 207, 'Attested', 'apostilles/sections/osaGvoWWxZFxelp2sMNS64RIB9ZzAf6o6NIxn38M.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(216, 208, 'Attested', 'apostilles/sections/U1ykYHakt9W8zUmmsKS5q5YMSWWS4NW4nSqyhNTx.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(217, 209, 'Attested', 'apostilles/sections/0bk9fmOGSm1JVJ8vosaQ3ukP64moTAX0b0GwaYyf.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(218, 210, 'Attested', 'apostilles/sections/vZPkOk9jNca0sNVq5wHzmBIXYBErn3XIBkgQ2Q0g.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(219, 211, 'Attested', 'apostilles/sections/3kAc3DudmwnTjA2TiOdThZp8HozgI4Dw300Yf4jr.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(220, 212, 'Attested', 'apostilles/sections/MJZsxTiXTXJx8nVjiC6HVvN0vWVotyzyVAdUaqu9.jpg', '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(221, 213, 'Attested', NULL, '2026-12-10', 'Md. Nasir Uddin Khan', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-09 23:07:23', '2026-12-10 14:24:38'),
(222, 214, 'Attested', NULL, '2026-12-07', 'waiting--------', 'Superintendent of Police', 'Chattogram', '2026-12-10 14:49:49', '2026-12-10 14:49:49'),
(223, 215, 'Attested', 'apostilles/sections/lDMShVNkZcXVGXKxHGSziqqjpNE39Pn9gq2K7hmZ.jpg', '2026-12-03', 'Tapash Kumar Bhowmik', 'Senior Assistant Secretary', 'Law and Justice Division', '2026-12-12 14:03:54', '2026-12-12 14:03:54'),
(224, 216, 'Attested', 'apostilles/sections/QixFI12eRC01IjJtRFtLJl8Zdtke2URJZd8zLjAw.jpg', '2026-12-09', 'Tapash Kumar Bhowmik', 'Senior Assistant Secretary', 'Dhaka', '2026-12-12 14:07:25', '2026-12-12 14:07:25');

-- --------------------------------------------------------

--
-- Table structure for table `apostilles`
--

CREATE TABLE `apostilles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `certificate_no` varchar(255) NOT NULL,
  `certificate_date` datetime NOT NULL,
  `dsb_signature_name` varchar(255) NOT NULL,
  `seal_or_stamp_location` varchar(255) NOT NULL,
  `acting_in_capacity_of` varchar(255) NOT NULL,
  `certified_location` varchar(255) DEFAULT NULL,
  `ministry_signature_name` varchar(255) DEFAULT NULL,
  `digitally_signed_by` varchar(255) DEFAULT NULL,
  `ministry_signature_image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `is_generate_qr` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `read_status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversation_users`
--

CREATE TABLE `conversation_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversation_users`
--

INSERT INTO `conversation_users` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '9edd5731bec60b1', '2026-12-12 16:39:31', '2026-12-12 16:39:31');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genders`
--

CREATE TABLE `genders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gender` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `hospital_name`, `created_at`, `updated_at`) VALUES
(1, 'Dhaka Medical College Hospital', '2026-10-17 13:22:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE `information` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `certificate_no` varchar(255) NOT NULL,
  `nid` varchar(30) DEFAULT NULL,
  `birth_certificate` varchar(30) DEFAULT NULL,
  `passport` varchar(40) DEFAULT NULL,
  `nationality` varchar(255) NOT NULL DEFAULT 'Bangladeshi',
  `name` varchar(50) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `gender_id` int(11) NOT NULL,
  `date_of_dose1` varchar(255) DEFAULT NULL,
  `name_of_dose1` int(11) DEFAULT NULL,
  `date_of_dose2` varchar(255) DEFAULT NULL,
  `name_of_dose2` int(11) DEFAULT NULL,
  `date_of_dose3` varchar(255) DEFAULT NULL,
  `name_of_dose3` int(11) DEFAULT NULL,
  `hospital_id` int(11) DEFAULT NULL,
  `total_dose` int(11) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_09_09_112446_create_vaccine_details_table', 1),
(6, '2022_11_02_174419_create_hospitals_table', 1),
(7, '2022_11_02_175735_create_information_table', 1),
(8, '2022_11_02_181631_create_genders_table', 1),
(9, '2022_11_02_182135_create_vaccines_table', 1),
(10, '2023_08_28_174515_create_conversations_table', 1),
(11, '2023_09_02_161941_create_conversation_users_table', 1),
(12, '2023_09_04_111015_create_selected_dose_dates_table', 1),
(13, '2023_10_19_151634_create_payment_transactions_table', 1),
(14, '2023_10_19_154236_create_orders_table', 1),
(15, '2023_10_19_205259_create_settings_table', 1),
(18, '2026_10_01_000001_create_apostilles_table', 2),
(19, '2026_10_01_205342_create_apostile_documents_table', 2),
(20, '2026_10_03_000001_add_fields_to_apostilles_table', 3),
(21, '2026_10_03_000002_create_apostile_document_sections_table', 3),
(22, '2026_10_03_000003_create_police_clearances_table', 4),
(23, '2026_10_24_000001_change_certificate_date_to_datetime_in_apostilles_table', 5),
(24, '2026_12_01_000001_add_location_to_apostile_document_sections_table', 5),
(25, '2026_12_13_000001_create_services_table', 6),
(26, '2026_12_13_000002_create_service_fields_table', 6),
(27, '2026_12_13_000003_create_service_submissions_table', 6),
(28, '2026_12_13_000004_add_notification_to_services_table', 7),
(29, '2026_12_14_000001_create_notifications_table', 8),
(30, '2026_12_14_000002_add_sort_order_to_services_table', 9),
(31, '2026_12_14_000003_add_refunded_at_to_service_submissions_table', 9),
(32, '2026_12_15_000001_make_service_id_nullable_on_service_submissions_table', 10),
(33, '2026_12_15_000002_create_service_groups_table', 11),
(34, '2026_12_15_000003_add_service_group_id_to_services_table', 11),
(35, '2026_12_15_000004_add_is_active_to_service_groups_table', 12),
(36, '2026_12_15_000005_add_icon_columns_to_service_groups_and_services_table', 13);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('5603f7b3-5a63-4b22-87c9-58d94127c62e', 'App\\Notifications\\ServiceSubmissionAcceptedNotification', 'App\\Models\\User', 6, '{\"service_id\":2,\"service_name\":\"Biomimetic Service\",\"service_slug\":\"biomimetic-service\",\"service_icon_path\":\"services\\/icons\\/pQU5dbwjAZw377I5eMcs11veQ7O8RmCiB6ISNANT.jpg\",\"submission_id\":286,\"status\":\"Completed\",\"message\":\"Your application for Biomimetic Service has been accepted.\"}', '2026-12-14 19:57:57', '2026-12-14 19:57:10', '2026-12-14 19:57:57'),
('98eea928-afbb-4cee-99c3-333c86e5e429', 'App\\Notifications\\ServiceSubmittedNotification', 'App\\Models\\User', 1, '{\"service_id\":1,\"service_name\":\"NID Service\",\"service_slug\":\"nid-service\",\"service_icon_path\":\"services\\/icons\\/38Xjhn2N1WutcPCaXqFWW7S1AeN3Z9xDIzKJ2EQU.jpg\",\"service_icon_class\":\"fa fa-layer-group\",\"submission_id\":518,\"user_id\":6,\"applicant_name\":\"Alfred Daniel\",\"message\":\"Alfred Daniel submitted an application for NID Service.\"}', '2026-12-15 12:05:57', '2026-12-15 12:05:33', '2026-12-15 12:05:57'),
('9fba2415-e68d-4bf8-be66-7072d3f64ee9', 'App\\Notifications\\ServiceSubmissionAcceptedNotification', 'App\\Models\\User', 6, '{\"service_id\":1,\"service_name\":\"NID Service\",\"service_slug\":\"nid-service\",\"service_icon_path\":\"services\\/icons\\/38Xjhn2N1WutcPCaXqFWW7S1AeN3Z9xDIzKJ2EQU.jpg\",\"service_icon_class\":\"fa fa-layer-group\",\"submission_id\":518,\"status\":\"In Review\",\"message\":\"Your application for NID Service is in review.\"}', '2026-12-15 12:06:30', '2026-12-15 12:05:57', '2026-12-15 12:06:30'),
('a068a368-e8a5-4262-8f41-0a2789f56696', 'App\\Notifications\\ServiceSubmissionAcceptedNotification', 'App\\Models\\User', 6, '{\"service_id\":1,\"service_name\":\"NID Service\",\"service_slug\":\"nid-service\",\"service_icon_path\":\"services\\/icons\\/38Xjhn2N1WutcPCaXqFWW7S1AeN3Z9xDIzKJ2EQU.jpg\",\"service_icon_class\":\"fa fa-layer-group\",\"submission_id\":518,\"status\":\"Completed\",\"message\":\"Your application for NID Service has been accepted.\"}', '2026-12-15 12:06:57', '2026-12-15 12:06:52', '2026-12-15 12:06:57'),
('ae0c8c24-1729-4287-af0c-e52a4d2fe9be', 'App\\Notifications\\ServiceSubmittedNotification', 'App\\Models\\User', 2, '{\"service_id\":10,\"service_name\":\"NID Service\",\"service_slug\":\"nid-service\",\"service_icon_path\":\"services\\/icons\\/NOTaTFU9mMXBDQ1kD2LaHhLEeg2cvrkju6ihvfv1.png\",\"submission_id\":106,\"user_id\":6,\"applicant_name\":\"Alfred Daniel\",\"message\":\"Alfred Daniel submitted an application for NID Service.\"}', NULL, '2026-12-14 15:31:22', '2026-12-14 15:31:22'),
('ae64218e-ad1c-4ee2-a7ee-f66f60b55c05', 'App\\Notifications\\ServiceSubmittedNotification', 'App\\Models\\User', 2, '{\"service_id\":10,\"service_name\":\"NID Service\",\"service_slug\":\"nid-service\",\"service_icon_path\":\"services\\/icons\\/NOTaTFU9mMXBDQ1kD2LaHhLEeg2cvrkju6ihvfv1.png\",\"submission_id\":46,\"user_id\":6,\"applicant_name\":\"Alfred Daniel\",\"applicant_email\":\"User@gmail.com\",\"applicant_mobile\":\"01700000000\",\"amount_charged\":100,\"summary\":\"Name: Test\",\"message\":\"Alfred Daniel submitted an application for NID Service.\"}', NULL, '2026-12-14 14:47:50', '2026-12-14 14:47:50'),
('b0fbed42-36f5-4f43-95e0-fff17a23b012', 'App\\Notifications\\ServiceSubmittedNotification', 'App\\Models\\User', 2, '{\"service_id\":2,\"service_name\":\"Biomimetic Service\",\"service_slug\":\"biomimetic-service\",\"service_icon_path\":\"services\\/icons\\/pQU5dbwjAZw377I5eMcs11veQ7O8RmCiB6ISNANT.jpg\",\"submission_id\":286,\"user_id\":6,\"applicant_name\":\"Alfred Daniel\",\"message\":\"Alfred Daniel submitted an application for Biomimetic Service.\"}', NULL, '2026-12-14 19:47:46', '2026-12-14 19:47:46'),
('c3245949-9047-4b67-877f-4af969862b51', 'App\\Notifications\\ServiceSubmissionAcceptedNotification', 'App\\Models\\User', 6, '{\"service_id\":2,\"service_name\":\"Biomimetic Service\",\"service_slug\":\"biomimetic-service\",\"service_icon_path\":\"services\\/icons\\/pQU5dbwjAZw377I5eMcs11veQ7O8RmCiB6ISNANT.jpg\",\"submission_id\":286,\"status\":\"Completed\",\"message\":\"Your application for Biomimetic Service has been accepted.\"}', '2026-12-14 19:57:56', '2026-12-14 19:57:41', '2026-12-14 19:57:56'),
('d2cdf842-3963-407a-8c87-ba46665b9c56', 'App\\Notifications\\ServiceSubmittedNotification', 'App\\Models\\User', 2, '{\"service_id\":1,\"service_name\":\"NID Service\",\"service_slug\":\"nid-service\",\"service_icon_path\":\"services\\/icons\\/38Xjhn2N1WutcPCaXqFWW7S1AeN3Z9xDIzKJ2EQU.jpg\",\"service_icon_class\":\"fa fa-layer-group\",\"submission_id\":518,\"user_id\":6,\"applicant_name\":\"Alfred Daniel\",\"message\":\"Alfred Daniel submitted an application for NID Service.\"}', NULL, '2026-12-15 12:05:33', '2026-12-15 12:05:33'),
('f9d8fad2-dcbf-410a-b6ff-af393b43927e', 'App\\Notifications\\ServiceSubmittedNotification', 'App\\Models\\User', 1, '{\"service_id\":2,\"service_name\":\"Biomimetic Service\",\"service_slug\":\"biomimetic-service\",\"service_icon_path\":\"services\\/icons\\/pQU5dbwjAZw377I5eMcs11veQ7O8RmCiB6ISNANT.jpg\",\"submission_id\":286,\"user_id\":6,\"applicant_name\":\"Alfred Daniel\",\"message\":\"Alfred Daniel submitted an application for Biomimetic Service.\"}', '2026-12-14 19:56:47', '2026-12-14 19:47:46', '2026-12-14 19:56:47');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` double(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `amount`, `created_at`, `updated_at`) VALUES
(1, 8, 100.00, '2026-11-20 22:01:59', '2026-11-20 22:01:59'),
(2, 6, 100.00, '2026-11-20 22:27:24', '2026-11-20 22:27:24'),
(3, 6, 100.00, '2026-11-21 22:44:42', '2026-11-21 22:44:42'),
(4, 6, 100.00, '2026-11-22 14:50:46', '2026-11-22 14:50:46'),
(5, 6, 100.00, '2026-11-22 14:59:57', '2026-11-22 14:59:57'),
(6, 6, 100.00, '2026-11-22 15:16:50', '2026-11-22 15:16:50'),
(7, 6, 100.00, '2026-11-22 15:22:23', '2026-11-22 15:22:23'),
(8, 6, 100.00, '2026-11-22 15:23:06', '2026-11-22 15:23:06'),
(9, 6, 100.00, '2026-11-22 20:15:50', '2026-11-22 20:15:50'),
(10, 6, 100.00, '2026-11-22 21:06:14', '2026-11-22 21:06:14'),
(11, 6, 100.00, '2026-11-22 21:50:18', '2026-11-22 21:50:18'),
(12, 6, 100.00, '2026-11-22 21:51:03', '2026-11-22 21:51:03'),
(13, 6, 100.00, '2026-11-22 21:57:36', '2026-11-22 21:57:36'),
(14, 6, 100.00, '2026-11-24 13:01:23', '2026-11-24 13:01:23'),
(15, 6, 100.00, '2026-11-24 13:18:18', '2026-11-24 13:18:18'),
(16, 6, 100.00, '2026-11-25 15:02:28', '2026-11-25 15:02:28'),
(17, 6, 100.00, '2026-11-25 15:08:53', '2026-11-25 15:08:53'),
(18, 6, 100.00, '2026-11-25 15:31:34', '2026-11-25 15:31:34'),
(19, 6, 100.00, '2026-11-25 22:10:56', '2026-11-25 22:10:56'),
(20, 6, 100.00, '2026-11-25 22:19:39', '2026-11-25 22:19:39'),
(21, 6, 100.00, '2026-11-25 22:21:27', '2026-11-25 22:21:27'),
(22, 6, 100.00, '2026-11-25 23:03:29', '2026-11-25 23:03:29'),
(23, 6, 100.00, '2026-11-25 23:07:16', '2026-11-25 23:07:16'),
(24, 6, 100.00, '2026-11-25 23:10:27', '2026-11-25 23:10:27'),
(25, 6, 100.00, '2026-11-25 23:16:49', '2026-11-25 23:16:49'),
(26, 6, 100.00, '2026-11-25 23:21:49', '2026-11-25 23:21:49'),
(27, 6, 100.00, '2026-11-25 23:52:32', '2026-11-25 23:52:32'),
(28, 6, 100.00, '2026-11-25 23:58:48', '2026-11-25 23:58:48'),
(29, 6, 100.00, '2026-11-26 00:04:07', '2026-11-26 00:04:07'),
(30, 6, 100.00, '2026-11-26 00:11:35', '2026-11-26 00:11:35'),
(31, 6, 100.00, '2026-11-26 00:12:40', '2026-11-26 00:12:40'),
(32, 6, 100.00, '2026-11-26 00:13:53', '2026-11-26 00:13:53'),
(33, 6, 100.00, '2026-11-26 00:14:28', '2026-11-26 00:14:28'),
(34, 6, 100.00, '2026-11-26 00:15:32', '2026-11-26 00:15:32'),
(35, 6, 100.00, '2026-11-26 00:16:27', '2026-11-26 00:16:27'),
(36, 6, 100.00, '2026-11-26 00:17:22', '2026-11-26 00:17:22'),
(37, 6, 100.00, '2026-11-26 00:18:01', '2026-11-26 00:18:01'),
(38, 6, 100.00, '2026-11-26 00:27:52', '2026-11-26 00:27:52'),
(39, 6, 100.00, '2026-11-26 00:32:32', '2026-11-26 00:32:32'),
(40, 6, 100.00, '2026-11-26 00:37:04', '2026-11-26 00:37:04'),
(41, 6, 100.00, '2026-11-26 00:42:48', '2026-11-26 00:42:48'),
(42, 6, 100.00, '2026-11-26 00:48:11', '2026-11-26 00:48:11'),
(43, 6, 100.00, '2026-11-29 11:28:03', '2026-11-29 11:28:03'),
(44, 6, 100.00, '2026-11-29 12:04:30', '2026-11-29 12:04:30'),
(45, 6, 100.00, '2026-11-29 12:12:43', '2026-11-29 12:12:43'),
(46, 6, 100.00, '2026-11-29 12:23:58', '2026-11-29 12:23:58'),
(47, 6, 100.00, '2026-11-29 12:28:23', '2026-11-29 12:28:23'),
(48, 6, 100.00, '2026-12-01 14:16:46', '2026-12-01 14:16:46'),
(49, 6, 100.00, '2026-12-01 23:40:57', '2026-12-01 23:40:57'),
(50, 6, 100.00, '2026-12-01 23:42:41', '2026-12-01 23:42:41'),
(51, 11, 100.00, '2026-12-02 00:41:16', '2026-12-02 00:41:16'),
(52, 11, 100.00, '2026-12-02 00:41:36', '2026-12-02 00:41:36'),
(53, 6, 100.00, '2026-12-02 16:49:25', '2026-12-02 16:49:25'),
(54, 6, 100.00, '2026-12-02 16:55:33', '2026-12-02 16:55:33'),
(55, 6, 100.00, '2026-12-03 12:47:35', '2026-12-03 12:47:35'),
(56, 6, 100.00, '2026-12-03 12:51:56', '2026-12-03 12:51:56'),
(57, 6, 100.00, '2026-12-03 12:56:10', '2026-12-03 12:56:10'),
(58, 6, 100.00, '2026-12-03 13:03:26', '2026-12-03 13:03:26'),
(59, 6, 100.00, '2026-12-03 14:05:21', '2026-12-03 14:05:21'),
(60, 6, 100.00, '2026-12-03 16:05:59', '2026-12-03 16:05:59'),
(61, 6, 100.00, '2026-12-09 17:51:58', '2026-12-09 17:51:58'),
(62, 6, 100.00, '2026-12-09 18:03:02', '2026-12-09 18:03:02'),
(66, 6, 200.00, '2026-12-12 21:41:34', '2026-12-12 21:41:34'),
(67, 6, 200.00, '2026-12-12 21:57:05', '2026-12-12 21:57:05'),
(68, 6, 100.00, '2026-12-13 14:54:06', '2026-12-13 14:54:06'),
(69, 6, 100.00, '2026-12-13 14:59:33', '2026-12-13 14:59:33'),
(108, 6, 100.00, '2026-12-14 14:47:50', '2026-12-14 14:47:50'),
(168, 6, 100.00, '2026-12-14 15:31:22', '2026-12-14 15:31:22'),
(201, 6, 100.00, '2026-12-14 16:00:53', '2026-12-14 16:00:53'),
(214, 6, 100.00, '2026-12-14 16:32:29', '2026-12-14 16:32:29'),
(330, 6, 50.00, '2026-12-14 19:32:57', '2026-12-14 19:32:57'),
(346, 6, 50.00, '2026-12-14 19:35:59', '2026-12-14 19:35:59'),
(347, 6, 50.00, '2026-12-14 19:36:34', '2026-12-14 19:36:34'),
(348, 6, 100.00, '2026-12-14 19:47:46', '2026-12-14 19:47:46'),
(379, 6, 100.00, '2026-12-14 19:55:54', '2026-12-14 19:55:54'),
(580, 6, 100.00, '2026-12-15 12:05:33', '2026-12-15 12:05:33');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `paymentID` varchar(255) NOT NULL,
  `trxID` varchar(255) NOT NULL,
  `paymentExecuteTime` datetime NOT NULL,
  `amount` double(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL,
  `merchantInvoice` varchar(255) NOT NULL,
  `transactionStatus` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `user_id`, `paymentID`, `trxID`, `paymentExecuteTime`, `amount`, `currency`, `merchantInvoice`, `transactionStatus`, `created_at`, `updated_at`) VALUES
(1, 3, 'No PaymentId', 'No TrxID', '2026-10-14 00:00:00', 50000.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-10-14 15:22:35', '2026-10-14 15:22:35'),
(2, 6, 'No PaymentId', 'No TrxID', '2026-11-20 00:00:00', 2000.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-11-20 14:46:05', '2026-11-20 14:46:05'),
(3, 8, 'No PaymentId', 'No TrxID', '2026-11-20 00:00:00', 2000.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-11-20 14:50:35', '2026-11-20 14:50:35'),
(4, 7, 'No PaymentId', 'No TrxID', '2026-11-20 00:00:00', 1500.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-11-20 14:50:56', '2026-11-20 14:50:56'),
(5, 6, 'No PaymentId', 'No TrxID', '2026-11-25 00:00:00', 100000.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-11-25 22:55:27', '2026-11-25 22:55:27'),
(6, 11, 'No PaymentId', 'No TrxID', '2026-12-02 00:00:00', 200.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-12-02 00:38:15', '2026-12-02 00:38:15'),
(7, 6, 'No PaymentId', 'No TrxID', '2026-12-12 00:00:00', 2000.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-12-12 20:21:32', '2026-12-12 20:21:32'),
(15, 6, 'No PaymentId', 'No TrxID', '2026-12-13 00:00:00', 200.00, 'BDT', 'No Invoice Numver', 'Complete for manual', '2026-12-12 21:48:53', '2026-12-12 21:48:53'),
(307, 6, 'SERVICE-REFUND', 'REFUND-SUB-268', '2026-12-15 01:33:40', 50.00, 'BDT', 'REFUND-SUB-268', 'Refunded', '2026-12-14 19:33:40', '2026-12-14 19:33:40'),
(308, 6, 'SERVICE-REFUND', 'REFUND-SUB-284', '2026-12-15 01:36:11', 50.00, 'BDT', 'REFUND-SUB-284', 'Refunded', '2026-12-14 19:36:11', '2026-12-14 19:36:11'),
(309, 6, 'SERVICE-REFUND', 'REFUND-SUB-285', '2026-12-15 01:38:26', 50.00, 'BDT', 'REFUND-SUB-285', 'Refunded', '2026-12-14 19:38:26', '2026-12-14 19:38:26'),
(310, 6, 'SERVICE-REFUND', 'REFUND-SUB-152', '2026-12-15 01:47:17', 100.00, 'BDT', 'REFUND-SUB-152', 'Refunded', '2026-12-14 19:47:17', '2026-12-14 19:47:17'),
(345, 6, 'SERVICE-REFUND', 'REFUND-SUB-317', '2026-12-15 01:56:16', 100.00, 'BDT', 'REFUND-SUB-317', 'Refunded', '2026-12-14 19:56:16', '2026-12-14 19:56:16');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `police_clearances`
--

CREATE TABLE `police_clearances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ref_no` varchar(20) NOT NULL,
  `certificate_id` varchar(32) NOT NULL,
  `certificate_type` varchar(100) NOT NULL,
  `title` varchar(20) NOT NULL,
  `relation` varchar(20) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `village_area` varchar(255) DEFAULT NULL,
  `post_office` varchar(255) DEFAULT NULL,
  `post_code` varchar(20) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `police_station` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'Bangladesh',
  `pass_no` varchar(50) NOT NULL,
  `issue_date` date DEFAULT NULL,
  `publish_date` date NOT NULL,
  `issued_at` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `selected_dose_dates`
--

CREATE TABLE `selected_dose_dates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date_1` date DEFAULT NULL,
  `date_2` date DEFAULT NULL,
  `date_3` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `notification` text DEFAULT NULL,
  `icon_path` varchar(255) DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT 'fa fa-layer-group',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_group_id`, `name`, `slug`, `tagline`, `description`, `notification`, `icon_path`, `icon_class`, `price`, `is_active`, `sort_order`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 18, 'NID Service', 'nid-service', 'NID Service', 'Tester Service line in here', NULL, 'services/icons/38Xjhn2N1WutcPCaXqFWW7S1AeN3Z9xDIzKJ2EQU.jpg', 'fa fa-layer-group', 100.00, 1, 2, 1, '2026-12-13 02:04:28', '2026-12-15 09:35:16'),
(2, 17, 'Biomimetic Service', 'biomimetic-service', 'Biomimetic Service', NULL, NULL, 'services/icons/pQU5dbwjAZw377I5eMcs11veQ7O8RmCiB6ISNANT.jpg', 'fa fa-layer-group', 100.00, 1, 1, 1, '2026-12-14 01:20:38', '2026-12-15 10:28:26'),
(3, 19, 'Bmet service', 'bmet-service', 'Bmet service', NULL, NULL, NULL, 'fas fa-inbox', 50.00, 1, 3, 1, '2026-12-14 01:22:43', '2026-12-15 11:49:39'),
(4, 20, 'Takamul Registration', 'takamul-registration', 'Takamul Registration', NULL, NULL, 'services/icons/pnEgCbsyCvaqCCeqOGlbX7e7vTlFG6zBvE81qCkV.jpg', 'fa fa-layer-group', 100.00, 1, 4, 1, '2026-12-14 01:24:31', '2026-12-15 09:35:47'),
(5, 21, 'Passport SB copy', 'passport-sb-copy', 'Passport SB copy', NULL, NULL, 'services/icons/hslnmC1pfSwuATOXyFaKRGBeSkVCo6SsP67GFmuy.png', 'fa fa-layer-group', 100.00, 1, 5, 1, '2026-12-14 01:24:54', '2026-12-15 09:35:57'),
(6, 22, 'Birth certificate pdf', 'birth-certificate-pdf', 'Birth certificate pdf', NULL, NULL, 'services/icons/V1HW2YMdIuTirzyjM6oDeINZONTk6btZnS3PzBsX.jpg', 'fa fa-layer-group', 50.00, 1, 6, 1, '2026-12-14 01:25:53', '2026-12-15 09:36:11'),
(7, 23, 'TIN Service', 'tin-service', 'TIN Service', NULL, NULL, 'services/icons/sezKmq1nLhnXahLMUZrlMaSlvShWkm4jVwlPKKo7.jpg', 'fa fa-layer-group', 100.00, 1, 7, 1, '2026-12-14 01:26:21', '2026-12-15 09:36:23'),
(8, 24, 'Others Service', 'others-service', 'Others Service', NULL, NULL, 'services/icons/NNMO1l22WuW5CdzDEeshxbdjqH7GpbL0etdLZ2XS.png', 'fa fa-layer-group', 50.00, 1, 8, 1, '2026-12-14 01:26:45', '2026-12-15 09:36:32');

-- --------------------------------------------------------

--
-- Table structure for table `service_fields`
--

CREATE TABLE `service_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `field_key` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `allowed_file_types` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_file_types`)),
  `placeholder` varchar(255) DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_fields`
--

INSERT INTO `service_fields` (`id`, `service_id`, `label`, `field_key`, `type`, `options`, `allowed_file_types`, `placeholder`, `is_required`, `sort_order`, `created_at`, `updated_at`) VALUES
(330, 1, 'Full name', 'full_name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-14 16:25:31', '2026-12-14 17:28:09'),
(331, 2, 'Name', 'name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-14 16:25:49', '2026-12-15 10:28:26'),
(351, 8, 'Full Name', 'full_name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-14 16:31:46', '2026-12-15 11:59:51'),
(352, 7, 'Name', 'name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-14 16:32:09', '2026-12-14 17:22:42'),
(353, 1, 'Gender', 'gender', 'radio', '[\"Male\",\"Female\"]', NULL, NULL, 1, 1, '2026-12-14 17:28:09', '2026-12-14 17:28:09'),
(1106, 3, 'Name', 'name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-15 11:49:39', '2026-12-15 11:49:39'),
(1107, 4, 'Name', 'name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-15 11:50:47', '2026-12-15 11:50:47'),
(1108, 5, 'Name', 'name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-15 11:51:06', '2026-12-15 11:51:06'),
(1109, 6, 'Name', 'name', 'text', NULL, NULL, NULL, 1, 0, '2026-12-15 11:53:36', '2026-12-15 11:53:36');

-- --------------------------------------------------------

--
-- Table structure for table `service_groups`
--

CREATE TABLE `service_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon_class` varchar(100) DEFAULT 'fas fa-folder',
  `icon_path` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_groups`
--

INSERT INTO `service_groups` (`id`, `name`, `slug`, `icon_class`, `icon_path`, `sort_order`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(17, 'Biomimetic', 'biomimetic', 'fas fa-flask', NULL, 1, 1, 1, '2026-12-15 09:34:50', '2026-12-15 11:44:05'),
(18, 'NID', 'nid', 'fas fa-user-astronaut', NULL, 2, 1, 1, '2026-12-15 09:35:16', '2026-12-15 18:16:28'),
(19, 'BMET', 'bmet', 'fas fa-star', NULL, 3, 1, 1, '2026-12-15 09:35:35', '2026-12-15 18:16:49'),
(20, 'Takamul', 'takamul', 'fas fa-flag', NULL, 4, 1, 1, '2026-12-15 09:35:47', '2026-12-15 18:17:07'),
(21, 'Passport', 'passport', 'fas fa-passport', NULL, 5, 1, 1, '2026-12-15 09:35:57', '2026-12-15 18:17:29'),
(22, 'Birth certificate', 'birth-certificate', 'fas fa-certificate', NULL, 6, 1, 1, '2026-12-15 09:36:11', '2026-12-15 18:17:40'),
(23, 'TIN', 'tin', 'fab fa-optin-monster', NULL, 7, 1, 1, '2026-12-15 09:36:23', '2026-12-15 18:18:00'),
(24, 'Others', 'others', 'fas fa-folder', NULL, 8, 1, 1, '2026-12-15 09:36:32', '2026-12-15 09:55:36');

-- --------------------------------------------------------

--
-- Table structure for table `service_submissions`
--

CREATE TABLE `service_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount_charged` decimal(10,2) NOT NULL DEFAULT 0.00,
  `form_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`form_data`)),
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `admin_note` text DEFAULT NULL,
  `result_file_path` varchar(255) DEFAULT NULL,
  `result_file_name` varchar(255) DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `refunded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_submissions`
--

INSERT INTO `service_submissions` (`id`, `service_id`, `user_id`, `order_id`, `amount_charged`, `form_data`, `status`, `admin_note`, `result_file_path`, `result_file_name`, `reviewed_by`, `reviewed_at`, `refunded_at`, `created_at`, `updated_at`) VALUES
(286, 2, 6, 348, 100.00, '[{\"field_id\":331,\"field_key\":\"name\",\"label\":\"Name\",\"type\":\"text\",\"value\":\"Admiral Watson\"}]', 'Completed', 'Good one.', 'service-results/2/7LcOcJ9bjJVUEvXkJU6odMaycdfHy2k6haBuQavQ.jpg', 'images.jpg', 1, '2026-12-14 19:57:41', NULL, '2026-12-14 19:47:46', '2026-12-14 19:57:41'),
(518, 1, 6, 580, 100.00, '[{\"field_id\":330,\"field_key\":\"full_name\",\"label\":\"Full name\",\"type\":\"text\",\"value\":\"Fil Simons\"},{\"field_id\":353,\"field_key\":\"gender\",\"label\":\"Gender\",\"type\":\"radio\",\"value\":\"Male\"}]', 'Completed', 'Verified by administration', NULL, NULL, 1, '2026-12-15 12:06:52', NULL, '2026-12-15 12:05:33', '2026-12-15 12:06:52');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount` double(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `amount`, `created_at`, `updated_at`) VALUES
(1, 100.00, '2026-12-13 07:11:40', '2026-12-13 07:11:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `role` int(11) NOT NULL DEFAULT 2 COMMENT '1 for Super Admin 2 for User',
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `mobile`, `role`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test', 'asmaul@gmail.com', NULL, NULL, 1, '$2y$10$c.cLCWuvTZOxdBPgc9/uoeiYq1fFfgyABd8d/f4vY5.Yx3VzN.Njy', 'dDLHbdjNb9yUKfwLjkK3g9CFzxOu8zQaRjmZuCXoOnbSip60c5afZlN6lUEM', '2026-09-14 07:21:42', '2026-09-14 07:21:42'),
(2, 'Nazmul', 'nazmul@gmail.com', NULL, NULL, 1, '$2y$10$dIty./ljDWksE64hKCZkL.ZmzBIaEzT8RzS6cfYO6uVezE1c6I6a2', 'Axt5Nwv8SNqWvMKtaTsIy3DuI48mZEWDdpYEtSGkM8xd0p6JvkTbX2r4pAM3', '2026-10-14 15:06:25', '2026-11-20 14:53:41'),
(6, 'Alfred Daniel', 'User@gmail.com', NULL, '01700000000', 2, '$2y$10$JQCcU7gzQQLMVifFqlvih.Pa0NZr//uOfFl2IdwlWq/fZ8KbPORs.', '3jJj3F72RzkHwuNa4JPkj91UcMSVqrDft5Sv7a8iAZri9LfLtIrym7bB3qtD', '2026-11-20 14:43:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `v_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `v_name`, `created_at`, `updated_at`) VALUES
(1, 'Pfizer (Pfizer-BioNTech)', '2026-10-17 13:22:48', NULL),
(2, 'Pfizer', '2026-10-17 13:23:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaccine_details`
--

CREATE TABLE `vaccine_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `certificate_no` varchar(255) NOT NULL,
  `nid` varchar(255) NOT NULL,
  `passport_no` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `date_of_vaccine_1` varchar(255) DEFAULT NULL,
  `name_of_vaccine_1` varchar(255) DEFAULT NULL,
  `date_of_vaccine_2` varchar(255) DEFAULT NULL,
  `name_of_vaccine_2` varchar(255) DEFAULT NULL,
  `date_of_vaccine_3` varchar(255) DEFAULT NULL,
  `name_of_vaccine_3` varchar(255) DEFAULT NULL,
  `vaccination_center` varchar(255) DEFAULT NULL,
  `vaccinated_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apostile_documents`
--
ALTER TABLE `apostile_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `apostile_document_sections`
--
ALTER TABLE `apostile_document_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `apostile_document_sections_apostile_document_id_foreign` (`apostile_document_id`);

--
-- Indexes for table `apostilles`
--
ALTER TABLE `apostilles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `apostilles_certificate_no_unique` (`certificate_no`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `conversation_users`
--
ALTER TABLE `conversation_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `genders`
--
ALTER TABLE `genders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `information`
--
ALTER TABLE `information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `police_clearances`
--
ALTER TABLE `police_clearances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `police_clearances_ref_no_unique` (`ref_no`),
  ADD UNIQUE KEY `police_clearances_certificate_id_unique` (`certificate_id`),
  ADD KEY `police_clearances_pass_no_index` (`pass_no`);

--
-- Indexes for table `selected_dose_dates`
--
ALTER TABLE `selected_dose_dates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`),
  ADD KEY `services_created_by_foreign` (`created_by`),
  ADD KEY `services_service_group_id_foreign` (`service_group_id`);

--
-- Indexes for table `service_fields`
--
ALTER TABLE `service_fields`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_fields_service_id_field_key_unique` (`service_id`,`field_key`);

--
-- Indexes for table `service_groups`
--
ALTER TABLE `service_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_groups_slug_unique` (`slug`),
  ADD KEY `service_groups_created_by_foreign` (`created_by`);

--
-- Indexes for table `service_submissions`
--
ALTER TABLE `service_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_submissions_user_id_foreign` (`user_id`),
  ADD KEY `service_submissions_order_id_foreign` (`order_id`),
  ADD KEY `service_submissions_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `service_submissions_service_id_foreign` (`service_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vaccine_details`
--
ALTER TABLE `vaccine_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apostile_documents`
--
ALTER TABLE `apostile_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `apostile_document_sections`
--
ALTER TABLE `apostile_document_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT for table `apostilles`
--
ALTER TABLE `apostilles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversation_users`
--
ALTER TABLE `conversation_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genders`
--
ALTER TABLE `genders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `information`
--
ALTER TABLE `information`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=581;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=587;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `police_clearances`
--
ALTER TABLE `police_clearances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `selected_dose_dates`
--
ALTER TABLE `selected_dose_dates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=717;

--
-- AUTO_INCREMENT for table `service_fields`
--
ALTER TABLE `service_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1197;

--
-- AUTO_INCREMENT for table `service_groups`
--
ALTER TABLE `service_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `service_submissions`
--
ALTER TABLE `service_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=519;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1061;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vaccine_details`
--
ALTER TABLE `vaccine_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `apostile_document_sections`
--
ALTER TABLE `apostile_document_sections`
  ADD CONSTRAINT `apostile_document_sections_apostile_document_id_foreign` FOREIGN KEY (`apostile_document_id`) REFERENCES `apostile_documents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `services_service_group_id_foreign` FOREIGN KEY (`service_group_id`) REFERENCES `service_groups` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `service_fields`
--
ALTER TABLE `service_fields`
  ADD CONSTRAINT `service_fields_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_groups`
--
ALTER TABLE `service_groups`
  ADD CONSTRAINT `service_groups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `service_submissions`
--
ALTER TABLE `service_submissions`
  ADD CONSTRAINT `service_submissions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_submissions_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_submissions_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
