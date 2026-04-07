-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 24, 2026 at 06:00 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kub_bahari`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint UNSIGNED NOT NULL,
  `cart_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 'Teri ', 'teri', NULL, 'categories/Bl1FyCGp9dVzfc6YJ3r01iTTuyb9vhrFrNyZT0VI.png', 1, '2026-02-24 05:44:58', '2026-02-24 05:44:58'),
(8, 'Ikan Asin', 'ikan-asin', NULL, 'categories/U7mpEUM2cwSSSfickDhUtVYDB01xw5XGhiMQ6YIe.png', 1, '2026-02-24 05:45:13', '2026-02-24 05:45:13'),
(9, 'Cumi-cumi', 'cumi-cumi', NULL, NULL, 1, '2026-02-24 05:50:00', '2026-02-24 05:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(3, '2024_01_01_000001_create_categories_table', 1),
(4, '2024_01_01_000002_create_products_table', 1),
(5, '2024_01_01_000003_create_carts_table', 1),
(6, '2024_01_01_000004_create_cart_items_table', 1),
(7, '2024_01_01_000005_create_orders_table', 1),
(8, '2024_01_01_000006_create_order_items_table', 1),
(9, '2024_01_01_000007_create_shipping_addresses_table', 1),
(10, '2024_01_01_000008_create_payment_logs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL,
  `status` enum('pending','paid','processing','shipped','completed','cancelled','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `xendit_invoice_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `xendit_invoice_url` text COLLATE utf8mb4_unicode_ci,
  `paid_at` timestamp NULL DEFAULT NULL,
  `tracking_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_logs`
--

CREATE TABLE `payment_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `xendit_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_logs`
--

INSERT INTO `payment_logs` (`id`, `order_id`, `xendit_id`, `event`, `status`, `payload`, `created_at`, `updated_at`) VALUES
(7, 5, '6983882542f0967f1ee75fe2', 'invoice_created', 'PENDING', '{\"id\": \"6983882542f0967f1ee75fe2\", \"items\": [{\"name\": \"Teri Medan Super Premium\", \"price\": 85000, \"quantity\": 2}, {\"name\": \"Teri Medan Grade A\", \"price\": 65000, \"quantity\": 2}], \"amount\": 315000, \"status\": \"PENDING\", \"created\": \"2026-02-04T17:55:49.622Z\", \"updated\": \"2026-02-04T17:55:49.622Z\", \"user_id\": \"68989e9b3b78cff327259b0a\", \"currency\": \"IDR\", \"customer\": {\"email\": \"daffa@gmail.com\", \"given_names\": \"daffa\", \"mobile_number\": \"+6281233216632\"}, \"metadata\": null, \"description\": \"Pembayaran pesanan #ORD-MNRECAIN-1770227746 - KUB Bahari\", \"expiry_date\": \"2026-02-05T17:55:49.521Z\", \"external_id\": \"ORD-MNRECAIN-1770227746\", \"invoice_url\": \"https://checkout-staging.xendit.co/web/6983882542f0967f1ee75fe2\", \"payer_email\": \"daffa@gmail.com\", \"merchant_name\": \"Joki IT\", \"available_banks\": [{\"bank_code\": \"CIMB\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BSI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"MANDIRI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BNC\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BNI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"PERMATA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"SAHABAT_SAMPOERNA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BCA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"MUAMALAT\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BJB\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BRI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 315000, \"account_holder_name\": \"JOKI IT\"}], \"should_send_email\": false, \"available_ewallets\": [{\"ewallet_type\": \"OVO\"}, {\"ewallet_type\": \"SHOPEEPAY\"}, {\"ewallet_type\": \"NEXCASH\"}, {\"ewallet_type\": \"DANA\"}, {\"ewallet_type\": \"ASTRAPAY\"}, {\"ewallet_type\": \"LINKAJA\"}, {\"ewallet_type\": \"JENIUSPAY\"}, {\"ewallet_type\": \"GOPAY\"}], \"available_qr_codes\": [{\"qr_code_type\": \"QRIS\"}], \"available_paylaters\": [{\"paylater_type\": \"KREDIVO\"}, {\"paylater_type\": \"AKULAKU\"}, {\"paylater_type\": \"ATOME\"}], \"failure_redirect_url\": \"http://localhost:8000/checkout/failed/5\", \"success_redirect_url\": \"http://localhost:8000/checkout/success/5\", \"available_direct_debits\": [{\"direct_debit_type\": \"DD_BRI\"}, {\"direct_debit_type\": \"DD_MANDIRI\"}], \"available_retail_outlets\": [], \"should_exclude_credit_card\": false, \"merchant_profile_picture_url\": \"https://du8nwjtfkinx.cloudfront.net/xendit.png\"}', '2026-02-04 17:55:49', '2026-02-04 17:55:49'),
(8, 6, '6983883642f0967f1ee76004', 'invoice_created', 'PENDING', '{\"id\": \"6983883642f0967f1ee76004\", \"items\": [{\"name\": \"Teri Medan Super Premium\", \"price\": 85000, \"quantity\": 1}, {\"name\": \"Teri Medan Grade A\", \"price\": 65000, \"quantity\": 1}], \"amount\": 165000, \"status\": \"PENDING\", \"created\": \"2026-02-04T17:56:06.993Z\", \"updated\": \"2026-02-04T17:56:06.993Z\", \"user_id\": \"68989e9b3b78cff327259b0a\", \"currency\": \"IDR\", \"customer\": {\"email\": \"daffa@gmail.com\", \"given_names\": \"daffa\", \"mobile_number\": \"+6281233216632\"}, \"metadata\": null, \"description\": \"Pembayaran pesanan #ORD-KL3ASJW5-1770227764 - KUB Bahari\", \"expiry_date\": \"2026-02-05T17:56:06.624Z\", \"external_id\": \"ORD-KL3ASJW5-1770227764\", \"invoice_url\": \"https://checkout-staging.xendit.co/web/6983883642f0967f1ee76004\", \"payer_email\": \"daffa@gmail.com\", \"merchant_name\": \"Joki IT\", \"available_banks\": [{\"bank_code\": \"CIMB\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BSI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"MANDIRI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BNC\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BNI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"PERMATA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"SAHABAT_SAMPOERNA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BCA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"MUAMALAT\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BJB\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BRI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}], \"should_send_email\": false, \"available_ewallets\": [{\"ewallet_type\": \"OVO\"}, {\"ewallet_type\": \"SHOPEEPAY\"}, {\"ewallet_type\": \"NEXCASH\"}, {\"ewallet_type\": \"DANA\"}, {\"ewallet_type\": \"ASTRAPAY\"}, {\"ewallet_type\": \"LINKAJA\"}, {\"ewallet_type\": \"JENIUSPAY\"}, {\"ewallet_type\": \"GOPAY\"}], \"available_qr_codes\": [{\"qr_code_type\": \"QRIS\"}], \"available_paylaters\": [{\"paylater_type\": \"KREDIVO\"}, {\"paylater_type\": \"AKULAKU\"}, {\"paylater_type\": \"ATOME\"}], \"failure_redirect_url\": \"http://localhost:8000/checkout/failed/6\", \"success_redirect_url\": \"http://localhost:8000/checkout/success/6\", \"available_direct_debits\": [{\"direct_debit_type\": \"DD_BRI\"}, {\"direct_debit_type\": \"DD_MANDIRI\"}], \"available_retail_outlets\": [], \"should_exclude_credit_card\": false, \"merchant_profile_picture_url\": \"https://du8nwjtfkinx.cloudfront.net/xendit.png\"}', '2026-02-04 17:56:06', '2026-02-04 17:56:06'),
(9, 6, '6983883642f0967f1ee76004', 'invoice.paid', 'PAID', '\"{\\\"id\\\":\\\"6983883642f0967f1ee76004\\\",\\\"external_id\\\":\\\"ORD-KL3ASJW5-1770227764\\\",\\\"user_id\\\":\\\"68989e9b3b78cff327259b0a\\\",\\\"payment_method\\\":\\\"QR_CODE\\\",\\\"status\\\":\\\"PAID\\\",\\\"merchant_name\\\":\\\"Joki IT\\\",\\\"amount\\\":165000,\\\"paid_amount\\\":165000,\\\"paid_at\\\":\\\"2026-02-04T17:56:16.665Z\\\",\\\"payer_email\\\":\\\"daffa@gmail.com\\\",\\\"description\\\":\\\"Pembayaran pesanan #ORD-KL3ASJW5-1770227764 - KUB Bahari\\\",\\\"is_high\\\":false,\\\"success_redirect_url\\\":\\\"http:\\\\/\\\\/localhost:8000\\\\/checkout\\\\/success\\\\/6\\\",\\\"failure_redirect_url\\\":\\\"http:\\\\/\\\\/localhost:8000\\\\/checkout\\\\/failed\\\\/6\\\",\\\"created\\\":\\\"2026-02-04T17:56:06.993Z\\\",\\\"updated\\\":\\\"2026-02-04T17:56:18.546Z\\\",\\\"currency\\\":\\\"IDR\\\",\\\"payment_channel\\\":\\\"QRIS\\\",\\\"items\\\":[{\\\"name\\\":\\\"Teri Medan Super Premium\\\",\\\"quantity\\\":1,\\\"price\\\":85000},{\\\"name\\\":\\\"Teri Medan Grade A\\\",\\\"quantity\\\":1,\\\"price\\\":65000}],\\\"payment_id\\\":\\\"qrpy_95f9d309-936b-4021-803a-62b5107ffa59\\\",\\\"payment_method_id\\\":\\\"pm-00910942-a002-4368-ac15-9171dd305e5b\\\",\\\"payment_details\\\":{\\\"receipt_id\\\":\\\"99706950\\\",\\\"source\\\":\\\"DANA\\\"}}\"', '2026-02-04 17:56:19', '2026-02-04 17:56:19'),
(10, 7, '698d9e9e53b9bc34820ae7ec', 'invoice_created', 'PENDING', '{\"id\": \"698d9e9e53b9bc34820ae7ec\", \"items\": [{\"name\": \"Teri Medan Super Premium\", \"price\": 85000, \"quantity\": 1}, {\"name\": \"Teri Medan Grade A\", \"price\": 65000, \"quantity\": 1}], \"amount\": 165000, \"status\": \"PENDING\", \"created\": \"2026-02-12T09:34:22.683Z\", \"updated\": \"2026-02-12T09:34:22.683Z\", \"user_id\": \"68989e9b3b78cff327259b0a\", \"currency\": \"IDR\", \"customer\": {\"email\": \"daffa@gmail.com\", \"given_names\": \"daffa\", \"mobile_number\": \"+6281233216632\"}, \"metadata\": null, \"description\": \"Pembayaran pesanan #ORD-VPZT6UYR-1770888858 - KUB Bahari\", \"expiry_date\": \"2026-02-13T09:34:22.646Z\", \"external_id\": \"ORD-VPZT6UYR-1770888858\", \"invoice_url\": \"https://checkout-staging.xendit.co/web/698d9e9e53b9bc34820ae7ec\", \"payer_email\": \"daffa@gmail.com\", \"merchant_name\": \"Joki IT\", \"available_banks\": [{\"bank_code\": \"BSI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BNC\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"SAHABAT_SAMPOERNA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"PERMATA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"CIMB\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BCA\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"MUAMALAT\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"MANDIRI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BJB\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BRI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}, {\"bank_code\": \"BNI\", \"bank_branch\": \"Virtual Account\", \"collection_type\": \"POOL\", \"identity_amount\": 0, \"transfer_amount\": 165000, \"account_holder_name\": \"JOKI IT\"}], \"should_send_email\": false, \"available_ewallets\": [{\"ewallet_type\": \"OVO\"}, {\"ewallet_type\": \"SHOPEEPAY\"}, {\"ewallet_type\": \"NEXCASH\"}, {\"ewallet_type\": \"DANA\"}, {\"ewallet_type\": \"ASTRAPAY\"}, {\"ewallet_type\": \"LINKAJA\"}, {\"ewallet_type\": \"JENIUSPAY\"}, {\"ewallet_type\": \"GOPAY\"}], \"available_qr_codes\": [{\"qr_code_type\": \"QRIS\"}], \"available_paylaters\": [{\"paylater_type\": \"KREDIVO\"}, {\"paylater_type\": \"AKULAKU\"}, {\"paylater_type\": \"ATOME\"}], \"failure_redirect_url\": \"http://127.0.0.1:8000/checkout/failed/7\", \"success_redirect_url\": \"http://127.0.0.1:8000/checkout/success/7\", \"available_direct_debits\": [{\"direct_debit_type\": \"DD_BRI\"}, {\"direct_debit_type\": \"DD_MANDIRI\"}], \"available_retail_outlets\": [], \"should_exclude_credit_card\": false, \"merchant_profile_picture_url\": \"https://du8nwjtfkinx.cloudfront.net/xendit.png\"}', '2026-02-12 09:34:19', '2026-02-12 09:34:19'),
(11, 7, '698d9e9e53b9bc34820ae7ec', 'invoice.paid', 'PAID', '\"{\\\"id\\\":\\\"698d9e9e53b9bc34820ae7ec\\\",\\\"items\\\":[{\\\"name\\\":\\\"Teri Medan Super Premium\\\",\\\"price\\\":85000,\\\"quantity\\\":1},{\\\"name\\\":\\\"Teri Medan Grade A\\\",\\\"price\\\":65000,\\\"quantity\\\":1}],\\\"amount\\\":165000,\\\"status\\\":\\\"PAID\\\",\\\"created\\\":\\\"2026-02-12T09:34:22.683Z\\\",\\\"is_high\\\":false,\\\"paid_at\\\":\\\"2026-02-12T09:34:30.477Z\\\",\\\"updated\\\":\\\"2026-02-12T09:34:32.525Z\\\",\\\"user_id\\\":\\\"68989e9b3b78cff327259b0a\\\",\\\"currency\\\":\\\"IDR\\\",\\\"payment_id\\\":\\\"qrpy_c78b6cdc-6999-4f42-a07f-ee98d3ccd599\\\",\\\"description\\\":\\\"Pembayaran pesanan #ORD-VPZT6UYR-1770888858 - KUB Bahari\\\",\\\"external_id\\\":\\\"ORD-VPZT6UYR-1770888858\\\",\\\"paid_amount\\\":165000,\\\"payer_email\\\":\\\"daffa@gmail.com\\\",\\\"merchant_name\\\":\\\"Joki IT\\\",\\\"payment_method\\\":\\\"QR_CODE\\\",\\\"payment_channel\\\":\\\"QRIS\\\",\\\"payment_details\\\":{\\\"source\\\":\\\"DANA\\\",\\\"receipt_id\\\":\\\"68921462\\\"},\\\"payment_method_id\\\":\\\"pm-51b43de5-05d2-4bd6-9ab8-3968b7b84c84\\\",\\\"failure_redirect_url\\\":\\\"http:\\\\/\\\\/127.0.0.1:8000\\\\/checkout\\\\/failed\\\\/7\\\",\\\"success_redirect_url\\\":\\\"http:\\\\/\\\\/127.0.0.1:8000\\\\/checkout\\\\/success\\\\/7\\\"}\"', '2026-02-12 09:36:52', '2026-02-12 09:36:52');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `weight` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `short_description`, `price`, `stock`, `weight`, `image`, `is_active`, `is_featured`, `created_at`, `updated_at`, `deleted_at`) VALUES
(12, 7, 'Teri Buntiau', 'teri-buntiau', 'Teri Buntiau adalah ikan teri pilihan yang telah melalui proses pembersihan dan pengeringan higienis sehingga menghasilkan teri dengan kualitas terbaik. Memiliki ukuran yang pas, warna cerah alami, serta aroma khas laut yang segar.\r\n\r\nTeri ini cocok digunakan sebagai bahan utama maupun pelengkap berbagai hidangan seperti sambal teri, balado teri, nasi goreng, tumisan, hingga campuran lauk tradisional. Rasanya yang gurih dan teksturnya yang renyah membuat masakan semakin lezat dan menggugah selera.\r\n\r\nDikemas dengan baik untuk menjaga kesegaran dan kualitas produk hingga sampai ke tangan Anda.\r\n\r\nBerat bersih: 250 gram\r\nKategori: Teri\r\nKondisi: Kering & siap olah\r\n\r\nCocok untuk kebutuhan rumah tangga maupun usaha kuliner.', 'Teri Buntiau berkualitas premium dengan rasa gurih alami dan tekstur renyah. Cocok untuk berbagai olahan masakan Nusantara seperti sambal teri, nasi goreng, atau camilan praktis.', '40000.00', 300, 250, 'products/uidNYBERYbxsdi20QyMYURDwqxSVd7zpliuyX9fH.webp', 1, 0, '2026-02-24 05:49:24', '2026-02-24 05:49:24', NULL),
(13, 7, 'Teri Nasi', 'teri-nasi', 'Teri Nasi adalah ikan teri berukuran kecil dengan kualitas terbaik yang telah dibersihkan dan dikeringkan secara higienis. Memiliki warna cerah alami, aroma segar khas laut, serta cita rasa gurih yang lezat.\r\n\r\nJenis teri ini sangat populer sebagai bahan utama sambal teri nasi, campuran peyek, tumisan sayur, nasi goreng, hingga berbagai olahan rumahan lainnya. Teksturnya yang renyah setelah digoreng membuat hidangan semakin nikmat dan menggugah selera.\r\n\r\nDikemas rapi untuk menjaga kebersihan dan kualitas produk. Cocok untuk kebutuhan rumah tangga maupun usaha kuliner.\r\n\r\nBerat bersih: 300 gram\r\nKategori: Teri\r\nKondisi: Kering & siap olah\r\n\r\nSimpan di tempat kering dan tertutup agar kualitas tetap terjaga.', 'Teri Nasi pilihan dengan ukuran kecil dan rasa gurih alami. Cocok untuk sambal, tumisan, peyek, atau pelengkap aneka masakan Nusantara.', '35000.00', 100, 300, 'products/UsniOXba2CFpB12mqJodMmWNYsuSfjntTbyPrlO4.jpg', 1, 0, '2026-02-24 05:53:17', '2026-02-24 05:53:17', NULL),
(14, 7, 'Teri Jengki', 'teri-jengki', 'Teri Jengki merupakan ikan teri pilihan dengan ukuran sedang yang telah dibersihkan dan dikeringkan secara higienis untuk menjaga kualitas dan kesegarannya. Memiliki warna alami, aroma khas laut yang segar, serta cita rasa gurih yang nikmat.\r\n\r\nTeri ini sangat cocok diolah menjadi sambal teri, balado teri, campuran nasi goreng, tumisan sayur, maupun sebagai lauk pendamping. Setelah digoreng, teksturnya menjadi renyah di luar namun tetap terasa lembut saat dikunyah.\r\n\r\nDikemas dengan baik untuk menjaga mutu dan kebersihan produk hingga sampai ke tangan Anda.\r\n\r\nBerat bersih: 200 gram\r\nKategori: Teri\r\nKondisi: Kering & siap olah\r\n\r\nCocok untuk kebutuhan dapur rumah tangga maupun usaha kuliner.', 'Teri Jengki berkualitas dengan ukuran sedang, rasa gurih khas, dan tekstur renyah setelah digoreng. Cocok untuk sambal, tumisan, dan berbagai olahan lezat lainnya.', '20000.00', 150, 200, 'products/0X3Qwdszb0uCeUXWOjUtGSCMjazsy9fMKd1NkSG8.jpg', 1, 0, '2026-02-24 05:53:58', '2026-02-24 05:53:58', NULL),
(15, 9, 'Cumi - cumi', 'cumi-cumi', 'Cumi-cumi kering berkualitas yang diproses secara higienis untuk menjaga rasa, tekstur, dan kesegarannya. Memiliki aroma khas laut yang tidak menyengat serta warna alami yang menandakan kualitas terbaik.\r\n\r\nCocok diolah menjadi berbagai hidangan favorit seperti sambal cumi pedas, tumis cumi hitam, campuran nasi goreng, atau dimasak dengan bumbu balado. Teksturnya kenyal dan gurih sehingga menambah cita rasa pada setiap masakan.\r\n\r\nDikemas dengan baik untuk menjaga kebersihan dan kualitas produk hingga sampai ke tangan Anda.\r\n\r\nBerat bersih: 250 gram\r\nKategori: Cumi-cumi\r\nKondisi: Kering & siap olah\r\n\r\nSimpan di tempat sejuk dan kering agar kualitas tetap terjaga.', 'Cumi-cumi kering pilihan dengan rasa gurih alami dan tekstur kenyal. Cocok untuk berbagai olahan seperti sambal cumi, tumisan, hingga camilan.', '50000.00', 30, 250, 'products/eBSUttI3eV1CHfJTm1lTH7vC7ggudESEMprIURCF.jpg', 1, 0, '2026-02-24 05:55:35', '2026-02-24 05:55:35', NULL),
(16, 8, 'Ikan asin tanjan', 'ikan-asin-tanjan', 'Ikan Asin Tanjan merupakan ikan pilihan yang diawetkan dengan proses penggaraman dan pengeringan secara higienis sehingga menghasilkan cita rasa asin yang khas dan tahan lama. Memiliki tekstur daging yang padat serta aroma khas ikan asin yang menggugah selera.\r\n\r\nSangat cocok disajikan sebagai lauk pendamping nasi hangat, digoreng kering, atau diolah menjadi tumisan, sambal, maupun campuran sayur. Dengan rasa gurih dan asin yang seimbang, ikan asin ini menjadi favorit untuk hidangan rumahan maupun usaha kuliner.\r\n\r\nDikemas rapi untuk menjaga kualitas dan kebersihan produk hingga sampai ke tangan Anda.\r\n\r\nBerat bersih: 200 gram\r\nKategori: Ikan Asin\r\nKondisi: Kering & siap olah\r\n\r\nSimpan di tempat kering dan tertutup agar kualitas tetap terjaga.', 'Ikan Asin Tanjan dengan rasa asin gurih yang pas dan tekstur padat. Cocok digoreng atau diolah menjadi berbagai masakan tradisional yang menggugah selera.', '25000.00', 100, 200, 'products/hTANt3YZCHJjIgA07Ges7VPUUXVSdVPcOhbK83Ys.jpg', 1, 0, '2026-02-24 05:56:14', '2026-02-24 05:56:14', NULL),
(17, 8, 'Ikan asin kembung', 'ikan-asin-kembung', 'Ikan Asin Kembung dibuat dari ikan kembung pilihan yang diawetkan melalui proses penggaraman dan pengeringan secara higienis. Proses ini menghasilkan cita rasa asin yang khas, aroma yang menggugah selera, serta tekstur daging yang padat dan tidak mudah hancur saat dimasak.\r\n\r\nIkan asin ini sangat cocok digoreng hingga kering dan disajikan dengan nasi hangat dan sambal, atau diolah menjadi tumisan, balado, maupun campuran sayur. Rasa gurih alaminya membuat hidangan sederhana terasa lebih nikmat.\r\n\r\nDikemas dengan baik untuk menjaga kualitas dan kebersihan produk hingga sampai ke tangan Anda.\r\n\r\nBerat bersih: 200 gram\r\nKategori: Ikan Asin\r\nKondisi: Kering & siap olah\r\n\r\nSimpan di tempat kering dan tertutup agar tetap segar dan tahan lama.', 'Ikan Asin Kembung berkualitas dengan rasa asin gurih yang pas dan daging yang padat. Cocok digoreng kering atau diolah menjadi berbagai masakan tradisional.', '35000.00', 100, 200, 'products/GwbVdfXibmGDRGe1OACIb0fxgLZGKkszdqT1Owo7.jpg', 1, 0, '2026-02-24 05:56:53', '2026-02-24 05:56:53', NULL),
(18, 8, 'Ikan asin petek', 'ikan-asin-petek', 'Ikan Asin Petek merupakan ikan petek pilihan yang diawetkan melalui proses penggaraman dan pengeringan secara higienis. Menghasilkan cita rasa asin yang khas, aroma yang menggugah selera, serta tekstur yang renyah saat digoreng.\r\n\r\nIkan asin ini sangat cocok disajikan sebagai lauk pendamping nasi hangat, terutama jika dipadukan dengan sambal dan lalapan. Selain digoreng kering, Ikan Asin Petek juga dapat diolah menjadi tumisan pedas, balado, atau campuran sayur untuk menambah cita rasa masakan.\r\n\r\nDikemas dengan baik untuk menjaga kebersihan dan kualitas produk hingga sampai ke tangan Anda.\r\n\r\nBerat bersih: 250 gram\r\nKategori: Ikan Asin\r\nKondisi: Kering & siap olah\r\n\r\nSimpan di tempat kering dan tertutup agar kualitas tetap terjaga dan tahan lebih lama.', 'Ikan Asin Petek dengan rasa asin gurih khas dan tekstur renyah setelah digoreng. Cocok sebagai lauk sederhana yang nikmat dan menggugah selera.', '10000.00', 100, 250, 'products/Y8pyMmx6i5eFYdb1bUgQJUDiRVQALNIcKjTezkLo.jpg', 1, 0, '2026-02-24 05:57:41', '2026-02-24 05:57:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shipping_addresses`
--

CREATE TABLE `shipping_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_addresses`
--

INSERT INTO `shipping_addresses` (`id`, `order_id`, `recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `created_at`, `updated_at`) VALUES
(5, 5, 'daffa', '081233216632', 'Jl. Kedondong - Gedung Tataan/Jl. Padang Cermin - Gedong Tata', 'Bandar Lampung', 'Lampung', '35366', '2026-02-04 17:55:46', '2026-02-04 17:55:46'),
(6, 6, 'daffa', '081233216632', 'Jl. Kedondong - Gedung Tataan/Jl. Padang Cermin - Gedong Tata', 'Bandar Lampung', 'Lampung', '35366', '2026-02-04 17:56:04', '2026-02-04 17:56:04'),
(7, 7, 'daffa', '081233216632', 'Jl. Kedondong - Gedung Tataan/Jl. Padang Cermin - Gedong Tata', 'Bandar Lampung', 'Lampung', '35366', '2026-02-12 09:34:18', '2026-02-12 09:34:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin KUB Bahari', 'admin@kubbahari.com', '2026-01-25 17:51:05', '$2y$12$nkd2gegg5K6ryaSEtMHdEOG6Xp7w44UsKoYSQ6BB2o6LN3bKMndWi', 'admin', '081234567890', NULL, NULL, '2026-01-25 17:51:05', '2026-01-25 17:51:05'),
(2, 'Customer Demo', 'customer@example.com', '2026-01-25 17:51:05', '$2y$12$khV/.rww76N22ubRarqlVuavXI4aLBS/4IqtDN7mGoB59j9CEYu/6', 'customer', '081234567891', NULL, NULL, '2026-01-25 17:51:05', '2026-01-25 17:51:05'),
(7, 'daffa', 'daffa@gmail.com', NULL, '$2y$10$et.VcnK8dI3JnMCg9KZVj.7TAlILb2ZCMmpOEuX.TZRe9t7lFJgey', 'customer', '081233216632', NULL, NULL, '2026-02-04 17:54:42', '2026-02-04 17:54:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carts_user_id_unique` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`,`product_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_status_index` (`user_id`,`status`),
  ADD KEY `orders_order_number_index` (`order_number`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_logs_order_id_foreign` (`order_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_is_active_index` (`category_id`,`is_active`),
  ADD KEY `products_slug_index` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipping_addresses_order_id_unique` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payment_logs`
--
ALTER TABLE `payment_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD CONSTRAINT `payment_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  ADD CONSTRAINT `shipping_addresses_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
