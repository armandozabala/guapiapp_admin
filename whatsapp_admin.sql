-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 08-04-2026 a las 23:02:37
-- Versión del servidor: 10.4.21-MariaDB
-- Versión de PHP: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `whatsapp_admin`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agenda_blocks`
--

CREATE TABLE `agenda_blocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `all_day` tinyint(1) NOT NULL DEFAULT 0,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `staff_member_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `agenda_blocks`
--

INSERT INTO `agenda_blocks` (`id`, `starts_at`, `ends_at`, `all_day`, `reason`, `created_at`, `updated_at`, `client_id`, `staff_member_id`) VALUES
(1, '2026-04-10 08:00:00', '2026-04-10 18:00:00', 0, 'Feriado', '2026-04-07 06:34:54', '2026-04-07 06:34:54', 1, NULL),
(7, '2026-04-09 08:00:00', '2026-04-09 12:00:00', 0, 'Salud', '2026-04-07 08:28:08', '2026-04-07 08:28:08', 4, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `contact_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `staff_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_event_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmation_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `reminder_2h_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `appointments`
--

INSERT INTO `appointments` (`id`, `client_id`, `contact_id`, `service_id`, `staff_member_id`, `title`, `scheduled_at`, `ends_at`, `status`, `notes`, `google_event_id`, `confirmation_token`, `confirmed_by`, `confirmed_at`, `reminder_sent_at`, `reminder_2h_sent_at`, `created_at`, `updated_at`) VALUES
(1, 2, 4, 9, NULL, 'Peinado — Laura Martínez', '2026-04-03 09:00:00', '2026-04-03 10:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(2, 2, 5, 9, NULL, 'Peinado — Sofía Rodríguez', '2026-04-01 10:00:00', '2026-04-01 11:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(3, 2, 5, 6, NULL, 'Pedicure — Sofía Rodríguez', '2026-03-30 15:30:00', '2026-03-30 16:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(4, 2, 5, 9, NULL, 'Peinado — Sofía Rodríguez', '2026-03-27 12:00:00', '2026-03-27 13:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(5, 2, 4, 8, NULL, 'Corte femenino — Laura Martínez', '2026-03-23 15:00:00', '2026-03-23 15:45:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(6, 2, 4, 7, NULL, 'Tinte — Laura Martínez', '2026-03-20 17:30:00', '2026-03-20 19:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(7, 2, 5, 7, NULL, 'Tinte — Sofía Rodríguez', '2026-03-15 14:30:00', '2026-03-15 16:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(8, 2, 4, 8, NULL, 'Corte femenino — Laura Martínez', '2026-03-10 16:30:00', '2026-03-10 17:15:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(9, 2, 5, 9, NULL, 'Peinado — Sofía Rodríguez', '2026-02-28 16:00:00', '2026-02-28 17:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(10, 2, 5, 8, NULL, 'Corte femenino — Sofía Rodríguez', '2026-02-21 17:30:00', '2026-02-21 18:15:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(11, 2, 5, 9, NULL, 'Peinado — Sofía Rodríguez', '2026-02-08 14:00:00', '2026-02-08 15:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(12, 2, 5, 7, NULL, 'Tinte — Sofía Rodríguez', '2026-02-01 15:00:00', '2026-02-01 17:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(13, 2, 5, 7, NULL, 'Tinte — Sofía Rodríguez', '2026-01-19 15:00:00', '2026-01-19 17:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(14, 2, 5, 7, NULL, 'Tinte — Sofía Rodríguez', '2026-01-14 11:00:00', '2026-01-14 13:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(15, 1, 2, 2, NULL, 'Corte + barba — Andrés García', '2026-04-02 15:30:00', '2026-04-02 16:15:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(16, 1, 1, 1, NULL, 'Corte de cabello — Juan Pérez', '2026-03-31 15:30:00', '2026-03-31 16:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(17, 1, 3, 1, NULL, 'Corte de cabello — Miguel Torres', '2026-03-28 17:00:00', '2026-03-28 17:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(18, 1, 3, 4, NULL, 'Coloración — Miguel Torres', '2026-03-25 09:30:00', '2026-03-25 11:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(19, 1, 3, 4, NULL, 'Coloración — Miguel Torres', '2026-03-17 09:00:00', '2026-03-17 10:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(20, 1, 2, 4, NULL, 'Coloración — Andrés García', '2026-03-13 11:30:00', '2026-03-13 13:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(21, 1, 3, 1, NULL, 'Corte de cabello — Miguel Torres', '2026-03-05 09:30:00', '2026-03-05 10:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(22, 1, 2, 3, NULL, 'Afeitado clásico — Andrés García', '2026-02-18 16:30:00', '2026-02-18 17:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(23, 1, 2, 1, NULL, 'Corte de cabello — Andrés García', '2026-02-13 17:00:00', '2026-02-13 17:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(24, 1, 2, 1, NULL, 'Corte de cabello — Andrés García', '2026-02-03 09:00:00', '2026-02-03 09:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(25, 2, 4, 6, NULL, 'Pedicure', '2026-04-04 08:00:00', '2026-04-04 09:00:00', 'cancelled', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:14:09', '2026-04-04 09:11:49'),
(26, 2, 6, 6, NULL, 'Pedicure', '2026-04-04 12:00:00', '2026-04-04 13:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:16:10', '2026-04-04 08:16:10'),
(27, 2, 7, 5, NULL, 'Manicure', '2026-04-04 14:45:00', '2026-04-04 15:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 08:20:27', '2026-04-04 08:20:27'),
(28, 2, 4, 7, NULL, 'Tinte', '2026-04-06 08:00:00', '2026-04-06 10:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 09:11:29', '2026-04-04 09:11:29'),
(29, 1, 2, 1, NULL, 'Corte de cabello', '2026-04-05 08:00:00', '2026-04-05 08:30:00', 'cancelled', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 23:36:55', '2026-04-04 23:37:02'),
(30, 2, 4, 8, NULL, 'Corte femenino', '2026-04-04 17:00:00', '2026-04-04 17:45:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 23:37:15', '2026-04-04 23:37:15'),
(31, 1, 2, 2, NULL, 'Corte + barba', '2026-04-05 07:00:00', '2026-04-05 07:45:00', 'cancelled', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 23:43:01', '2026-04-04 23:43:13'),
(32, 1, 2, 4, NULL, 'Coloración', '2026-04-06 08:00:00', '2026-04-06 09:30:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 23:43:21', '2026-04-04 23:43:21'),
(33, 1, 2, 3, NULL, 'Afeitado clásico', '2026-04-07 09:00:00', '2026-04-07 09:30:00', 'confirmed', NULL, NULL, NULL, 'Admin', '2026-04-07 06:31:28', NULL, NULL, '2026-04-04 23:43:43', '2026-04-07 06:31:28'),
(34, 1, 8, 1, NULL, 'Corte de cabello', '2026-04-06 09:30:00', '2026-04-06 10:00:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-04 23:53:54', '2026-04-04 23:53:54'),
(35, 2, 4, 5, NULL, 'Manicure', '2026-04-07 08:00:00', '2026-04-07 08:45:00', 'cancelled', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-06 05:58:40', '2026-04-07 06:26:25'),
(36, 2, 4, 8, NULL, 'Corte femenino', '2026-04-08 09:00:00', '2026-04-08 09:45:00', 'confirmed', NULL, NULL, NULL, 'Admin', '2026-04-08 21:53:33', NULL, NULL, '2026-04-06 05:58:50', '2026-04-08 21:53:33'),
(37, 1, 2, 2, NULL, 'Corte + barba', '2026-04-09 08:00:00', '2026-04-09 08:45:00', 'confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-07 05:55:05', '2026-04-07 05:55:05'),
(38, 1, 2, 1, NULL, 'Corte de cabello', '2026-04-08 09:00:00', '2026-04-08 09:30:00', 'cancelled', NULL, NULL, 'c1bdc693-e315-4760-b436-22ea8b96c37e', NULL, NULL, NULL, NULL, '2026-04-07 06:31:41', '2026-04-07 07:24:52'),
(39, 1, 9, 1, NULL, 'Corte de cabello', '2026-04-09 09:00:00', '2026-04-09 09:30:00', 'confirmed', 'nuevo', NULL, '0ef5248a-f2d9-4604-baa8-efa3142e4e29', 'Admin', '2026-04-07 06:33:02', NULL, NULL, '2026-04-07 06:32:46', '2026-04-07 06:33:02'),
(40, 1, 10, 3, NULL, 'Afeitado clásico', '2026-04-09 10:00:00', '2026-04-09 10:30:00', 'pending', 'nueva', NULL, '047fb4a4-407e-4e7c-86af-67d27f931aac', NULL, NULL, NULL, NULL, '2026-04-07 06:34:12', '2026-04-07 06:34:12'),
(41, 4, 11, 10, NULL, 'nuevo', '2026-04-07 09:00:00', '2026-04-07 09:30:00', 'confirmed', NULL, NULL, '110f9508-918c-4004-b561-57d3626e7280', 'Admin', '2026-04-07 07:01:04', NULL, NULL, '2026-04-07 06:48:50', '2026-04-07 07:01:04'),
(42, 4, 11, 10, NULL, 'LimpiaCasa', '2026-04-08 08:00:00', '2026-04-08 08:30:00', 'confirmed', 'nuevo', NULL, '79f0a5ac-faad-42ed-991e-9da1aed32769', 'Admin', '2026-04-07 08:23:28', NULL, NULL, '2026-04-07 08:14:18', '2026-04-07 08:23:28'),
(43, 2, 12, 8, NULL, 'Corte femenino', '2026-04-09 08:00:00', '2026-04-09 08:45:00', 'pending', NULL, NULL, 'cb604101-8b81-4bf0-bbe0-8b397ef9c943', 'Admin', '2026-04-07 08:19:47', NULL, NULL, '2026-04-07 08:16:53', '2026-04-07 08:23:03'),
(44, 1, 13, 3, NULL, 'Afeitado clásico', '2026-04-08 09:00:00', '2026-04-08 09:30:00', 'pending', NULL, NULL, '84ae15ff-34e0-4cd1-b441-3b6b246b6070', NULL, NULL, NULL, NULL, '2026-04-07 08:30:18', '2026-04-07 08:30:18'),
(45, 4, 14, 10, NULL, 'LimpiaCasa', '2026-04-10 10:00:00', '2026-04-10 10:30:00', 'confirmed', NULL, NULL, '21e619f6-3fc0-4e34-8c89-26f5cd3852a7', 'Carlos', '2026-04-07 08:44:30', NULL, NULL, '2026-04-07 08:31:38', '2026-04-07 08:44:30'),
(46, 1, 15, 1, NULL, 'Corte de cabello', '2026-04-07 08:00:00', '2026-04-07 08:30:00', 'pending', NULL, NULL, '5cd32513-5a73-4de6-b143-80fe59ad555d', NULL, NULL, NULL, NULL, '2026-04-07 09:29:10', '2026-04-07 09:29:10'),
(47, 1, 13, 2, 1, 'Corte + barba', '2026-04-09 11:00:00', '2026-04-09 11:45:00', 'pending', NULL, NULL, '9953ed0c-bdce-438f-a81c-0851b935a655', NULL, NULL, NULL, NULL, '2026-04-08 21:47:08', '2026-04-08 21:47:08'),
(48, 2, 12, 8, 4, 'Corte femenino', '2026-04-09 09:00:00', '2026-04-09 09:45:00', 'pending', NULL, NULL, 'b9df0258-891c-4f8c-99d0-c59db41682c8', NULL, NULL, NULL, NULL, '2026-04-08 21:48:37', '2026-04-08 21:48:44'),
(49, 2, 5, 9, 4, 'Peinado', '2026-04-09 09:00:00', '2026-04-09 10:00:00', 'cancelled', NULL, NULL, '560d76fb-e063-428b-83de-30364d76fb3d', 'Admin', '2026-04-08 21:53:29', NULL, NULL, '2026-04-08 21:49:55', '2026-04-08 21:53:40'),
(50, 2, 7, 9, 4, 'Peinado', '2026-04-09 11:00:00', '2026-04-09 12:00:00', 'pending', NULL, NULL, '27b0c3ac-2cd4-4cab-9b5a-349c0dd92541', NULL, NULL, NULL, NULL, '2026-04-08 21:50:21', '2026-04-08 21:50:21'),
(51, 2, 12, 8, NULL, 'Corte femenino', '2026-04-09 10:00:00', '2026-04-09 10:45:00', 'pending', NULL, NULL, '7870b20f-088f-4e74-86d8-12fbf0bd3369', NULL, NULL, NULL, NULL, '2026-04-08 21:53:59', '2026-04-08 21:53:59'),
(52, 4, 16, 10, NULL, 'LimpiaCasa', '2026-04-08 17:30:00', '2026-04-08 18:00:00', 'pending', NULL, NULL, '118bc23f-b45f-4487-88e6-5c9708a35598', NULL, NULL, NULL, NULL, '2026-04-08 21:56:59', '2026-04-08 21:56:59'),
(53, 1, 13, 2, 2, 'Corte + barba', '2026-04-09 08:00:00', '2026-04-09 08:45:00', 'pending', NULL, NULL, '2d743b8b-6884-46c9-9e58-c0fc62ecf0dc', NULL, NULL, NULL, NULL, '2026-04-08 22:03:14', '2026-04-08 22:03:14'),
(54, 1, 2, 3, 1, 'Afeitado clásico', '2026-04-09 09:00:00', '2026-04-09 09:30:00', 'pending', NULL, NULL, '3e93f222-b67d-47d2-8a8c-04930b814fca', NULL, NULL, NULL, NULL, '2026-04-08 22:03:28', '2026-04-08 22:03:28'),
(55, 1, 2, 2, 6, 'Afeitado clásico', '2026-04-09 08:00:00', '2026-04-09 08:45:00', 'pending', NULL, NULL, '81c62022-1d91-48c5-a94c-8607d75e916d', NULL, NULL, NULL, NULL, '2026-04-08 22:11:45', '2026-04-08 22:12:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `appointment_payments`
--

CREATE TABLE `appointment_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('abono','final') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('efectivo','transferencia','tarjeta','otro') COLLATE utf8mb4_unicode_ci NOT NULL,
  `paid_at` datetime NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `appointment_payments`
--

INSERT INTO `appointment_payments` (`id`, `appointment_id`, `type`, `amount`, `method`, `paid_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'abono', '20000.00', 'efectivo', '2026-04-03 09:00:00', 'Abono inicial', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(2, 2, 'final', '50000.00', 'efectivo', '2026-04-01 10:00:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(3, 5, 'final', '45000.00', 'efectivo', '2026-03-23 15:00:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(4, 6, 'final', '120000.00', 'efectivo', '2026-03-20 17:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(5, 8, 'abono', '18000.00', 'efectivo', '2026-03-10 16:30:00', 'Abono inicial', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(6, 10, 'final', '45000.00', 'efectivo', '2026-02-21 17:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(7, 11, 'abono', '20000.00', 'efectivo', '2026-02-08 14:00:00', 'Abono inicial', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(8, 13, 'final', '120000.00', 'efectivo', '2026-01-19 15:00:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(9, 15, 'final', '40000.00', 'efectivo', '2026-04-02 15:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(10, 16, 'final', '25000.00', 'efectivo', '2026-03-31 15:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(11, 17, 'abono', '10000.00', 'efectivo', '2026-03-28 17:00:00', 'Abono inicial', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(12, 18, 'final', '80000.00', 'efectivo', '2026-03-25 09:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(13, 19, 'final', '80000.00', 'efectivo', '2026-03-17 09:00:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(14, 20, 'final', '80000.00', 'efectivo', '2026-03-13 11:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(15, 21, 'final', '25000.00', 'efectivo', '2026-03-05 09:30:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(16, 22, 'abono', '8000.00', 'efectivo', '2026-02-18 16:30:00', 'Abono inicial', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(17, 23, 'final', '25000.00', 'efectivo', '2026-02-13 17:00:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(18, 24, 'final', '25000.00', 'efectivo', '2026-02-03 09:00:00', 'Pago completo', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(19, 25, 'final', '40000.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 08:14:13', '2026-04-04 08:14:13'),
(20, 26, 'abono', '20.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 08:20:41', '2026-04-04 08:20:41'),
(21, 28, 'final', '120.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 09:11:34', '2026-04-04 09:11:34'),
(22, 26, 'final', '20.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 09:11:54', '2026-04-04 09:11:54'),
(23, 1, 'final', '20000.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 09:25:52', '2026-04-04 09:25:52'),
(24, 31, 'abono', '20.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 23:43:08', '2026-04-04 23:43:08'),
(25, 32, 'abono', '20.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-04 23:43:28', '2026-04-04 23:43:28'),
(26, 32, 'final', '60.00', 'efectivo', '2026-04-04 00:00:00', NULL, '2026-04-05 00:50:45', '2026-04-05 00:50:45'),
(27, 33, 'final', '200.00', 'efectivo', '2026-04-06 00:00:00', NULL, '2026-04-06 05:58:19', '2026-04-06 05:58:19'),
(28, 34, 'final', '25.00', 'efectivo', '2026-04-06 00:00:00', NULL, '2026-04-06 05:58:24', '2026-04-06 05:58:24'),
(29, 35, 'final', '35.00', 'efectivo', '2026-04-06 00:00:00', NULL, '2026-04-06 05:58:44', '2026-04-06 05:58:44'),
(30, 36, 'abono', '15.00', 'efectivo', '2026-04-06 00:00:00', NULL, '2026-04-06 05:58:56', '2026-04-06 05:58:56'),
(31, 37, 'abono', '15.00', 'efectivo', '2026-04-07 00:00:00', NULL, '2026-04-07 05:55:15', '2026-04-07 05:55:15'),
(32, 43, 'abono', '15.00', 'efectivo', '2026-04-07 00:00:00', NULL, '2026-04-07 08:17:14', '2026-04-07 08:17:14'),
(33, 41, 'abono', '15.00', 'efectivo', '2026-04-07 00:00:00', NULL, '2026-04-07 08:23:15', '2026-04-07 08:23:15'),
(34, 42, 'final', '30.00', 'efectivo', '2026-04-07 00:00:00', NULL, '2026-04-07 08:23:21', '2026-04-07 08:23:21'),
(35, 42, 'final', '30.00', 'efectivo', '2026-04-07 00:00:00', NULL, '2026-04-07 08:23:28', '2026-04-07 08:23:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1775586717),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1775586717;', 1775586717),
('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0', 'i:1;', 1775667448),
('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer', 'i:1775667448;', 1775667448),
('laravel-cache-geocode_99b4ac6a054687413218e97d5ead462e', 'a:2:{s:3:\"lat\";s:9:\"4.6795826\";s:3:\"lon\";s:11:\"-74.0472551\";}', 1778258828),
('laravel-cache-geocode_c2b7477fdd6b66f288ed0c1a9d1b5109', 'a:2:{s:3:\"lat\";s:9:\"4.7024019\";s:3:\"lon\";s:11:\"-74.0480737\";}', 1778258918);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `wa_access_token` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_calendar_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `portal_token` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `booking_email`, `logo_path`, `description`, `address`, `phone_number_id`, `wa_access_token`, `google_calendar_id`, `portal_token`, `active`, `created_at`, `updated_at`, `tenant_id`) VALUES
(1, 'Barbería Don Luis', '', 'a@g.com', 'logos/q3FMHL54LdYO2853NxHTriCVvt2dEXT62FscbbL0.png', 'orem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 'Calle 95 #71-45', '1234567889', 'EAAAAAAAAAA', '', '08b85fa0-1249-4d37-9b2c-4f521f266fe1', 1, '2026-04-04 08:12:08', '2026-04-07 04:58:46', 2),
(2, 'Salón Belleza Total', '', 'p@g.com', 'logos/jWROzZPpNZIBzpX9zfoTRblRqPafvGb9uWu6lNxq.jpg', 'orem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 'Calle 123', '32442424234', 'EAAA2342342334234234234', '', '8ac9f3e2-1f53-4542-a3e6-862f212ca01a', 1, '2026-04-04 08:12:08', '2026-04-07 07:13:53', 2),
(3, 'Negocio 1', 'negocio@gmail.com', NULL, 'logos/3GPFkAHOXmw8ieXkljpnlqhim2Lg58tCYa3Nok9q.jpg', 'negocio', 'Calle 127', '3016070088', 'EAAXXXXXXXXXXXX', '', 'e49c3bcc-c2ba-41fe-92e4-5921a564bbaf', 1, '2026-04-04 09:24:17', '2026-04-04 09:24:17', 4),
(4, 'Luisa Manicurista', 'mani@gmail.com', NULL, 'logos/nBd1klba2X3nwdFgyZ6a5UJ5u5QNnVklu0eXre4g.jpg', 'manicurista', 'Calle 95 #71-45', '', NULL, '', '5914bc84-1ac6-4f66-aa9f-f4fd7863db2c', 1, '2026-04-06 09:26:51', '2026-04-07 09:03:39', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `client_schedules`
--

CREATE TABLE `client_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `opens_at` time NOT NULL,
  `closes_at` time NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `client_schedules`
--

INSERT INTO `client_schedules` (`id`, `client_id`, `day_of_week`, `opens_at`, `closes_at`, `active`, `created_at`, `updated_at`) VALUES
(1, 2, 0, '08:00:00', '18:00:00', 0, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(2, 2, 1, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(3, 2, 2, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(4, 2, 3, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(5, 2, 4, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(6, 2, 5, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(7, 2, 6, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:17', '2026-04-04 08:13:57'),
(8, 1, 0, '08:00:00', '18:00:00', 0, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(9, 1, 1, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(10, 1, 2, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(11, 1, 3, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(12, 1, 4, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(13, 1, 5, '08:00:00', '18:00:00', 1, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(14, 1, 6, '08:00:00', '18:00:00', 0, '2026-04-04 08:13:30', '2026-04-07 08:06:42'),
(15, 4, 0, '08:00:00', '18:00:00', 0, '2026-04-06 09:59:00', '2026-04-07 07:52:29'),
(16, 4, 1, '08:00:00', '18:00:00', 1, '2026-04-06 09:59:00', '2026-04-07 07:52:29'),
(17, 4, 2, '08:00:00', '18:00:00', 1, '2026-04-06 09:59:00', '2026-04-07 07:52:29'),
(18, 4, 3, '08:00:00', '18:00:00', 1, '2026-04-06 09:59:00', '2026-04-07 07:52:29'),
(19, 4, 4, '08:00:00', '18:00:00', 1, '2026-04-06 09:59:00', '2026-04-07 07:52:29'),
(20, 4, 5, '08:00:00', '18:00:00', 1, '2026-04-06 09:59:00', '2026-04-07 07:52:29'),
(21, 4, 6, '08:00:00', '18:00:00', 1, '2026-04-06 09:59:00', '2026-04-07 07:52:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `client_user`
--

CREATE TABLE `client_user` (
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `client_user`
--

INSERT INTO `client_user` (`client_id`, `user_id`) VALUES
(1, 3),
(2, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_seen_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contacts`
--

INSERT INTO `contacts` (`id`, `client_id`, `phone`, `name`, `email`, `last_seen_at`, `created_at`, `updated_at`) VALUES
(1, 1, '+573001234567', 'Juan Pérez', NULL, '2026-04-04 07:12:08', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(2, 1, '+573009876543', 'Andrés García', NULL, '2026-04-04 07:32:08', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(3, 1, '+573005554433', 'Miguel Torres', NULL, '2026-04-04 07:52:08', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(4, 2, '+573012345678', 'Laura Martínez', NULL, '2026-04-04 07:22:08', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(5, 2, '+573018765432', 'Sofía Rodríguez', NULL, '2026-04-04 07:50:08', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(6, 2, '30000000', 'Mama', 'ma@gmail.com', NULL, '2026-04-04 08:16:10', '2026-04-04 08:16:10'),
(7, 2, '300000000', 'Papa', 'op@gmail.com', NULL, '2026-04-04 08:20:27', '2026-04-04 08:20:27'),
(8, 1, '333333333', 'd', 'f@f.com', NULL, '2026-04-04 23:53:54', '2026-04-04 23:53:54'),
(9, 1, '4002030300303', 'Ney', 'armandozabala@gmail.com', '2026-04-07 06:32:46', '2026-04-07 06:32:46', '2026-04-07 06:32:46'),
(10, 1, '3243423', 'driana', 'armandozabala@gmail.com', '2026-04-07 06:34:12', '2026-04-07 06:34:12', '2026-04-07 06:34:12'),
(11, 4, '3016070088', 'Armando', 'armandozabala@gmail.com', '2026-04-07 06:48:50', '2026-04-07 06:48:50', '2026-04-07 06:48:50'),
(12, 2, '+573016070088', 'Armando', 'armandozabala@gmail.com', '2026-04-07 08:16:53', '2026-04-07 08:16:53', '2026-04-07 08:16:53'),
(13, 1, '+573012928526', 'Armamdo', 'armandozabala@gmail.com', '2026-04-07 08:30:18', '2026-04-07 08:30:18', '2026-04-07 08:30:18'),
(14, 4, '+573107898978', 'Carlos', 'carlos@gmail.com', '2026-04-07 08:31:38', '2026-04-07 08:31:38', '2026-04-07 08:31:38'),
(15, 1, '+573016070088', 'Armando', 'armandozabala@gmail.com', NULL, '2026-04-07 09:29:10', '2026-04-07 09:29:10'),
(16, 4, '+573009090903', 'Carla Korp', 'karla@gmail.com', NULL, '2026-04-08 21:56:59', '2026-04-08 21:56:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `contact_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('open','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `unread_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `last_message_body` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `conversations`
--

INSERT INTO `conversations` (`id`, `client_id`, `contact_id`, `status`, `unread_count`, `last_message_at`, `last_message_body`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'resolved', 0, '2026-04-04 07:45:08', 'Claro! ¿Para qué servicio?', '2026-04-04 08:12:08', '2026-04-05 20:11:29'),
(3, 1, 3, 'resolved', 0, '2026-04-04 07:24:08', 'El combo corte + barba está en $25.000', '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(4, 2, 4, 'open', 0, '2026-04-04 08:07:08', 'Sí tenemos a las 4pm y 5:30pm 💅', '2026-04-04 08:12:08', '2026-04-05 20:11:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `direction` enum('inbound','outbound') COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wa_message_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('text','image','audio','document') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `media_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `direction`, `body`, `wa_message_id`, `type`, `media_url`, `created_at`, `updated_at`) VALUES
(1, 1, 'inbound', 'Hola! quiero agendar una cita', 'demo_69d081884ff42', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(2, 1, 'outbound', '¿Para qué servicio?', 'demo_69d08188501dd', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(3, 1, 'outbound', 'Claro! ¿Para qué servicio?', 'demo_69d08188503df', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(7, 3, 'inbound', '¿Cuál es el precio del corte + barba?', 'demo_69d081885123d', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(8, 3, 'outbound', '¿Para qué servicio?', 'demo_69d0818851386', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(9, 3, 'outbound', 'El combo corte + barba está en $25.000', 'demo_69d08188514de', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(10, 4, 'inbound', 'Buenas! ¿tienen disponibilidad para manicure hoy?', 'demo_69d08188519f3', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08'),
(11, 4, 'outbound', 'Sí tenemos a las 4pm y 5:30pm 💅', 'demo_69d0818851bfd', 'text', NULL, '2026-04-04 08:12:08', '2026-04-04 08:12:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_02_043419_create_clients_table', 1),
(5, '2026_04_02_043422_add_role_to_users_table', 1),
(6, '2026_04_02_043422_create_client_user_table', 1),
(7, '2026_04_02_043422_create_services_table', 1),
(8, '2026_04_02_050021_create_contacts_table', 1),
(9, '2026_04_02_050038_create_conversations_table', 1),
(10, '2026_04_02_050038_create_messages_table', 1),
(11, '2026_04_02_052545_create_appointments_table', 1),
(12, '2026_04_02_062157_add_last_message_body_to_conversations_table', 1),
(13, '2026_04_03_192816_add_price_to_services_table', 1),
(14, '2026_04_03_192816_create_agenda_blocks_table', 1),
(15, '2026_04_03_192817_create_appointment_payments_table', 1),
(16, '2026_04_03_195358_add_client_id_to_agenda_blocks_table', 1),
(17, '2026_04_03_203434_add_extra_fields_to_clients_table', 1),
(18, '2026_04_03_204512_change_description_to_text_in_clients_table', 1),
(19, '2026_04_03_210000_create_tenants_and_add_tenant_id', 1),
(20, '2026_04_03_210001_add_superadmin_role_to_users', 1),
(21, '2026_04_03_210002_make_clients_tenant_id_required', 1),
(22, '2026_04_03_213133_add_booking_fields_to_clients_and_contacts', 1),
(23, '2026_04_03_213133_create_client_schedules_table', 1),
(24, '2026_04_03_220000_add_reminder_sent_at_to_appointments', 1),
(25, '2026_04_04_033905_add_soft_deletes_to_tenants_table', 2),
(26, '2026_04_05_000000_create_whatsapp_provision_requests_table', 3),
(27, '2026_04_06_000000_set_defaults_on_clients_wa_fields', 4),
(28, '2026_04_06_000001_add_avatar_to_users_table', 5),
(29, '2026_04_04_180125_create_sessions_table', 6),
(30, '2026_04_07_001200_add_confirmation_fields_to_appointments', 6),
(31, '2026_04_07_033657_add_reminder_2h_sent_at_to_appointments', 7),
(32, '2026_04_08_000001_create_staff_members_table', 8),
(33, '2026_04_08_000002_add_staff_member_id_to_appointments', 8),
(34, '2026_04_08_000003_add_staff_member_id_to_agenda_blocks', 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_minutes` int(10) UNSIGNED NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `services`
--

INSERT INTO `services` (`id`, `client_id`, `name`, `duration_minutes`, `price`, `active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Corte de cabello', 30, '25.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:20:57'),
(2, 1, 'Corte + barba', 45, '40.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:20:53'),
(3, 1, 'Afeitado clásico', 30, '200.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:04'),
(4, 1, 'Coloración', 90, '80.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:00'),
(5, 2, 'Manicure', 45, '35.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:15'),
(6, 2, 'Pedicure', 60, '40.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:19'),
(7, 2, 'Tinte', 120, '120.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:27'),
(8, 2, 'Corte femenino', 45, '45.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:11'),
(9, 2, 'Peinado', 60, '50.00', 1, '2026-04-04 08:12:08', '2026-04-04 08:21:23'),
(10, 4, 'LimpiaCasa', 30, '30.00', 1, '2026-04-06 09:58:57', '2026-04-07 07:52:10'),
(11, 4, 'Lavacara', 60, '50.00', 1, '2026-04-07 07:52:01', '2026-04-07 07:52:01'),
(12, 4, 'Nuevo Servicio', 15, '20.00', 1, '2026-04-08 21:55:38', '2026-04-08 21:55:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4ZhabbEHSotTdXHYUWE4BehBhTsqW4ckxxqFWHf4', 2, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI5akJ2WFFra2FtT0tDWnhWRmlxQUZKRml3cDZyRnpTUUxyZ3NkcEMzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9uZWdvY2lvc1wvMVwvc2VydmljaW9zIiwicm91dGUiOiJjbGllbnRzLnNlcnZpY2VzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjJ9', 1775682061);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `staff_members`
--

CREATE TABLE `staff_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#6366f1',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `staff_members`
--

INSERT INTO `staff_members` (`id`, `client_id`, `name`, `color`, `phone`, `active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Armando Zabala', '#d42b9e', '3016070099', 1, '2026-04-08 21:46:35', '2026-04-08 21:46:35'),
(2, 1, 'Nadia Maria', '#f59e0b', NULL, 1, '2026-04-08 21:46:48', '2026-04-08 22:09:51'),
(4, 2, 'Maria Perez', '#8af264', '', 1, '2026-04-08 21:48:04', '2026-04-08 21:48:04'),
(6, 1, 'Pepita Perez', '#ec4899', '+573009090933', 1, '2026-04-08 22:09:34', '2026-04-08 22:09:34'),
(7, 1, 'Luis Cardenas', '#6366f1', '+57300909933', 1, '2026-04-08 22:09:46', '2026-04-08 22:09:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tenants`
--

CREATE TABLE `tenants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tenants`
--

INSERT INTO `tenants` (`id`, `name`, `slug`, `active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Default', 'default', 1, '2026-04-04 08:12:07', '2026-04-04 08:46:29', '2026-04-04 08:46:29'),
(2, 'Organización 1', 'demo', 1, '2026-04-04 08:12:07', '2026-04-04 08:38:24', NULL),
(3, 'Organization 2', 'organization-2', 1, '2026-04-04 08:29:02', '2026-04-04 08:29:02', NULL),
(4, 'Burusas Cakes', 'burusas-cakes-4QjO', 1, '2026-04-04 08:47:42', '2026-04-04 08:47:42', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','agent','superadmin') COLLATE utf8mb4_unicode_ci DEFAULT 'agent',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tenant_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `avatar_path`, `role`, `active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `tenant_id`) VALUES
(1, 'Super Admin', 'superadmin@admin.com', NULL, 'superadmin', 1, '2026-04-04 08:12:07', '$2y$12$SpLpA6xEw3gYJlEuP5I0ROFuRJ86z085Fi9FlmFTi8cnz3r935zgG', 'eujpNytLhys50aFcUKAep23NthWUUeTqkSmIQbthnKKr97DVqROYdbKLUgGu', '2026-04-04 08:12:07', '2026-04-04 08:12:07', NULL),
(2, 'Admin', 'admin@admin.com', 'avatars/auYmLuMH5Da0NJLmdSUHz1Y9DCo7j8uPfBSC829Z.webp', 'admin', 1, '2026-04-04 08:12:08', '$2y$12$/rswL89CIA3AVxqTNuqsBOOmOEie68q4kidjoF.6MXt32Mlfoo49S', 'NDy65vSxwECSTb4BjcOY3xvN89Ds7s0QiRNU09j7eN2aBU2IDgV7uhyfOvis', '2026-04-04 08:12:08', '2026-04-07 23:30:59', 2),
(3, 'Carlos Agentes', 'agente@admin.com', 'avatars/alLCoTOXw4RDftcAEDuoLPKBiKrc8EugaHPbLke7.jpg', 'agent', 1, '2026-04-04 08:12:08', '$2y$12$eu4BxiB7T3E98wxc/6Kx5OsaggsPwyKV8nljrArKQgXFlXSrHY5EG', 'WUvP3zg28H', '2026-04-04 08:12:08', '2026-04-07 07:45:12', 2),
(4, 'Armando', 'armando@gmail.com', NULL, 'admin', 1, '2026-04-04 08:50:41', '$2y$12$i6a65v9QBWbTR.u0PP.S/e5fdc9.CCKTa1jEknNLZnj4ertf3jW1C', NULL, '2026-04-04 08:29:02', '2026-04-04 08:50:41', 3),
(5, 'Driana Viloria', 'driana@gmail.com', NULL, 'admin', 1, '2026-04-04 08:50:41', '$2y$12$s.kJfzkPhHvrY5sB7pEQWe9ZVJWUVKwa5SOtF8OKnEHaLC5QX8mru', '52sOoWro3FqPMpaJdUViaq5Rlen2QxWYEawwOGJbqUpj54XQsBP6531DjyA8', '2026-04-04 08:47:42', '2026-04-04 08:50:41', 4),
(6, 'Maria', 'armandojose@gmail.com', NULL, 'agent', 1, '2026-04-04 23:15:26', '$2y$12$XnC7032ZqL31/Tg6eWwJHOURKIWU9oAawDUWXKguEc4pXalOTzlKS', NULL, '2026-04-04 09:02:38', '2026-04-04 23:15:26', 4),
(7, 'Armando Zabala', 'armandozabala@gmail.com', NULL, 'superadmin', 1, '2026-04-06 09:08:19', '$2y$12$RSC.jJmllPtH29abZ8uLhOBXenNiIIlkp1h4afsLOfJvYB.CD0Kye', NULL, '2026-04-06 09:08:19', '2026-04-06 09:08:19', NULL),
(8, 'ArmandoAdmin', 'armandoadmin@gmail.com', 'avatars/DNCtQqugZvNz6foWA75GKO5fOeIkd7hmh8Tnpakq.jpg', 'admin', 1, '2026-04-07 21:26:23', '$2y$12$dQVcZEoIZzdtvTeksmatT.64GKh/brfVPD18n6Olg/vEC69QAeUVe', 'iIQnRfmdiAWl6OHpSAIotZTlRTLfUNO7IPlCUWZydhfVMBBgLGEppnYyXHTT', '2026-04-07 21:26:23', '2026-04-07 21:38:39', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `whatsapp_provision_requests`
--

CREATE TABLE `whatsapp_provision_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `requested_by` bigint(20) UNSIGNED NOT NULL,
  `requested_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','processing','completed','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `superadmin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `whatsapp_provision_requests`
--

INSERT INTO `whatsapp_provision_requests` (`id`, `client_id`, `tenant_id`, `requested_by`, `requested_phone`, `status`, `superadmin_notes`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 2, '+573006070088', 'completed', NULL, '2026-04-06 09:06:11', '2026-04-06 09:05:23', '2026-04-06 09:06:11');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agenda_blocks`
--
ALTER TABLE `agenda_blocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agenda_blocks_client_id_foreign` (`client_id`),
  ADD KEY `agenda_blocks_staff_member_id_foreign` (`staff_member_id`);

--
-- Indices de la tabla `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointments_confirmation_token_unique` (`confirmation_token`),
  ADD KEY `appointments_client_id_foreign` (`client_id`),
  ADD KEY `appointments_contact_id_foreign` (`contact_id`),
  ADD KEY `appointments_service_id_foreign` (`service_id`),
  ADD KEY `appointments_staff_member_id_foreign` (`staff_member_id`);

--
-- Indices de la tabla `appointment_payments`
--
ALTER TABLE `appointment_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_payments_appointment_id_foreign` (`appointment_id`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_phone_number_id_unique` (`phone_number_id`),
  ADD UNIQUE KEY `clients_portal_token_unique` (`portal_token`),
  ADD KEY `clients_tenant_id_foreign` (`tenant_id`);

--
-- Indices de la tabla `client_schedules`
--
ALTER TABLE `client_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `client_schedules_client_id_day_of_week_unique` (`client_id`,`day_of_week`);

--
-- Indices de la tabla `client_user`
--
ALTER TABLE `client_user`
  ADD PRIMARY KEY (`client_id`,`user_id`),
  ADD KEY `client_user_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contacts_client_id_phone_unique` (`client_id`,`phone`);

--
-- Indices de la tabla `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `conversations_client_id_contact_id_unique` (`client_id`,`contact_id`),
  ADD KEY `conversations_contact_id_foreign` (`contact_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `messages_wa_message_id_unique` (`wa_message_id`),
  ADD KEY `messages_conversation_id_foreign` (`conversation_id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_client_id_foreign` (`client_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `staff_members`
--
ALTER TABLE `staff_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_members_client_id_foreign` (`client_id`);

--
-- Indices de la tabla `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenants_slug_unique` (`slug`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_tenant_id_foreign` (`tenant_id`);

--
-- Indices de la tabla `whatsapp_provision_requests`
--
ALTER TABLE `whatsapp_provision_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `whatsapp_provision_requests_client_id_foreign` (`client_id`),
  ADD KEY `whatsapp_provision_requests_tenant_id_foreign` (`tenant_id`),
  ADD KEY `whatsapp_provision_requests_requested_by_foreign` (`requested_by`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `agenda_blocks`
--
ALTER TABLE `agenda_blocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT de la tabla `appointment_payments`
--
ALTER TABLE `appointment_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `client_schedules`
--
ALTER TABLE `client_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `staff_members`
--
ALTER TABLE `staff_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `whatsapp_provision_requests`
--
ALTER TABLE `whatsapp_provision_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `agenda_blocks`
--
ALTER TABLE `agenda_blocks`
  ADD CONSTRAINT `agenda_blocks_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `agenda_blocks_staff_member_id_foreign` FOREIGN KEY (`staff_member_id`) REFERENCES `staff_members` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_staff_member_id_foreign` FOREIGN KEY (`staff_member_id`) REFERENCES `staff_members` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `appointment_payments`
--
ALTER TABLE `appointment_payments`
  ADD CONSTRAINT `appointment_payments_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `client_schedules`
--
ALTER TABLE `client_schedules`
  ADD CONSTRAINT `client_schedules_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `client_user`
--
ALTER TABLE `client_user`
  ADD CONSTRAINT `client_user_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `client_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `staff_members`
--
ALTER TABLE `staff_members`
  ADD CONSTRAINT `staff_members_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `whatsapp_provision_requests`
--
ALTER TABLE `whatsapp_provision_requests`
  ADD CONSTRAINT `whatsapp_provision_requests_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `whatsapp_provision_requests_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `whatsapp_provision_requests_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
