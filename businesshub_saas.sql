-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 04, 2026 at 07:11 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `businesshub_saas`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `audience` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_created_by_foreign` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_tenant_id_created_at_index` (`tenant_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `tenant_id`, `user_id`, `action`, `description`, `subject_type`, `subject_id`, `properties`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'tenant.registered', 'Business Acme Retail registered on plan Professional', 'App\\Models\\Tenant', 1, NULL, '127.0.0.1', 'Symfony', '2026-12-04 11:13:43', '2026-12-04 11:13:43'),
(2, NULL, NULL, 'tenant.registered', 'Business Nova Traders registered on plan Starter', 'App\\Models\\Tenant', 2, NULL, '127.0.0.1', 'Symfony', '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(3, NULL, 1, 'auth.login', 'User signed in', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', '2026-12-04 11:33:03', '2026-12-04 11:33:03'),
(4, NULL, 1, 'auth.login', 'User signed in', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', '2026-12-04 11:33:31', '2026-12-04 11:33:31'),
(5, 1, 3, 'auth.login', 'User signed in', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', '2026-12-04 11:34:01', '2026-12-04 11:34:01'),
(8, NULL, 1, 'auth.login', 'User signed in', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 13:06:30', '2026-12-04 13:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  KEY `blog_posts_user_id_foreign` (`user_id`),
  KEY `blog_posts_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `user_id`, `title`, `slug`, `category`, `excerpt`, `body`, `cover_image`, `status`, `published_at`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Five inventory habits that save small retailers thousands', 'five-inventory-habits-that-save-small-retailers-thousands', 'Inventory', 'Stockouts and dead stock are expensive. These five habits make inventory predictable without hiring a consultant.', '<p>Inventory is where most small businesses quietly lose money. Not in dramatic ways — in small, repeated ways: a bestseller out of stock for three days, a pallet of packaging that never moves, a supplier invoice that does not match the delivery.</p>\n<h2>1. Set reorder points, not gut feelings</h2>\n<p>For every active product, define a stock alert level based on how many units you sell in the time it takes to restock. BusinessHub highlights products at or below that level on your dashboard.</p>\n<h2>2. Count your bestsellers weekly</h2>\n<p>You do not need a full stocktake every week. Count your top twenty products. That is usually where 80% of your margin lives.</p>\n<h2>3. Record every movement</h2>\n<p>Transfers, returns, damages and samples all change the truth. If a movement is not recorded, your average cost and profit reports drift.</p>\n<h2>4. Separate locations early</h2>\n<p>If you sell from a shop and store stock at home, treat them as two warehouses from day one. Moving stock between them should be a transfer, not a mystery.</p>\n<h2>5. Review dead stock monthly</h2>\n<p>Sort products by last sale date. Anything with no movement in 90 days gets a decision: discount it, bundle it, or stop reordering it.</p>\n<p>The compounding effect of these habits is enormous. Start with reorder points this week.</p>', NULL, 'published', '2026-11-28 11:13:40', 'Five inventory habits that save small retailers thousands', 'Stockouts and dead stock are expensive. These five habits make inventory predictable without hiring a consultant.', '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(2, NULL, 'A simple month-end close for businesses without a finance team', 'a-simple-month-end-close-for-businesses-without-a-finance-team', 'Finance', 'You do not need a 40-page checklist. You need five repeatable steps and a calm afternoon.', '<p>Month-end close has a reputation for being painful. For most small businesses, it can be a two-hour routine if you set it up once.</p>\n<h2>Step 1 — Reconcile cash</h2>\n<p>Open each cash register and compare the counted balance with the system balance. Investigate any difference the same day; small gaps become habits.</p>\n<h2>Step 2 — Clear customer dues</h2>\n<p>Review unpaid and partially paid sales. Send reminders, record payments, and flag anything older than your credit terms.</p>\n<h2>Step 3 — Match supplier invoices</h2>\n<p>Compare purchase totals with supplier statements. Record missing bills now, not next quarter.</p>\n<h2>Step 4 — Categorise expenses</h2>\n<p>An uncategorised expense is an invisible expense. Assign every receipt to a category so profit and loss tells the truth.</p>\n<h2>Step 5 — Read three numbers</h2>\n<p>Gross profit, operating expenses and net cash movement. You do not need twenty metrics to run a healthy business.</p>\n<p>BusinessHub\'s finance dashboard calculates all three automatically once your records are current.</p>', NULL, 'published', '2026-11-22 11:13:40', 'A simple month-end close for businesses without a finance team', 'You do not need a 40-page checklist. You need five repeatable steps and a calm afternoon.', '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(3, NULL, 'Why tenant isolation matters in a multi-tenant SaaS', 'why-tenant-isolation-matters-in-a-multi-tenant-saas', 'Engineering', 'Multi-tenancy makes SaaS affordable. Doing it safely is a design decision, not an afterthought.', '<p>Every affordable SaaS product is, at some level, sharing infrastructure between customers. The question is not whether to share, but how to prevent one customer from ever seeing another customer\'s data.</p>\n<h2>Defence in depth</h2>\n<p>At BusinessHub we use layered isolation: a tenant context resolved from the authenticated user, global Eloquent scopes that filter every query, explicit tenant identifiers on writes, and authorisation checks on every route.</p>\n<h2>Test the boundary, not just the feature</h2>\n<p>Feature tests that only check the happy path miss the dangerous cases. We write tests that attempt to read and modify another tenant\'s records and assert that access is denied.</p>\n<h2>Audit the exceptions</h2>\n<p>Platform staff occasionally need cross-tenant visibility for support. Those actions are permission-gated, logged, and time-bound rather than ambient superpowers.</p>\n<p>Isolation is not a feature you ship. It is a property you maintain.</p>', NULL, 'published', '2026-11-16 11:13:40', 'Why tenant isolation matters in a multi-tenant SaaS', 'Multi-tenancy makes SaaS affordable. Doing it safely is a design decision, not an afterthought.', '2026-12-04 11:13:40', '2026-12-04 11:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
CREATE TABLE IF NOT EXISTS `brands` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_tenant_id_slug_unique` (`tenant_id`,`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `tenant_id`, `name`, `slug`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Northwind', 'northwind', NULL, 1, '2026-12-04 11:13:43', '2026-12-04 11:13:43', NULL),
(2, 1, 'Aurora', 'aurora', NULL, 1, '2026-12-04 11:13:43', '2026-12-04 11:13:43', NULL),
(3, 1, 'Everly', 'everly', NULL, 1, '2026-12-04 11:13:43', '2026-12-04 11:13:43', NULL),
(4, 1, 'Kestrel', 'kestrel', NULL, 1, '2026-12-04 11:13:43', '2026-12-04 11:13:43', NULL),
(5, 1, 'Lumen', 'lumen', NULL, 1, '2026-12-04 11:13:43', '2026-12-04 11:13:43', NULL),
(6, 2, 'Northwind', 'northwind', NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(7, 2, 'Aurora', 'aurora', NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(8, 2, 'Everly', 'everly', NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(9, 2, 'Kestrel', 'kestrel', NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(10, 2, 'Lumen', 'lumen', NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('businesshub_saas_cache_5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796411246),
('businesshub_saas_cache_5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796411246;', 1796411246),
('businesshub_saas_cache_system_settings', 'a:18:{s:13:\"platform_name\";s:11:\"BusinessHub\";s:7:\"tagline\";s:54:\"Run your entire business from one beautiful workspace.\";s:13:\"support_email\";s:24:\"support@businesshub.test\";s:11:\"sales_email\";s:22:\"sales@businesshub.test\";s:13:\"contact_phone\";s:17:\"+1 (555) 019-2830\";s:15:\"contact_address\";s:53:\"120 Market Street, Suite 400, San Francisco, CA 94105\";s:12:\"footer_about\";s:156:\"BusinessHub is the all-in-one business management platform for retail, wholesale and service businesses. Sell, stock, account and grow — all in one place.\";s:12:\"facebook_url\";s:20:\"https://facebook.com\";s:11:\"twitter_url\";s:19:\"https://twitter.com\";s:12:\"linkedin_url\";s:20:\"https://linkedin.com\";s:13:\"instagram_url\";s:21:\"https://instagram.com\";s:16:\"default_currency\";s:3:\"USD\";s:15:\"currency_symbol\";s:1:\"$\";s:17:\"grace_period_days\";s:1:\"7\";s:18:\"default_trial_days\";s:2:\"14\";s:10:\"meta_title\";s:55:\"BusinessHub — All-in-one business management platform\";s:16:\"meta_description\";s:144:\"Manage sales, purchases, inventory, customers, employees and finances from one secure multi-tenant platform. Start your free 14-day trial today.\";s:16:\"maintenance_mode\";s:1:\"0\";}', 2111764422);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_registers`
--

DROP TABLE IF EXISTS `cash_registers`;
CREATE TABLE IF NOT EXISTS `cash_registers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `opening_balance` decimal(14,2) NOT NULL DEFAULT '0.00',
  `current_balance` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cash_registers_tenant_id_foreign` (`tenant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_registers`
--

INSERT INTO `cash_registers` (`id`, `tenant_id`, `name`, `opening_balance`, `current_balance`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Main Cash Register', 0.00, -4375.00, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:49'),
(2, 2, 'Main Cash Register', 0.00, -4375.00, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `cash_transactions`
--

DROP TABLE IF EXISTS `cash_transactions`;
CREATE TABLE IF NOT EXISTS `cash_transactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `cash_register_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `reference_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint UNSIGNED DEFAULT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cash_transactions_tenant_id_foreign` (`tenant_id`),
  KEY `cash_transactions_cash_register_id_foreign` (`cash_register_id`),
  KEY `cash_transactions_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_tenant_id_slug_unique` (`tenant_id`,`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `tenant_id`, `parent_id`, `name`, `slug`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, 'General', 'general', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(2, 2, NULL, 'General', 'general', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

DROP TABLE IF EXISTS `cms_pages`;
CREATE TABLE IF NOT EXISTS `cms_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `show_in_footer` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `slug`, `title`, `content`, `meta_title`, `meta_description`, `is_published`, `show_in_footer`, `created_at`, `updated_at`) VALUES
(1, 'about', 'About BusinessHub', '<p class=\"lead\">We started BusinessHub because too many great businesses were being held back by spreadsheets, disconnected tools and paperwork.</p>\n<h2>Our mission</h2>\n<p>Give every business — from a single shop to a multi-warehouse distributor — the same calibre of operational software that large enterprises take for granted. No consultants. No six-month rollout. Just a workspace that makes sense from day one.</p>\n<h2>What we believe</h2>\n<ul>\n<li><strong>Clarity beats complexity.</strong> Software should make the next right action obvious.</li>\n<li><strong>Your data is yours.</strong> Export anything, any time, without asking permission.</li>\n<li><strong>Security is a feature.</strong> Tenant isolation, audit trails and role-based access are built in, not bolted on.</li>\n<li><strong>Support should be human.</strong> Real people, quick answers, no ticket ping-pong.</li>\n</ul>\n<h2>Where we are going</h2>\n<p>We are building the operating system for small business: point of sale, inventory, purchasing, accounting, people and customer relationships — connected by default, delightful by design.</p>', 'About BusinessHub — Our mission', 'We build practical software that helps small and medium businesses run smoother, sell more and sleep better.', 1, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(2, 'terms', 'Terms of Service', '<p class=\"text-muted\">Last updated: January 2026</p>\n<h2>1. Agreement</h2>\n<p>These Terms of Service (\"Terms\") govern your access to and use of BusinessHub (\"the Service\"). By creating an account you agree to these Terms on behalf of yourself and the business you represent.</p>\n<h2>2. Accounts</h2>\n<p>You are responsible for safeguarding your credentials and for all activity under your workspace. You must provide accurate business information and keep it current. We may suspend accounts that violate these Terms or applicable law.</p>\n<h2>3. Subscriptions and billing</h2>\n<p>Paid plans are billed in advance on a monthly or yearly cycle. Trials are free for the stated period. Unless cancelled before renewal, subscriptions renew automatically. Prices are exclusive of applicable taxes.</p>\n<h2>4. Acceptable use</h2>\n<p>You may not use the Service to infringe intellectual property, distribute malware, attempt to breach tenant isolation, or resell access without written permission. We may investigate and act on suspected abuse.</p>\n<h2>5. Data ownership</h2>\n<p>You own the business data you enter. You grant us a limited licence to store, process and transmit it solely to operate the Service. You can export your data at any time.</p>\n<h2>6. Availability</h2>\n<p>We work hard to keep the Service available, but it is provided \"as is\" without warranties of uninterrupted or error-free operation. Planned maintenance is communicated in advance where practical.</p>\n<h2>7. Limitation of liability</h2>\n<p>To the maximum extent permitted by law, our aggregate liability is limited to the fees you paid in the twelve months preceding a claim. We are not liable for indirect or consequential losses.</p>\n<h2>8. Termination</h2>\n<p>You may cancel at any time. We may terminate for material breach. On termination, your workspace becomes read-only for 30 days, after which data may be permanently deleted.</p>\n<h2>9. Contact</h2>\n<p>Questions about these Terms? Email <a href=\"mailto:legal@businesshub.test\">legal@businesshub.test</a>.</p>', 'Terms of Service — BusinessHub', 'The terms that govern your use of the BusinessHub platform.', 1, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(3, 'privacy', 'Privacy Policy', '<p class=\"text-muted\">Last updated: January 2026</p>\n<h2>1. Information we collect</h2>\n<p>We collect account information (name, email, business details), billing information processed by our payment providers, usage data, and the business records you choose to store in the platform.</p>\n<h2>2. How we use information</h2>\n<p>To provide and secure the Service, process payments, send transactional email, provide support, improve the product, and meet legal obligations. We do not sell your personal data.</p>\n<h2>3. Tenant isolation</h2>\n<p>Each business workspace is logically isolated. Application-level tenant scopes and authorisation checks ensure users only access records belonging to their own workspace.</p>\n<h2>4. Cookies</h2>\n<p>We use essential cookies for authentication and CSRF protection, and optional analytics cookies to understand product usage. You can control non-essential cookies through your browser.</p>\n<h2>5. Data retention</h2>\n<p>We retain business data while your account is active and for up to 30 days after cancellation. Billing records may be retained longer where required by law.</p>\n<h2>6. Security</h2>\n<p>Passwords are hashed with modern algorithms, traffic is encrypted in transit, uploads are validated, and administrative actions are logged. No system is perfectly secure, so we continuously review our controls.</p>\n<h2>7. Your rights</h2>\n<p>You may request access, correction, export or deletion of your personal data by emailing <a href=\"mailto:privacy@businesshub.test\">privacy@businesshub.test</a>.</p>\n<h2>8. Sub-processors</h2>\n<p>We use reputable hosting, email and payment providers. A current list is available on request.</p>', 'Privacy Policy — BusinessHub', 'How BusinessHub collects, uses and protects your data.', 1, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(4, 'refund-policy', 'Refund Policy', '<h2>Free trials</h2>\n<p>Every paid plan begins with a free trial. You will not be charged during the trial, and you can cancel at any time before it ends.</p>\n<h2>Monthly subscriptions</h2>\n<p>Monthly subscriptions are billed in advance and are generally non-refundable. If you cancel, you retain access until the end of the paid period.</p>\n<h2>Yearly subscriptions</h2>\n<p>Yearly subscriptions may be refunded on a pro-rata basis within 14 days of purchase, less any payment processing fees, provided the account has not violated our Terms.</p>\n<h2>Billing errors</h2>\n<p>If you believe you were charged in error, contact us within 30 days and we will investigate promptly. Confirmed errors are refunded in full to the original payment method.</p>\n<h2>How to request a refund</h2>\n<p>Email <a href=\"mailto:billing@businesshub.test\">billing@businesshub.test</a> with your workspace name, invoice number and reason. We respond within two business days.</p>', 'Refund Policy — BusinessHub', 'When and how BusinessHub subscriptions can be refunded.', 1, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(5, 'cookie-policy', 'Cookie Policy', '<h2>Essential cookies</h2>\n<p>Required for signing in, keeping your session secure and protecting forms against cross-site request forgery. These cannot be disabled.</p>\n<h2>Preference cookies</h2>\n<p>Remember choices such as dark mode and sidebar state so the interface feels consistent between visits.</p>\n<h2>Analytics cookies</h2>\n<p>Optional, privacy-respecting measurements that help us understand which features are used and where people get stuck.</p>\n<h2>Managing cookies</h2>\n<p>You can clear or block cookies in your browser settings. Blocking essential cookies will prevent you from signing in.</p>', 'Cookie Policy — BusinessHub', 'How BusinessHub uses cookies and similar technologies.', 1, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE IF NOT EXISTS `coupons` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percentage',
  `value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_uses` int UNSIGNED DEFAULT NULL,
  `used_count` int UNSIGNED NOT NULL DEFAULT '0',
  `valid_from` timestamp NULL DEFAULT NULL,
  `valid_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
CREATE TABLE IF NOT EXISTS `coupon_usages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `subscription_id` bigint UNSIGNED DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `used_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `coupon_usages_coupon_id_foreign` (`coupon_id`),
  KEY `coupon_usages_tenant_id_foreign` (`tenant_id`),
  KEY `coupon_usages_subscription_id_foreign` (`subscription_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `customer_group_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_balance` decimal(14,2) NOT NULL DEFAULT '0.00',
  `credit_limit` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_customer_group_id_foreign` (`customer_group_id`),
  KEY `customers_tenant_id_name_index` (`tenant_id`,`name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `tenant_id`, `customer_group_id`, `name`, `email`, `phone`, `company`, `address`, `city`, `country`, `opening_balance`, `credit_limit`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'Olivia Bennett', 'olivia@example.com', '+1 555 0101', 'Bennett Studio', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(2, 1, 1, 'Marcus Chen', 'marcus@example.com', '+1 555 0102', 'Chen & Co.', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(3, 1, 1, 'Sofia Alvarez', 'sofia@example.com', '+1 555 0103', 'Alvarez Café', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(4, 1, 1, 'Ethan Brooks', 'ethan@example.com', '+1 555 0104', 'Brooks Fitness', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(5, 1, 1, 'Amara Osei', 'amara@example.com', '+1 555 0105', 'Osei Design', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(6, 1, 1, 'Liam Parker', 'liam@example.com', '+1 555 0106', 'Parker Offices', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(7, 1, 1, 'Walk-in Customer', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(8, 2, 2, 'Olivia Bennett', 'olivia@example.com', '+1 555 0101', 'Bennett Studio', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(9, 2, 2, 'Marcus Chen', 'marcus@example.com', '+1 555 0102', 'Chen & Co.', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(10, 2, 2, 'Sofia Alvarez', 'sofia@example.com', '+1 555 0103', 'Alvarez Café', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(11, 2, 2, 'Ethan Brooks', 'ethan@example.com', '+1 555 0104', 'Brooks Fitness', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(12, 2, 2, 'Amara Osei', 'amara@example.com', '+1 555 0105', 'Osei Design', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(13, 2, 2, 'Liam Parker', 'liam@example.com', '+1 555 0106', 'Parker Offices', NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(14, 2, 2, 'Walk-in Customer', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_groups`
--

DROP TABLE IF EXISTS `customer_groups`;
CREATE TABLE IF NOT EXISTS `customer_groups` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_percent` decimal(6,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_groups_tenant_id_foreign` (`tenant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_groups`
--

INSERT INTO `customer_groups` (`id`, `tenant_id`, `name`, `discount_percent`, `created_at`, `updated_at`) VALUES
(1, 1, 'General', 0.00, '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(2, 2, 'General', 0.00, '2026-12-04 11:13:50', '2026-12-04 11:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

DROP TABLE IF EXISTS `email_templates`;
CREATE TABLE IF NOT EXISTS `email_templates` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_templates_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `key`, `name`, `subject`, `body`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'welcome', 'Welcome email', 'Welcome to {{ platform }}', '<p>Hi {{ name }},</p><p>Welcome to {{ platform }}! Your workspace <strong>{{ business }}</strong> is ready.</p><p><a href=\"{{ url }}\">Open your dashboard</a></p>', 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(2, 'trial_ending', 'Trial ending reminder', 'Your {{ platform }} trial ends in {{ days }} days', '<p>Hi {{ name }},</p><p>Your trial for {{ business }} ends in {{ days }} days. Choose a plan to keep full access.</p><p><a href=\"{{ url }}\">Choose a plan</a></p>', 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(3, 'payment_received', 'Payment receipt', 'Payment received — {{ platform }}', '<p>Hi {{ name }},</p><p>We received your payment of {{ amount }} for invoice {{ invoice }}.</p><p>Thank you for your business.</p>', 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(4, 'invoice_created', 'Invoice notification', 'Invoice {{ invoice }} from {{ platform }}', '<p>Hi {{ name }},</p><p>Invoice {{ invoice }} for {{ amount }} has been issued. You can view it in your billing area.</p>', 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(5, 'subscription_cancelled', 'Cancellation confirmation', 'Your subscription has been cancelled', '<p>Hi {{ name }},</p><p>Your subscription for {{ business }} has been cancelled. You will keep access until {{ date }}.</p>', 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(6, 'password_reset', 'Password reset', 'Reset your password', '<p>Hi {{ name }},</p><p>Use the link below to reset your password. It expires in 60 minutes.</p><p><a href=\"{{ url }}\">Reset password</a></p>', 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `employee_no` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `salary` decimal(14,2) DEFAULT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_tenant_id_employee_no_unique` (`tenant_id`,`employee_no`),
  KEY `employees_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `tenant_id`, `user_id`, `employee_no`, `designation`, `department`, `joining_date`, `salary`, `phone`, `address`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 3, 'EMP-0001', 'Business Owner', NULL, '2026-12-04', NULL, '+1 555 0100', NULL, 1, '2026-12-04 11:13:41', '2026-12-04 11:13:41', NULL),
(2, 2, 4, 'EMP-0001', 'Business Owner', NULL, '2026-12-04', NULL, '+44 20 7946 0102', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `expense_category_id` bigint UNSIGNED DEFAULT NULL,
  `warehouse_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `reference_no` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expense_date` date NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_expense_category_id_foreign` (`expense_category_id`),
  KEY `expenses_warehouse_id_foreign` (`warehouse_id`),
  KEY `expenses_user_id_foreign` (`user_id`),
  KEY `expenses_tenant_id_expense_date_index` (`tenant_id`,`expense_date`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `tenant_id`, `expense_category_id`, `warehouse_id`, `user_id`, `reference_no`, `expense_date`, `amount`, `payment_method`, `note`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 3, 'EXP-5VS5SIBY', '2026-11-09', 1200.00, 'cash', 'Rent expense', '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(2, 1, 2, 1, 3, 'EXP-VLQXYZEK', '2026-11-16', 240.00, 'cash', 'Utilities expense', '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(3, 1, 5, 1, 3, 'EXP-NJYMCBFJ', '2026-11-25', 380.00, 'cash', 'Marketing expense', '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(4, 1, 3, 1, 3, 'EXP-QIUFUEAD', '2026-11-04', 2400.00, 'cash', 'Salaries expense', '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(5, 1, 4, 1, 3, 'EXP-OZ64ZKPT', '2026-11-30', 95.00, 'cash', 'Transport expense', '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(6, 1, 6, 1, 3, 'EXP-MRTJ5LWO', '2026-12-02', 60.00, 'cash', 'Miscellaneous expense', '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(7, 2, 7, 2, 4, 'EXP-BZADX5JS', '2026-11-09', 1200.00, 'cash', 'Rent expense', '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(8, 2, 8, 2, 4, 'EXP-YZMZTCME', '2026-11-16', 240.00, 'cash', 'Utilities expense', '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(9, 2, 11, 2, 4, 'EXP-ONRVCKHH', '2026-11-25', 380.00, 'cash', 'Marketing expense', '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(10, 2, 9, 2, 4, 'EXP-BOVPQSIM', '2026-11-04', 2400.00, 'cash', 'Salaries expense', '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(11, 2, 10, 2, 4, 'EXP-OFU0PFOJ', '2026-11-30', 95.00, 'cash', 'Transport expense', '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(12, 2, 12, 2, 4, 'EXP-A33AUKMZ', '2026-12-02', 60.00, 'cash', 'Miscellaneous expense', '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

DROP TABLE IF EXISTS `expense_categories`;
CREATE TABLE IF NOT EXISTS `expense_categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expense_categories_tenant_id_foreign` (`tenant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `tenant_id`, `name`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Rent', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(2, 1, 'Utilities', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(3, 1, 'Salaries', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(4, 1, 'Transport', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(5, 1, 'Marketing', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(6, 1, 'Miscellaneous', NULL, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(7, 2, 'Rent', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(8, 2, 'Utilities', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(9, 2, 'Salaries', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(10, 2, 'Transport', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(11, 2, 'Marketing', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(12, 2, 'Miscellaneous', NULL, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Is there a free plan?', 'Yes. The Free plan is free forever and includes one user, 50 products and the core sales and purchase workflow. It is a great way to try BusinessHub before upgrading.', 'General', 0, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(2, 'Can I change plans later?', 'Absolutely. You can upgrade or downgrade from your billing page at any time. Upgrades take effect immediately; downgrades apply at the next renewal.', 'General', 1, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(3, 'Which payment methods do you support?', 'We support card payments through Stripe, PayPal, SSLCommerz, bKash and Nagad. Bank transfers can be arranged with our billing team and are approved manually.', 'General', 2, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(4, 'Is my data isolated from other businesses?', 'Yes. BusinessHub uses strict tenant isolation at the application layer. Every query is scoped to your workspace and cross-tenant access is blocked and audited.', 'General', 3, 1, '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(5, 'Do you support multiple warehouses?', 'Yes. Starter plans include two warehouses, Professional includes five, and Business and Enterprise support many more. You can transfer stock between locations with full movement history.', 'General', 4, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(6, 'Can my accountant use it?', 'Yes. Assign the Accountant role and they get finance, expense and reporting access without administrative permissions.', 'General', 5, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(7, 'What happens when my trial ends?', 'You receive reminders before the trial ends. If you do not choose a plan, your workspace becomes read-only until you subscribe — your data is never deleted immediately.', 'General', 6, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(8, 'Can I import my existing products?', 'Yes. Download the CSV export, adjust it in a spreadsheet, and import it back. Existing SKUs are updated and new ones are created.', 'General', 7, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(9, 'How do I cancel?', 'Open Billing and choose cancel. You keep access until the end of the current billing period and can resume at any time before it ends.', 'General', 8, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(10, 'Do you offer onboarding help?', 'Business and Enterprise plans include guided onboarding. Every plan has access to our help centre and support team.', 'General', 9, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `financial_transactions`
--

DROP TABLE IF EXISTS `financial_transactions`;
CREATE TABLE IF NOT EXISTS `financial_transactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL,
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint UNSIGNED DEFAULT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `financial_transactions_user_id_foreign` (`user_id`),
  KEY `financial_transactions_tenant_id_transaction_date_index` (`tenant_id`,`transaction_date`),
  KEY `financial_transactions_tenant_id_type_index` (`tenant_id`,`type`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `financial_transactions`
--

INSERT INTO `financial_transactions` (`id`, `tenant_id`, `user_id`, `type`, `category`, `amount`, `payment_method`, `reference_type`, `reference_id`, `description`, `transaction_date`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'payment_received', 'Customer payment', 66.00, 'cash', 'App\\Models\\Sale', 1, 'Payment for sale SINV-010001', '2026-10-29', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(2, 1, 3, 'payment_received', 'Customer payment', 172.00, 'cash', 'App\\Models\\Sale', 2, 'Payment for sale SINV-010002', '2026-11-21', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(3, 1, 3, 'payment_received', 'Customer payment', 86.50, 'cash', 'App\\Models\\Sale', 3, 'Payment for sale SINV-010003', '2026-11-26', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(4, 1, 3, 'payment_received', 'Customer payment', 45.00, 'cash', 'App\\Models\\Sale', 4, 'Payment for sale SINV-010004', '2026-11-18', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(5, 1, 3, 'payment_received', 'Customer payment', 106.50, 'cash', 'App\\Models\\Sale', 6, 'Payment for sale SINV-010006', '2026-10-28', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(6, 1, 3, 'payment_received', 'Customer payment', 28.02, 'cash', 'App\\Models\\Sale', 7, 'Payment for sale SINV-010007', '2026-12-04', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(7, 1, 3, 'payment_received', 'Customer payment', 154.00, 'cash', 'App\\Models\\Sale', 8, 'Payment for sale SINV-010008', '2026-11-08', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(8, 1, 3, 'payment_received', 'Customer payment', 91.30, 'cash', 'App\\Models\\Sale', 9, 'Payment for sale SINV-010009', '2026-10-26', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(9, 1, 3, 'payment_received', 'Customer payment', 140.00, 'cash', 'App\\Models\\Sale', 11, 'Payment for sale SINV-010011', '2026-10-24', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(10, 1, 3, 'payment_received', 'Customer payment', 81.25, 'cash', 'App\\Models\\Sale', 12, 'Payment for sale SINV-010012', '2026-11-24', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(11, 1, 3, 'payment_received', 'Customer payment', 138.70, 'cash', 'App\\Models\\Sale', 13, 'Payment for sale SINV-010013', '2026-10-30', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(12, 1, 3, 'payment_received', 'Customer payment', 165.30, 'cash', 'App\\Models\\Sale', 14, 'Payment for sale SINV-010014', '2026-11-18', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(13, 1, 3, 'payment_received', 'Customer payment', 20.00, 'cash', 'App\\Models\\Sale', 16, 'Payment for sale SINV-010016', '2026-11-24', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(14, 1, 3, 'payment_received', 'Customer payment', 160.50, 'cash', 'App\\Models\\Sale', 17, 'Payment for sale SINV-010017', '2026-12-03', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(15, 1, 3, 'payment_received', 'Customer payment', 30.00, 'cash', 'App\\Models\\Sale', 18, 'Payment for sale SINV-010018', '2026-11-13', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(16, 1, 3, 'payment_received', 'Customer payment', 131.00, 'cash', 'App\\Models\\Sale', 19, 'Payment for sale SINV-010019', '2026-11-23', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(17, 1, 3, 'payment_received', 'Customer payment', 24.23, 'cash', 'App\\Models\\Sale', 21, 'Payment for sale SINV-010021', '2026-12-03', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(18, 1, 3, 'payment_received', 'Customer payment', 140.00, 'cash', 'App\\Models\\Sale', 22, 'Payment for sale SINV-010022', '2026-11-20', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(19, 1, 3, 'payment_received', 'Customer payment', 220.50, 'cash', 'App\\Models\\Sale', 23, 'Payment for sale SINV-010023', '2026-11-12', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(20, 1, 3, 'payment_received', 'Customer payment', 66.00, 'cash', 'App\\Models\\Sale', 24, 'Payment for sale SINV-010024', '2026-11-13', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(21, 1, 3, 'payment_received', 'Customer payment', 189.00, 'cash', 'App\\Models\\Sale', 26, 'Payment for sale SINV-010026', '2026-11-19', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(22, 1, 3, 'expense', 'Rent', 1200.00, 'cash', 'App\\Models\\Expense', 1, 'Rent expense', '2026-11-09', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(23, 1, 3, 'expense', 'Utilities', 240.00, 'cash', 'App\\Models\\Expense', 2, 'Utilities expense', '2026-11-16', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(24, 1, 3, 'expense', 'Marketing', 380.00, 'cash', 'App\\Models\\Expense', 3, 'Marketing expense', '2026-11-25', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(25, 1, 3, 'expense', 'Salaries', 2400.00, 'cash', 'App\\Models\\Expense', 4, 'Salaries expense', '2026-11-04', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(26, 1, 3, 'expense', 'Transport', 95.00, 'cash', 'App\\Models\\Expense', 5, 'Transport expense', '2026-11-30', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(27, 1, 3, 'expense', 'Miscellaneous', 60.00, 'cash', 'App\\Models\\Expense', 6, 'Miscellaneous expense', '2026-12-02', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(28, 2, 4, 'payment_received', 'Customer payment', 124.00, 'cash', 'App\\Models\\Sale', 27, 'Payment for sale SINV-010001', '2026-11-14', '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(29, 2, 4, 'payment_received', 'Customer payment', 155.00, 'cash', 'App\\Models\\Sale', 28, 'Payment for sale SINV-010002', '2026-12-03', '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(30, 2, 4, 'payment_received', 'Customer payment', 10.50, 'cash', 'App\\Models\\Sale', 29, 'Payment for sale SINV-010003', '2026-10-31', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(31, 2, 4, 'payment_received', 'Customer payment', 35.60, 'cash', 'App\\Models\\Sale', 30, 'Payment for sale SINV-010004', '2026-11-06', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(32, 2, 4, 'payment_received', 'Customer payment', 141.00, 'cash', 'App\\Models\\Sale', 32, 'Payment for sale SINV-010006', '2026-10-21', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(33, 2, 4, 'payment_received', 'Customer payment', 184.30, 'cash', 'App\\Models\\Sale', 33, 'Payment for sale SINV-010007', '2026-11-22', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(34, 2, 4, 'payment_received', 'Customer payment', 150.00, 'cash', 'App\\Models\\Sale', 34, 'Payment for sale SINV-010008', '2026-11-17', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(35, 2, 4, 'payment_received', 'Customer payment', 41.50, 'cash', 'App\\Models\\Sale', 35, 'Payment for sale SINV-010009', '2026-12-03', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(36, 2, 4, 'payment_received', 'Customer payment', 45.80, 'cash', 'App\\Models\\Sale', 37, 'Payment for sale SINV-010011', '2026-11-13', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(37, 2, 4, 'payment_received', 'Customer payment', 74.00, 'cash', 'App\\Models\\Sale', 38, 'Payment for sale SINV-010012', '2026-11-16', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(38, 2, 4, 'payment_received', 'Customer payment', 16.50, 'cash', 'App\\Models\\Sale', 39, 'Payment for sale SINV-010013', '2026-11-09', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(39, 2, 4, 'payment_received', 'Customer payment', 221.35, 'cash', 'App\\Models\\Sale', 40, 'Payment for sale SINV-010014', '2026-12-02', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(40, 2, 4, 'payment_received', 'Customer payment', 157.90, 'cash', 'App\\Models\\Sale', 42, 'Payment for sale SINV-010016', '2026-10-25', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(41, 2, 4, 'payment_received', 'Customer payment', 188.00, 'cash', 'App\\Models\\Sale', 43, 'Payment for sale SINV-010017', '2026-10-25', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(42, 2, 4, 'payment_received', 'Customer payment', 91.50, 'cash', 'App\\Models\\Sale', 44, 'Payment for sale SINV-010018', '2026-10-27', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(43, 2, 4, 'payment_received', 'Customer payment', 89.00, 'cash', 'App\\Models\\Sale', 45, 'Payment for sale SINV-010019', '2026-11-29', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(44, 2, 4, 'payment_received', 'Customer payment', 94.53, 'cash', 'App\\Models\\Sale', 47, 'Payment for sale SINV-010021', '2026-11-20', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(45, 2, 4, 'payment_received', 'Customer payment', 95.00, 'cash', 'App\\Models\\Sale', 48, 'Payment for sale SINV-010022', '2026-11-19', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(46, 2, 4, 'payment_received', 'Customer payment', 124.00, 'cash', 'App\\Models\\Sale', 49, 'Payment for sale SINV-010023', '2026-12-01', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(47, 2, 4, 'payment_received', 'Customer payment', 27.25, 'cash', 'App\\Models\\Sale', 50, 'Payment for sale SINV-010024', '2026-11-26', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(48, 2, 4, 'payment_received', 'Customer payment', 262.50, 'cash', 'App\\Models\\Sale', 52, 'Payment for sale SINV-010026', '2026-12-01', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(49, 2, 4, 'expense', 'Rent', 1200.00, 'cash', 'App\\Models\\Expense', 7, 'Rent expense', '2026-11-09', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(50, 2, 4, 'expense', 'Utilities', 240.00, 'cash', 'App\\Models\\Expense', 8, 'Utilities expense', '2026-11-16', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(51, 2, 4, 'expense', 'Marketing', 380.00, 'cash', 'App\\Models\\Expense', 9, 'Marketing expense', '2026-11-25', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(52, 2, 4, 'expense', 'Salaries', 2400.00, 'cash', 'App\\Models\\Expense', 10, 'Salaries expense', '2026-11-04', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(53, 2, 4, 'expense', 'Transport', 95.00, 'cash', 'App\\Models\\Expense', 11, 'Transport expense', '2026-11-30', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(54, 2, 4, 'expense', 'Miscellaneous', 60.00, 'cash', 'App\\Models\\Expense', 12, 'Miscellaneous expense', '2026-12-02', '2026-12-04 11:13:53', '2026-12-04 11:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `subscription_id` bigint UNSIGNED DEFAULT NULL,
  `number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `issued_at` timestamp NOT NULL,
  `due_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_number_unique` (`number`),
  KEY `invoices_tenant_id_foreign` (`tenant_id`),
  KEY `invoices_subscription_id_foreign` (`subscription_id`),
  KEY `invoices_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `tenant_id`, `subscription_id`, `number`, `status`, `subtotal`, `discount`, `tax`, `total`, `currency`, `issued_at`, `due_at`, `paid_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'INV-202612-00001', 'unpaid', 19.00, 0.00, 0.00, 19.00, 'GBP', '2026-12-04 11:13:53', '2026-12-11 11:13:53', NULL, NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_create_tenancy_and_billing_tables', 1),
(5, '2026_01_01_000002_create_catalog_and_inventory_tables', 1),
(6, '2026_01_01_000003_create_sales_and_purchase_tables', 1),
(7, '2026_01_01_000004_create_finance_and_employee_tables', 1),
(8, '2026_01_01_000005_create_support_cms_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  KEY `notifications_notifiable_type_notifiable_id_read_at_index` (`notifiable_type`,`notifiable_id`,`read_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `subscription_id` bigint UNSIGNED DEFAULT NULL,
  `invoice_id` bigint UNSIGNED DEFAULT NULL,
  `gateway` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gateway_reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `payload` json DEFAULT NULL,
  `failure_reason` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_gateway_transaction_id_unique` (`gateway`,`transaction_id`),
  KEY `payments_tenant_id_foreign` (`tenant_id`),
  KEY `payments_subscription_id_foreign` (`subscription_id`),
  KEY `payments_invoice_id_foreign` (`invoice_id`),
  KEY `payments_approved_by_foreign` (`approved_by`),
  KEY `payments_gateway_reference_index` (`gateway_reference`),
  KEY `payments_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `tenant_id`, `subscription_id`, `invoice_id`, `gateway`, `gateway_reference`, `transaction_id`, `amount`, `currency`, `status`, `paid_at`, `payload`, `failure_reason`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 1, 'manual', '728d512e-88e7-4d5b-866e-7a1c4d970719', NULL, 19.00, 'GBP', 'pending', NULL, NULL, NULL, NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Dashboard — View', 'dashboard.view', 'dashboard', 'Allows a user to view dashboard.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(2, 'Products — View', 'products.view', 'products', 'Allows a user to view products.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(3, 'Products — Create', 'products.create', 'products', 'Allows a user to create products.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(4, 'Products — Update', 'products.update', 'products', 'Allows a user to update products.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(5, 'Products — Delete', 'products.delete', 'products', 'Allows a user to delete products.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(6, 'Catalog — Manage', 'catalog.manage', 'catalog', 'Allows a user to manage catalog.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(7, 'Customers — View', 'customers.view', 'customers', 'Allows a user to view customers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(8, 'Customers — Create', 'customers.create', 'customers', 'Allows a user to create customers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(9, 'Customers — Update', 'customers.update', 'customers', 'Allows a user to update customers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(10, 'Customers — Delete', 'customers.delete', 'customers', 'Allows a user to delete customers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(11, 'Suppliers — View', 'suppliers.view', 'suppliers', 'Allows a user to view suppliers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(12, 'Suppliers — Create', 'suppliers.create', 'suppliers', 'Allows a user to create suppliers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(13, 'Suppliers — Update', 'suppliers.update', 'suppliers', 'Allows a user to update suppliers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(14, 'Suppliers — Delete', 'suppliers.delete', 'suppliers', 'Allows a user to delete suppliers.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(15, 'Sales — View', 'sales.view', 'sales', 'Allows a user to view sales.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(16, 'Sales — Create', 'sales.create', 'sales', 'Allows a user to create sales.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(17, 'Sales — Delete', 'sales.delete', 'sales', 'Allows a user to delete sales.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(18, 'Sales — Payment', 'sales.payment', 'sales', 'Allows a user to payment sales.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(19, 'Purchases — View', 'purchases.view', 'purchases', 'Allows a user to view purchases.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(20, 'Purchases — Create', 'purchases.create', 'purchases', 'Allows a user to create purchases.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(21, 'Purchases — Delete', 'purchases.delete', 'purchases', 'Allows a user to delete purchases.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(22, 'Purchases — Payment', 'purchases.payment', 'purchases', 'Allows a user to payment purchases.', '2026-12-04 11:13:35', '2026-12-04 11:13:35'),
(23, 'Inventory — View', 'inventory.view', 'inventory', 'Allows a user to view inventory.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(24, 'Inventory — Manage', 'inventory.manage', 'inventory', 'Allows a user to manage inventory.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(25, 'Expenses — View', 'expenses.view', 'expenses', 'Allows a user to view expenses.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(26, 'Expenses — Create', 'expenses.create', 'expenses', 'Allows a user to create expenses.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(27, 'Expenses — Update', 'expenses.update', 'expenses', 'Allows a user to update expenses.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(28, 'Expenses — Delete', 'expenses.delete', 'expenses', 'Allows a user to delete expenses.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(29, 'Finance — View', 'finance.view', 'finance', 'Allows a user to view finance.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(30, 'Finance — Manage', 'finance.manage', 'finance', 'Allows a user to manage finance.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(31, 'Employees — View', 'employees.view', 'employees', 'Allows a user to view employees.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(32, 'Employees — Manage', 'employees.manage', 'employees', 'Allows a user to manage employees.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(33, 'Reports — View', 'reports.view', 'reports', 'Allows a user to view reports.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(34, 'Settings — Manage', 'settings.manage', 'settings', 'Allows a user to manage settings.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(35, 'Users — Manage', 'users.manage', 'users', 'Allows a user to manage users.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(36, 'Support — View', 'support.view', 'support', 'Allows a user to view support.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(37, 'Support — Create', 'support.create', 'support', 'Allows a user to create support.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(38, 'Subscription — Manage', 'subscription.manage', 'subscription', 'Allows a user to manage subscription.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(39, 'Audit — View', 'audit.view', 'audit', 'Allows a user to view audit.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(40, 'Platform — View', 'platform.tenants.view', 'tenants', 'Allows a user to view tenants.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(41, 'Platform — Manage', 'platform.tenants.manage', 'tenants', 'Allows a user to manage tenants.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(42, 'Platform — View', 'platform.users.view', 'users', 'Allows a user to view users.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(43, 'Platform — Manage', 'platform.users.manage', 'users', 'Allows a user to manage users.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(44, 'Platform — Manage', 'platform.plans.manage', 'plans', 'Allows a user to manage plans.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(45, 'Platform — View', 'platform.subscriptions.view', 'subscriptions', 'Allows a user to view subscriptions.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(46, 'Platform — Manage', 'platform.subscriptions.manage', 'subscriptions', 'Allows a user to manage subscriptions.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(47, 'Platform — View', 'platform.billing.view', 'billing', 'Allows a user to view billing.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(48, 'Platform — Manage', 'platform.billing.manage', 'billing', 'Allows a user to manage billing.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(49, 'Platform — Manage', 'platform.coupons.manage', 'coupons', 'Allows a user to manage coupons.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(50, 'Platform — Manage', 'platform.support.manage', 'support', 'Allows a user to manage support.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(51, 'Platform — Manage', 'platform.cms.manage', 'cms', 'Allows a user to manage cms.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(52, 'Platform — Manage', 'platform.announcements.manage', 'announcements', 'Allows a user to manage announcements.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(53, 'Platform — Manage', 'platform.settings.manage', 'settings', 'Allows a user to manage settings.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(54, 'Platform — View', 'platform.reports.view', 'reports', 'Allows a user to view reports.', '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(55, 'Platform — View', 'platform.audit.view', 'audit', 'Allows a user to view audit.', '2026-12-04 11:13:36', '2026-12-04 11:13:36');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
CREATE TABLE IF NOT EXISTS `permission_role` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 2),
(52, 2),
(54, 2),
(55, 2),
(40, 3),
(42, 3),
(50, 3),
(51, 3),
(52, 3),
(40, 4),
(44, 4),
(45, 4),
(46, 4),
(47, 4),
(48, 4),
(49, 4),
(54, 4),
(1, 5),
(2, 5),
(3, 5),
(4, 5),
(5, 5),
(6, 5),
(7, 5),
(8, 5),
(9, 5),
(10, 5),
(11, 5),
(12, 5),
(13, 5),
(14, 5),
(15, 5),
(16, 5),
(17, 5),
(18, 5),
(19, 5),
(20, 5),
(21, 5),
(22, 5),
(23, 5),
(24, 5),
(25, 5),
(26, 5),
(27, 5),
(28, 5),
(29, 5),
(30, 5),
(31, 5),
(32, 5),
(33, 5),
(34, 5),
(35, 5),
(36, 5),
(37, 5),
(38, 5),
(39, 5),
(1, 6),
(2, 6),
(3, 6),
(4, 6),
(5, 6),
(6, 6),
(7, 6),
(8, 6),
(9, 6),
(10, 6),
(11, 6),
(12, 6),
(13, 6),
(14, 6),
(15, 6),
(16, 6),
(17, 6),
(18, 6),
(19, 6),
(20, 6),
(21, 6),
(22, 6),
(23, 6),
(24, 6),
(25, 6),
(26, 6),
(27, 6),
(28, 6),
(29, 6),
(30, 6),
(31, 6),
(32, 6),
(33, 6),
(34, 6),
(35, 6),
(36, 6),
(37, 6),
(38, 6),
(39, 6);

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

DROP TABLE IF EXISTS `plans`;
CREATE TABLE IF NOT EXISTS `plans` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `monthly_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `yearly_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `trial_days` smallint UNSIGNED NOT NULL DEFAULT '14',
  `max_employees` int UNSIGNED DEFAULT NULL,
  `max_products` int UNSIGNED DEFAULT NULL,
  `max_customers` int UNSIGNED DEFAULT NULL,
  `max_warehouses` int UNSIGNED DEFAULT NULL,
  `storage_limit_mb` int UNSIGNED DEFAULT NULL,
  `features` json DEFAULT NULL,
  `support_level` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Standard',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_popular` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plans_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `slug`, `description`, `monthly_price`, `yearly_price`, `trial_days`, `max_employees`, `max_products`, `max_customers`, `max_warehouses`, `storage_limit_mb`, `features`, `support_level`, `is_active`, `is_popular`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Free', 'free', 'Everything a small business needs to get started with digital bookkeeping.', 0.00, 0.00, 14, 1, 50, 100, 1, 100, '[\"1 user\", \"50 products\", \"100 customers\", \"1 warehouse\", \"Sales & purchases\", \"Basic reports\", \"POS terminal\", \"Email support\"]', 'Community', 1, 0, 1, '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(2, 'Starter', 'starter', 'For growing shops that need more room and richer reporting.', 19.00, 190.00, 14, 3, 500, 1000, 2, 1024, '[\"3 users\", \"500 products\", \"1,000 customers\", \"2 warehouses\", \"Inventory transfers\", \"Profit & loss reports\", \"Expense tracking\", \"Email support\"]', 'Email', 1, 0, 2, '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(3, 'Professional', 'professional', 'The complete toolkit for multi-location retail and distribution teams.', 49.00, 490.00, 14, 10, 5000, 10000, 5, 5120, '[\"10 users\", \"5,000 products\", \"10,000 customers\", \"5 warehouses\", \"Advanced reports\", \"Cash flow & finance\", \"Supplier management\", \"Priority support\", \"Data export\"]', 'Priority', 1, 1, 3, '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(4, 'Business', 'business', 'Built for established companies with large teams and catalogues.', 99.00, 990.00, 14, 50, NULL, NULL, 20, 20480, '[\"50 users\", \"Unlimited products\", \"Unlimited customers\", \"20 warehouses\", \"All reports\", \"Dedicated onboarding\", \"Role-based access\", \"Priority support\"]', 'Priority', 1, 0, 4, '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(5, 'Enterprise', 'enterprise', 'Unlimited scale, custom SLAs and a dedicated success manager.', 299.00, 2990.00, 30, NULL, NULL, NULL, NULL, 102400, '[\"Unlimited users\", \"Unlimited everything\", \"Unlimited warehouses\", \"100 GB storage\", \"Dedicated success manager\", \"Custom SLA\", \"SAML-ready access control\", \"24/7 support\"]', 'Dedicated', 1, 0, 5, '2026-12-04 11:13:38', '2026-12-04 11:13:38');

-- --------------------------------------------------------

--
-- Table structure for table `plan_features`
--

DROP TABLE IF EXISTS `plan_features`;
CREATE TABLE IF NOT EXISTS `plan_features` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `plan_id` bigint UNSIGNED NOT NULL,
  `feature_key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feature_label` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `limit_value` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_included` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plan_features_plan_id_feature_key_unique` (`plan_id`,`feature_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `brand_id` bigint UNSIGNED DEFAULT NULL,
  `unit_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_price` decimal(14,2) NOT NULL DEFAULT '0.00',
  `selling_price` decimal(14,2) NOT NULL DEFAULT '0.00',
  `wholesale_price` decimal(14,2) DEFAULT NULL,
  `tax_rate` decimal(6,2) NOT NULL DEFAULT '0.00',
  `stock_alert_level` decimal(14,3) NOT NULL DEFAULT '0.000',
  `track_stock` tinyint(1) NOT NULL DEFAULT '1',
  `expiry_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_tenant_id_sku_unique` (`tenant_id`,`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_unit_id_foreign` (`unit_id`),
  KEY `products_tenant_id_barcode_index` (`tenant_id`,`barcode`),
  KEY `products_tenant_id_status_index` (`tenant_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `tenant_id`, `category_id`, `brand_id`, `unit_id`, `name`, `slug`, `sku`, `barcode`, `description`, `image`, `purchase_price`, `selling_price`, `wholesale_price`, `tax_rate`, `stock_alert_level`, `track_stock`, `expiry_date`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 1, 'Espresso Beans 1kg', 'espresso-beans-1kg', 'BEV-001', NULL, NULL, NULL, 12.50, 22.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:43', '2026-12-04 11:13:43', NULL),
(2, 1, 1, 2, 1, 'Green Tea Box (50)', 'green-tea-box-50', 'BEV-002', NULL, NULL, NULL, 6.00, 11.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:44', '2026-12-04 11:13:44', NULL),
(3, 1, 1, 3, 1, 'Ceramic Mug 350ml', 'ceramic-mug-350ml', 'HOM-001', NULL, NULL, NULL, 3.20, 8.90, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:44', '2026-12-04 11:13:44', NULL),
(4, 1, 1, 4, 1, 'Glass Water Bottle', 'glass-water-bottle', 'HOM-002', NULL, NULL, NULL, 4.10, 12.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:44', '2026-12-04 11:13:44', NULL),
(5, 1, 1, 5, 1, 'Notebook A5 Hardcover', 'notebook-a5-hardcover', 'STA-001', NULL, NULL, NULL, 2.40, 7.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:44', '2026-12-04 11:13:44', NULL),
(6, 1, 1, 1, 1, 'Gel Pen Pack (10)', 'gel-pen-pack-10', 'STA-002', NULL, NULL, NULL, 1.80, 5.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:44', '2026-12-04 11:13:44', NULL),
(7, 1, 1, 2, 1, 'Desk Organiser', 'desk-organiser', 'OFF-001', NULL, NULL, NULL, 6.40, 15.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:45', '2026-12-04 11:13:45', NULL),
(8, 1, 1, 3, 1, 'Wireless Mouse', 'wireless-mouse', 'OFF-002', NULL, NULL, NULL, 9.80, 24.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:45', '2026-12-04 11:13:45', NULL),
(9, 1, 1, 4, 1, 'USB-C Cable 2m', 'usb-c-cable-2m', 'TEC-001', NULL, NULL, NULL, 3.60, 10.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:45', '2026-12-04 11:13:45', NULL),
(10, 1, 1, 5, 1, 'Bluetooth Speaker', 'bluetooth-speaker', 'TEC-002', NULL, NULL, NULL, 18.00, 42.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:45', '2026-12-04 11:13:45', NULL),
(11, 1, 1, 1, 1, 'Canvas Tote Bag', 'canvas-tote-bag', 'ACC-001', NULL, NULL, NULL, 4.25, 14.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:45', '2026-12-04 11:13:45', NULL),
(12, 1, 1, 2, 1, 'Stainless Lunch Box', 'stainless-lunch-box', 'HOM-003', NULL, NULL, NULL, 7.10, 18.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:45', '2026-12-04 11:13:45', NULL),
(13, 2, 2, 6, 5, 'Espresso Beans 1kg', 'espresso-beans-1kg', 'BEV-001', NULL, NULL, NULL, 12.50, 22.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(14, 2, 2, 7, 5, 'Green Tea Box (50)', 'green-tea-box-50', 'BEV-002', NULL, NULL, NULL, 6.00, 11.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(15, 2, 2, 8, 5, 'Ceramic Mug 350ml', 'ceramic-mug-350ml', 'HOM-001', NULL, NULL, NULL, 3.20, 8.90, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(16, 2, 2, 9, 5, 'Glass Water Bottle', 'glass-water-bottle', 'HOM-002', NULL, NULL, NULL, 4.10, 12.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(17, 2, 2, 10, 5, 'Notebook A5 Hardcover', 'notebook-a5-hardcover', 'STA-001', NULL, NULL, NULL, 2.40, 7.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(18, 2, 2, 6, 5, 'Gel Pen Pack (10)', 'gel-pen-pack-10', 'STA-002', NULL, NULL, NULL, 1.80, 5.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(19, 2, 2, 7, 5, 'Desk Organiser', 'desk-organiser', 'OFF-001', NULL, NULL, NULL, 6.40, 15.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(20, 2, 2, 8, 5, 'Wireless Mouse', 'wireless-mouse', 'OFF-002', NULL, NULL, NULL, 9.80, 24.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(21, 2, 2, 9, 5, 'USB-C Cable 2m', 'usb-c-cable-2m', 'TEC-001', NULL, NULL, NULL, 3.60, 10.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(22, 2, 2, 10, 5, 'Bluetooth Speaker', 'bluetooth-speaker', 'TEC-002', NULL, NULL, NULL, 18.00, 42.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(23, 2, 2, 6, 5, 'Canvas Tote Bag', 'canvas-tote-bag', 'ACC-001', NULL, NULL, NULL, 4.25, 14.00, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(24, 2, 2, 7, 5, 'Stainless Lunch Box', 'stainless-lunch-box', 'HOM-003', NULL, NULL, NULL, 7.10, 18.50, NULL, 0.00, 10.000, 1, NULL, 1, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_tenant_id_foreign` (`tenant_id`),
  KEY `product_images_product_id_foreign` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE IF NOT EXISTS `purchases` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `supplier_id` bigint UNSIGNED DEFAULT NULL,
  `warehouse_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `reference_no` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_date` date NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `paid` decimal(14,2) NOT NULL DEFAULT '0.00',
  `due` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'received',
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchases_tenant_id_reference_no_unique` (`tenant_id`,`reference_no`),
  KEY `purchases_supplier_id_foreign` (`supplier_id`),
  KEY `purchases_warehouse_id_foreign` (`warehouse_id`),
  KEY `purchases_user_id_foreign` (`user_id`),
  KEY `purchases_tenant_id_purchase_date_index` (`tenant_id`,`purchase_date`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `tenant_id`, `supplier_id`, `warehouse_id`, `user_id`, `reference_no`, `purchase_date`, `subtotal`, `discount`, `tax`, `total`, `paid`, `due`, `status`, `note`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 3, 'PUR-01001', '2026-11-13', 447.30, 0.00, 0.00, 447.30, 447.30, 0.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:47', '2026-12-04 11:13:47', NULL),
(2, 1, 1, 1, 3, 'PUR-01002', '2026-11-16', 504.50, 0.00, 0.00, 504.50, 504.50, 0.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:47', '2026-12-04 11:13:48', NULL),
(3, 1, 2, 1, 3, 'PUR-01003', '2026-10-14', 681.40, 0.00, 0.00, 681.40, 681.40, 0.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(4, 1, 1, 1, 3, 'PUR-01004', '2026-11-08', 250.00, 0.00, 0.00, 250.00, 125.00, 125.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(5, 1, 2, 1, 3, 'PUR-01005', '2026-10-08', 737.90, 0.00, 0.00, 737.90, 368.95, 368.95, 'received', 'Seeded purchase order', '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(6, 2, 5, 2, 4, 'PUR-01001', '2026-11-24', 398.40, 0.00, 0.00, 398.40, 398.40, 0.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(7, 2, 6, 2, 4, 'PUR-01002', '2026-10-06', 132.00, 0.00, 0.00, 132.00, 132.00, 0.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(8, 2, 6, 2, 4, 'PUR-01003', '2026-11-04', 258.50, 0.00, 0.00, 258.50, 258.50, 0.00, 'received', 'Seeded purchase order', '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(9, 2, 4, 2, 4, 'PUR-01004', '2026-10-02', 96.25, 0.00, 0.00, 96.25, 48.13, 48.12, 'received', 'Seeded purchase order', '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(10, 2, 4, 2, 4, 'PUR-01005', '2026-11-18', 267.60, 0.00, 0.00, 267.60, 133.80, 133.80, 'received', 'Seeded purchase order', '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
CREATE TABLE IF NOT EXISTS `purchase_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `purchase_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(14,3) NOT NULL,
  `unit_cost` decimal(14,2) NOT NULL,
  `discount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax_rate` decimal(6,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_items_tenant_id_foreign` (`tenant_id`),
  KEY `purchase_items_purchase_id_foreign` (`purchase_id`),
  KEY `purchase_items_product_id_foreign` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `tenant_id`, `purchase_id`, `product_id`, `product_name`, `quantity`, `unit_cost`, `discount`, `tax_rate`, `tax_amount`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Espresso Beans 1kg', 21.000, 12.50, 0.00, 0.00, 0.00, 262.50, '2026-12-04 11:13:47', '2026-12-04 11:13:47'),
(2, 1, 1, 7, 'Desk Organiser', 12.000, 6.40, 0.00, 0.00, 0.00, 76.80, '2026-12-04 11:13:47', '2026-12-04 11:13:47'),
(3, 1, 1, 10, 'Bluetooth Speaker', 6.000, 18.00, 0.00, 0.00, 0.00, 108.00, '2026-12-04 11:13:47', '2026-12-04 11:13:47'),
(4, 1, 2, 1, 'Espresso Beans 1kg', 9.000, 12.50, 0.00, 0.00, 0.00, 112.50, '2026-12-04 11:13:47', '2026-12-04 11:13:47'),
(5, 1, 2, 2, 'Green Tea Box (50)', 24.000, 6.00, 0.00, 0.00, 0.00, 144.00, '2026-12-04 11:13:47', '2026-12-04 11:13:47'),
(6, 1, 2, 3, 'Ceramic Mug 350ml', 10.000, 3.20, 0.00, 0.00, 0.00, 32.00, '2026-12-04 11:13:47', '2026-12-04 11:13:47'),
(7, 1, 2, 10, 'Bluetooth Speaker', 12.000, 18.00, 0.00, 0.00, 0.00, 216.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(8, 1, 3, 2, 'Green Tea Box (50)', 27.000, 6.00, 0.00, 0.00, 0.00, 162.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(9, 1, 3, 10, 'Bluetooth Speaker', 22.000, 18.00, 0.00, 0.00, 0.00, 396.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(10, 1, 3, 11, 'Canvas Tote Bag', 14.000, 4.25, 0.00, 0.00, 0.00, 59.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(11, 1, 3, 12, 'Stainless Lunch Box', 9.000, 7.10, 0.00, 0.00, 0.00, 63.90, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(12, 1, 4, 2, 'Green Tea Box (50)', 17.000, 6.00, 0.00, 0.00, 0.00, 102.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(13, 1, 4, 6, 'Gel Pen Pack (10)', 27.000, 1.80, 0.00, 0.00, 0.00, 48.60, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(14, 1, 4, 12, 'Stainless Lunch Box', 14.000, 7.10, 0.00, 0.00, 0.00, 99.40, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(15, 1, 5, 3, 'Ceramic Mug 350ml', 20.000, 3.20, 0.00, 0.00, 0.00, 64.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(16, 1, 5, 10, 'Bluetooth Speaker', 26.000, 18.00, 0.00, 0.00, 0.00, 468.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(17, 1, 5, 12, 'Stainless Lunch Box', 29.000, 7.10, 0.00, 0.00, 0.00, 205.90, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(18, 2, 6, 14, 'Green Tea Box (50)', 8.000, 6.00, 0.00, 0.00, 0.00, 48.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(19, 2, 6, 18, 'Gel Pen Pack (10)', 26.000, 1.80, 0.00, 0.00, 0.00, 46.80, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(20, 2, 6, 20, 'Wireless Mouse', 24.000, 9.80, 0.00, 0.00, 0.00, 235.20, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(21, 2, 6, 21, 'USB-C Cable 2m', 19.000, 3.60, 0.00, 0.00, 0.00, 68.40, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(22, 2, 7, 15, 'Ceramic Mug 350ml', 20.000, 3.20, 0.00, 0.00, 0.00, 64.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(23, 2, 7, 23, 'Canvas Tote Bag', 16.000, 4.25, 0.00, 0.00, 0.00, 68.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(24, 2, 8, 13, 'Espresso Beans 1kg', 13.000, 12.50, 0.00, 0.00, 0.00, 162.50, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(25, 2, 8, 17, 'Notebook A5 Hardcover', 16.000, 2.40, 0.00, 0.00, 0.00, 38.40, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(26, 2, 8, 18, 'Gel Pen Pack (10)', 10.000, 1.80, 0.00, 0.00, 0.00, 18.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(27, 2, 8, 21, 'USB-C Cable 2m', 11.000, 3.60, 0.00, 0.00, 0.00, 39.60, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(28, 2, 9, 17, 'Notebook A5 Hardcover', 10.000, 2.40, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(29, 2, 9, 23, 'Canvas Tote Bag', 17.000, 4.25, 0.00, 0.00, 0.00, 72.25, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(30, 2, 10, 17, 'Notebook A5 Hardcover', 29.000, 2.40, 0.00, 0.00, 0.00, 69.60, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(31, 2, 10, 22, 'Bluetooth Speaker', 11.000, 18.00, 0.00, 0.00, 0.00, 198.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_payments`
--

DROP TABLE IF EXISTS `purchase_payments`;
CREATE TABLE IF NOT EXISTS `purchase_payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `purchase_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL,
  `method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_payments_tenant_id_foreign` (`tenant_id`),
  KEY `purchase_payments_purchase_id_foreign` (`purchase_id`),
  KEY `purchase_payments_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

DROP TABLE IF EXISTS `returns`;
CREATE TABLE IF NOT EXISTS `returns` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `party_id` bigint UNSIGNED DEFAULT NULL,
  `warehouse_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `reference_no` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `return_date` date NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `reason` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `returns_warehouse_id_foreign` (`warehouse_id`),
  KEY `returns_user_id_foreign` (`user_id`),
  KEY `returns_tenant_id_type_index` (`tenant_id`,`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_items`
--

DROP TABLE IF EXISTS `return_items`;
CREATE TABLE IF NOT EXISTS `return_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `return_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(14,3) NOT NULL,
  `unit_price` decimal(14,2) NOT NULL,
  `total` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `return_items_tenant_id_foreign` (`tenant_id`),
  KEY `return_items_return_id_foreign` (`return_id`),
  KEY `return_items_product_id_foreign` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_tenant_id_slug_unique` (`tenant_id`,`slug`),
  KEY `roles_slug_index` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `tenant_id`, `name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Super Administrator', 'super_admin', 'Super Administrator on the platform.', 1, '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(2, NULL, 'Platform Administrator', 'platform_admin', 'Platform Administrator on the platform.', 1, '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(3, NULL, 'Support Staff', 'support_staff', 'Support Staff on the platform.', 1, '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(4, NULL, 'Billing Administrator', 'billing_admin', 'Billing Administrator on the platform.', 1, '2026-12-04 11:13:36', '2026-12-04 11:13:36'),
(5, 1, 'Business Owner', 'business_owner', 'Full access to the business workspace and billing.', 1, '2026-12-04 11:13:41', '2026-12-04 11:13:41'),
(6, 2, 'Business Owner', 'business_owner', 'Full access to the business workspace and billing.', 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
CREATE TABLE IF NOT EXISTS `role_user` (
  `role_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`user_id`),
  KEY `role_user_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`role_id`, `user_id`) VALUES
(1, 1),
(3, 2),
(5, 3),
(6, 4);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
CREATE TABLE IF NOT EXISTS `sales` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `warehouse_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `invoice_no` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_date` date NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `paid` decimal(14,2) NOT NULL DEFAULT '0.00',
  `due` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_tenant_id_invoice_no_unique` (`tenant_id`,`invoice_no`),
  KEY `sales_customer_id_foreign` (`customer_id`),
  KEY `sales_warehouse_id_foreign` (`warehouse_id`),
  KEY `sales_user_id_foreign` (`user_id`),
  KEY `sales_tenant_id_sale_date_index` (`tenant_id`,`sale_date`),
  KEY `sales_tenant_id_status_index` (`tenant_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `tenant_id`, `customer_id`, `warehouse_id`, `user_id`, `invoice_no`, `sale_date`, `subtotal`, `discount`, `tax`, `total`, `paid`, `due`, `status`, `payment_method`, `note`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 4, 1, 3, 'SINV-010001', '2026-10-29', 66.00, 0.00, 0.00, 66.00, 66.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(2, 1, 2, 1, 3, 'SINV-010002', '2026-11-21', 172.00, 0.00, 0.00, 172.00, 172.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(3, 1, 7, 1, 3, 'SINV-010003', '2026-11-26', 173.00, 0.00, 0.00, 173.00, 86.50, 86.50, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(4, 1, 3, 1, 3, 'SINV-010004', '2026-11-18', 45.00, 0.00, 0.00, 45.00, 45.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(5, 1, 6, 1, 3, 'SINV-010005', '2026-11-22', 118.50, 0.00, 0.00, 118.50, 0.00, 118.50, 'completed', NULL, NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(6, 1, 6, 1, 3, 'SINV-010006', '2026-10-28', 213.00, 0.00, 0.00, 213.00, 106.50, 106.50, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(7, 1, 3, 1, 3, 'SINV-010007', '2026-12-04', 29.50, 1.48, 0.00, 28.02, 28.02, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(8, 1, 4, 1, 3, 'SINV-010008', '2026-11-08', 154.00, 0.00, 0.00, 154.00, 154.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(9, 1, 6, 1, 3, 'SINV-010009', '2026-10-26', 182.60, 0.00, 0.00, 182.60, 91.30, 91.30, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(10, 1, 5, 1, 3, 'SINV-010010', '2026-11-03', 60.00, 0.00, 0.00, 60.00, 0.00, 60.00, 'completed', NULL, NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(11, 1, 1, 1, 3, 'SINV-010011', '2026-10-24', 140.00, 0.00, 0.00, 140.00, 140.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(12, 1, 7, 1, 3, 'SINV-010012', '2026-11-24', 162.50, 0.00, 0.00, 162.50, 81.25, 81.25, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(13, 1, 1, 1, 3, 'SINV-010013', '2026-10-30', 138.70, 0.00, 0.00, 138.70, 138.70, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(14, 1, 7, 1, 3, 'SINV-010014', '2026-11-18', 174.00, 8.70, 0.00, 165.30, 165.30, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', NULL),
(15, 1, 5, 1, 3, 'SINV-010015', '2026-11-22', 176.50, 0.00, 0.00, 176.50, 0.00, 176.50, 'completed', NULL, NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(16, 1, 1, 1, 3, 'SINV-010016', '2026-11-24', 20.00, 0.00, 0.00, 20.00, 20.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(17, 1, 3, 1, 3, 'SINV-010017', '2026-12-03', 160.50, 0.00, 0.00, 160.50, 160.50, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(18, 1, 1, 1, 3, 'SINV-010018', '2026-11-13', 60.00, 0.00, 0.00, 60.00, 30.00, 30.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(19, 1, 6, 1, 3, 'SINV-010019', '2026-11-23', 131.00, 0.00, 0.00, 131.00, 131.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(20, 1, 5, 1, 3, 'SINV-010020', '2026-11-26', 145.00, 0.00, 0.00, 145.00, 0.00, 145.00, 'completed', NULL, NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(21, 1, 7, 1, 3, 'SINV-010021', '2026-12-03', 51.00, 2.55, 0.00, 48.45, 24.23, 24.22, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(22, 1, 5, 1, 3, 'SINV-010022', '2026-11-20', 140.00, 0.00, 0.00, 140.00, 140.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(23, 1, 1, 1, 3, 'SINV-010023', '2026-11-12', 220.50, 0.00, 0.00, 220.50, 220.50, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(24, 1, 5, 1, 3, 'SINV-010024', '2026-11-13', 132.00, 0.00, 0.00, 132.00, 66.00, 66.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(25, 1, 5, 1, 3, 'SINV-010025', '2026-11-07', 60.00, 0.00, 0.00, 60.00, 0.00, 60.00, 'completed', NULL, NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(26, 1, 7, 1, 3, 'SINV-010026', '2026-11-19', 189.00, 0.00, 0.00, 189.00, 189.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(27, 2, 13, 2, 4, 'SINV-010001', '2026-11-14', 124.00, 0.00, 0.00, 124.00, 124.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(28, 2, 11, 2, 4, 'SINV-010002', '2026-12-03', 155.00, 0.00, 0.00, 155.00, 155.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(29, 2, 9, 2, 4, 'SINV-010003', '2026-10-31', 21.00, 0.00, 0.00, 21.00, 10.50, 10.50, 'completed', 'cash', NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(30, 2, 10, 2, 4, 'SINV-010004', '2026-11-06', 35.60, 0.00, 0.00, 35.60, 35.60, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(31, 2, 9, 2, 4, 'SINV-010005', '2026-11-05', 147.50, 0.00, 0.00, 147.50, 0.00, 147.50, 'completed', NULL, NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(32, 2, 12, 2, 4, 'SINV-010006', '2026-10-21', 282.00, 0.00, 0.00, 282.00, 141.00, 141.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(33, 2, 13, 2, 4, 'SINV-010007', '2026-11-22', 194.00, 9.70, 0.00, 184.30, 184.30, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(34, 2, 14, 2, 4, 'SINV-010008', '2026-11-17', 150.00, 0.00, 0.00, 150.00, 150.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(35, 2, 14, 2, 4, 'SINV-010009', '2026-12-03', 83.00, 0.00, 0.00, 83.00, 41.50, 41.50, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(36, 2, 13, 2, 4, 'SINV-010010', '2026-11-15', 431.00, 0.00, 0.00, 431.00, 0.00, 431.00, 'completed', NULL, NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(37, 2, 14, 2, 4, 'SINV-010011', '2026-11-13', 45.80, 0.00, 0.00, 45.80, 45.80, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(38, 2, 13, 2, 4, 'SINV-010012', '2026-11-16', 148.00, 0.00, 0.00, 148.00, 74.00, 74.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(39, 2, 12, 2, 4, 'SINV-010013', '2026-11-09', 16.50, 0.00, 0.00, 16.50, 16.50, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(40, 2, 8, 2, 4, 'SINV-010014', '2026-12-02', 233.00, 11.65, 0.00, 221.35, 221.35, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(41, 2, 8, 2, 4, 'SINV-010015', '2026-11-03', 261.50, 0.00, 0.00, 261.50, 0.00, 261.50, 'completed', NULL, NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(42, 2, 9, 2, 4, 'SINV-010016', '2026-10-25', 157.90, 0.00, 0.00, 157.90, 157.90, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(43, 2, 9, 2, 4, 'SINV-010017', '2026-10-25', 188.00, 0.00, 0.00, 188.00, 188.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(44, 2, 10, 2, 4, 'SINV-010018', '2026-10-27', 183.00, 0.00, 0.00, 183.00, 91.50, 91.50, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(45, 2, 10, 2, 4, 'SINV-010019', '2026-11-29', 89.00, 0.00, 0.00, 89.00, 89.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(46, 2, 14, 2, 4, 'SINV-010020', '2026-10-30', 134.50, 0.00, 0.00, 134.50, 0.00, 134.50, 'completed', NULL, NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(47, 2, 10, 2, 4, 'SINV-010021', '2026-11-20', 199.00, 9.95, 0.00, 189.05, 94.53, 94.52, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(48, 2, 14, 2, 4, 'SINV-010022', '2026-11-19', 95.00, 0.00, 0.00, 95.00, 95.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:52', '2026-12-04 11:13:52', NULL),
(49, 2, 11, 2, 4, 'SINV-010023', '2026-12-01', 124.00, 0.00, 0.00, 124.00, 124.00, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(50, 2, 13, 2, 4, 'SINV-010024', '2026-11-26', 54.50, 0.00, 0.00, 54.50, 27.25, 27.25, 'completed', 'cash', NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(51, 2, 9, 2, 4, 'SINV-010025', '2026-12-02', 229.50, 0.00, 0.00, 229.50, 0.00, 229.50, 'completed', NULL, NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL),
(52, 2, 12, 2, 4, 'SINV-010026', '2026-12-01', 262.50, 0.00, 0.00, 262.50, 262.50, 0.00, 'completed', 'cash', NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE IF NOT EXISTS `sale_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `sale_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(14,3) NOT NULL,
  `unit_price` decimal(14,2) NOT NULL,
  `unit_cost` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `discount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax_rate` decimal(6,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_tenant_id_foreign` (`tenant_id`),
  KEY `sale_items_sale_id_foreign` (`sale_id`),
  KEY `sale_items_product_id_foreign` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=139 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `tenant_id`, `sale_id`, `product_id`, `product_name`, `quantity`, `unit_price`, `unit_cost`, `discount`, `tax_rate`, `tax_amount`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Espresso Beans 1kg', 3.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 66.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(2, 1, 2, 5, 'Notebook A5 Hardcover', 6.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 42.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(3, 1, 2, 7, 'Desk Organiser', 4.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 60.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(4, 1, 2, 11, 'Canvas Tote Bag', 5.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 70.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(5, 1, 3, 2, 'Green Tea Box (50)', 3.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 34.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(6, 1, 3, 8, 'Wireless Mouse', 5.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 120.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(7, 1, 3, 12, 'Stainless Lunch Box', 1.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 18.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(8, 1, 4, 7, 'Desk Organiser', 3.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 45.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(9, 1, 5, 3, 'Ceramic Mug 350ml', 5.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 44.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(10, 1, 5, 12, 'Stainless Lunch Box', 4.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 74.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(11, 1, 6, 2, 'Green Tea Box (50)', 6.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 69.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(12, 1, 6, 8, 'Wireless Mouse', 6.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 144.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(13, 1, 7, 6, 'Gel Pen Pack (10)', 1.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 5.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(14, 1, 7, 8, 'Wireless Mouse', 1.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(15, 1, 8, 1, 'Espresso Beans 1kg', 5.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 110.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(16, 1, 8, 7, 'Desk Organiser', 2.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(17, 1, 8, 11, 'Canvas Tote Bag', 1.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 14.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(18, 1, 9, 3, 'Ceramic Mug 350ml', 4.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 35.60, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(19, 1, 9, 4, 'Glass Water Bottle', 6.000, 12.50, 4.1000, 0.00, 0.00, 0.00, 75.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(20, 1, 9, 8, 'Wireless Mouse', 3.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 72.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(21, 1, 10, 9, 'USB-C Cable 2m', 6.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 60.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(22, 1, 11, 2, 'Green Tea Box (50)', 2.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 23.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(23, 1, 11, 3, 'Ceramic Mug 350ml', 5.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 44.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(24, 1, 11, 6, 'Gel Pen Pack (10)', 5.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 27.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(25, 1, 11, 7, 'Desk Organiser', 3.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 45.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(26, 1, 12, 4, 'Glass Water Bottle', 1.000, 12.50, 4.1000, 0.00, 0.00, 0.00, 12.50, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(27, 1, 12, 8, 'Wireless Mouse', 5.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 120.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(28, 1, 12, 9, 'USB-C Cable 2m', 3.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(29, 1, 13, 3, 'Ceramic Mug 350ml', 3.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 26.70, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(30, 1, 13, 7, 'Desk Organiser', 4.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 60.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(31, 1, 13, 8, 'Wireless Mouse', 1.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(32, 1, 13, 11, 'Canvas Tote Bag', 2.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 28.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(33, 1, 14, 1, 'Espresso Beans 1kg', 3.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 66.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(34, 1, 14, 7, 'Desk Organiser', 2.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(35, 1, 14, 8, 'Wireless Mouse', 2.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 48.00, '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(36, 1, 14, 9, 'USB-C Cable 2m', 3.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(37, 1, 15, 2, 'Green Tea Box (50)', 3.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 34.50, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(38, 1, 15, 6, 'Gel Pen Pack (10)', 4.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 22.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(39, 1, 15, 8, 'Wireless Mouse', 5.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 120.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(40, 1, 16, 9, 'USB-C Cable 2m', 2.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 20.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(41, 1, 17, 1, 'Espresso Beans 1kg', 4.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 88.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(42, 1, 17, 3, 'Ceramic Mug 350ml', 5.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 44.50, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(43, 1, 17, 5, 'Notebook A5 Hardcover', 4.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 28.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(44, 1, 18, 7, 'Desk Organiser', 4.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 60.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(45, 1, 19, 5, 'Notebook A5 Hardcover', 5.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 35.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(46, 1, 19, 8, 'Wireless Mouse', 4.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 96.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(47, 1, 20, 5, 'Notebook A5 Hardcover', 5.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 35.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(48, 1, 20, 8, 'Wireless Mouse', 4.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 96.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(49, 1, 20, 11, 'Canvas Tote Bag', 1.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 14.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(50, 1, 21, 5, 'Notebook A5 Hardcover', 1.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 7.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(51, 1, 21, 8, 'Wireless Mouse', 1.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(52, 1, 21, 9, 'USB-C Cable 2m', 2.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 20.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(53, 1, 22, 2, 'Green Tea Box (50)', 2.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 23.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(54, 1, 22, 5, 'Notebook A5 Hardcover', 2.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 14.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(55, 1, 22, 7, 'Desk Organiser', 5.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 75.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(56, 1, 22, 11, 'Canvas Tote Bag', 2.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 28.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(57, 1, 23, 2, 'Green Tea Box (50)', 1.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 11.50, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(58, 1, 23, 6, 'Gel Pen Pack (10)', 2.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 11.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(59, 1, 23, 7, 'Desk Organiser', 2.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(60, 1, 23, 10, 'Bluetooth Speaker', 4.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 168.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(61, 1, 24, 7, 'Desk Organiser', 6.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 90.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(62, 1, 24, 10, 'Bluetooth Speaker', 1.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 42.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(63, 1, 25, 7, 'Desk Organiser', 4.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 60.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(64, 1, 26, 1, 'Espresso Beans 1kg', 2.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 44.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(65, 1, 26, 5, 'Notebook A5 Hardcover', 1.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 7.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(66, 1, 26, 7, 'Desk Organiser', 6.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 90.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(67, 1, 26, 8, 'Wireless Mouse', 2.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 48.00, '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(68, 2, 27, 21, 'USB-C Cable 2m', 4.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 40.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(69, 2, 27, 22, 'Bluetooth Speaker', 2.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 84.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(70, 2, 28, 19, 'Desk Organiser', 3.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 45.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(71, 2, 28, 20, 'Wireless Mouse', 1.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(72, 2, 28, 21, 'USB-C Cable 2m', 3.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(73, 2, 28, 23, 'Canvas Tote Bag', 4.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 56.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(74, 2, 29, 17, 'Notebook A5 Hardcover', 3.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 21.00, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(75, 2, 30, 15, 'Ceramic Mug 350ml', 4.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 35.60, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(76, 2, 31, 18, 'Gel Pen Pack (10)', 5.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 27.50, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(77, 2, 31, 19, 'Desk Organiser', 6.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 90.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(78, 2, 31, 21, 'USB-C Cable 2m', 3.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(79, 2, 32, 20, 'Wireless Mouse', 3.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 72.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(80, 2, 32, 22, 'Bluetooth Speaker', 5.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 210.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(81, 2, 33, 20, 'Wireless Mouse', 5.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 120.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(82, 2, 33, 24, 'Stainless Lunch Box', 4.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 74.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(83, 2, 34, 13, 'Espresso Beans 1kg', 3.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 66.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(84, 2, 34, 22, 'Bluetooth Speaker', 2.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 84.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(85, 2, 35, 18, 'Gel Pen Pack (10)', 2.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 11.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(86, 2, 35, 21, 'USB-C Cable 2m', 3.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(87, 2, 35, 22, 'Bluetooth Speaker', 1.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 42.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(88, 2, 36, 13, 'Espresso Beans 1kg', 5.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 110.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(89, 2, 36, 22, 'Bluetooth Speaker', 5.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 210.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(90, 2, 36, 24, 'Stainless Lunch Box', 6.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 111.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(91, 2, 37, 15, 'Ceramic Mug 350ml', 2.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 17.80, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(92, 2, 37, 17, 'Notebook A5 Hardcover', 4.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 28.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(93, 2, 38, 20, 'Wireless Mouse', 5.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 120.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(94, 2, 38, 23, 'Canvas Tote Bag', 2.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 28.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(95, 2, 39, 18, 'Gel Pen Pack (10)', 3.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 16.50, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(96, 2, 40, 18, 'Gel Pen Pack (10)', 6.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 33.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(97, 2, 40, 22, 'Bluetooth Speaker', 3.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 126.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(98, 2, 40, 24, 'Stainless Lunch Box', 4.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 74.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(99, 2, 41, 13, 'Espresso Beans 1kg', 5.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 110.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(100, 2, 41, 14, 'Green Tea Box (50)', 3.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 34.50, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(101, 2, 41, 17, 'Notebook A5 Hardcover', 6.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 42.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(102, 2, 41, 19, 'Desk Organiser', 5.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 75.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(103, 2, 42, 15, 'Ceramic Mug 350ml', 1.000, 8.90, 3.2000, 0.00, 0.00, 0.00, 8.90, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(104, 2, 42, 20, 'Wireless Mouse', 1.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(105, 2, 42, 23, 'Canvas Tote Bag', 1.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 14.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(106, 2, 42, 24, 'Stainless Lunch Box', 6.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 111.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(107, 2, 43, 14, 'Green Tea Box (50)', 5.000, 11.50, 6.0000, 0.00, 0.00, 0.00, 57.50, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(108, 2, 43, 16, 'Glass Water Bottle', 2.000, 12.50, 4.1000, 0.00, 0.00, 0.00, 25.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(109, 2, 43, 21, 'USB-C Cable 2m', 5.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 50.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(110, 2, 43, 24, 'Stainless Lunch Box', 3.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 55.50, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(111, 2, 44, 17, 'Notebook A5 Hardcover', 3.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 21.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(112, 2, 44, 19, 'Desk Organiser', 2.000, 15.00, 6.4000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(113, 2, 44, 20, 'Wireless Mouse', 2.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 48.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(114, 2, 44, 23, 'Canvas Tote Bag', 6.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 84.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(115, 2, 45, 17, 'Notebook A5 Hardcover', 5.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 35.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(116, 2, 45, 20, 'Wireless Mouse', 1.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 24.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(117, 2, 45, 21, 'USB-C Cable 2m', 3.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 30.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(118, 2, 46, 17, 'Notebook A5 Hardcover', 6.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 42.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(119, 2, 46, 21, 'USB-C Cable 2m', 6.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 60.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(120, 2, 46, 23, 'Canvas Tote Bag', 1.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 14.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(121, 2, 46, 24, 'Stainless Lunch Box', 1.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 18.50, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(122, 2, 47, 17, 'Notebook A5 Hardcover', 6.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 42.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(123, 2, 47, 20, 'Wireless Mouse', 5.000, 24.00, 9.8000, 0.00, 0.00, 0.00, 120.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(124, 2, 47, 24, 'Stainless Lunch Box', 2.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 37.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(125, 2, 48, 17, 'Notebook A5 Hardcover', 3.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 21.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(126, 2, 48, 24, 'Stainless Lunch Box', 4.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 74.00, '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(127, 2, 49, 21, 'USB-C Cable 2m', 4.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 40.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(128, 2, 49, 22, 'Bluetooth Speaker', 2.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 84.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(129, 2, 50, 16, 'Glass Water Bottle', 3.000, 12.50, 4.1000, 0.00, 0.00, 0.00, 37.50, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(130, 2, 50, 17, 'Notebook A5 Hardcover', 1.000, 7.00, 2.4000, 0.00, 0.00, 0.00, 7.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(131, 2, 50, 21, 'USB-C Cable 2m', 1.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 10.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(132, 2, 51, 18, 'Gel Pen Pack (10)', 2.000, 5.50, 1.8000, 0.00, 0.00, 0.00, 11.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(133, 2, 51, 22, 'Bluetooth Speaker', 3.000, 42.00, 18.0000, 0.00, 0.00, 0.00, 126.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(134, 2, 51, 24, 'Stainless Lunch Box', 5.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 92.50, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(135, 2, 52, 13, 'Espresso Beans 1kg', 5.000, 22.00, 12.5000, 0.00, 0.00, 0.00, 110.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(136, 2, 52, 21, 'USB-C Cable 2m', 5.000, 10.00, 3.6000, 0.00, 0.00, 0.00, 50.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(137, 2, 52, 23, 'Canvas Tote Bag', 6.000, 14.00, 4.2500, 0.00, 0.00, 0.00, 84.00, '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(138, 2, 52, 24, 'Stainless Lunch Box', 1.000, 18.50, 7.1000, 0.00, 0.00, 0.00, 18.50, '2026-12-04 11:13:53', '2026-12-04 11:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `sale_payments`
--

DROP TABLE IF EXISTS `sale_payments`;
CREATE TABLE IF NOT EXISTS `sale_payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `sale_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL,
  `method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_payments_tenant_id_foreign` (`tenant_id`),
  KEY `sale_payments_sale_id_foreign` (`sale_id`),
  KEY `sale_payments_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_payments`
--

INSERT INTO `sale_payments` (`id`, `tenant_id`, `sale_id`, `user_id`, `amount`, `method`, `reference`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, 66.00, 'cash', NULL, '2026-10-29 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(2, 1, 2, 3, 172.00, 'cash', NULL, '2026-11-21 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(3, 1, 3, 3, 86.50, 'cash', NULL, '2026-11-26 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(4, 1, 4, 3, 45.00, 'cash', NULL, '2026-11-18 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(5, 1, 6, 3, 106.50, 'cash', NULL, '2026-10-28 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(6, 1, 7, 3, 28.02, 'cash', NULL, '2026-12-04 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(7, 1, 8, 3, 154.00, 'cash', NULL, '2026-11-08 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(8, 1, 9, 3, 91.30, 'cash', NULL, '2026-10-26 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(9, 1, 11, 3, 140.00, 'cash', NULL, '2026-10-24 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(10, 1, 12, 3, 81.25, 'cash', NULL, '2026-11-24 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(11, 1, 13, 3, 138.70, 'cash', NULL, '2026-10-30 11:13:48', '2026-12-04 11:13:48', '2026-12-04 11:13:48'),
(12, 1, 14, 3, 165.30, 'cash', NULL, '2026-11-18 11:13:48', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(13, 1, 16, 3, 20.00, 'cash', NULL, '2026-11-24 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(14, 1, 17, 3, 160.50, 'cash', NULL, '2026-12-03 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(15, 1, 18, 3, 30.00, 'cash', NULL, '2026-11-13 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(16, 1, 19, 3, 131.00, 'cash', NULL, '2026-11-23 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(17, 1, 21, 3, 24.23, 'cash', NULL, '2026-12-03 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(18, 1, 22, 3, 140.00, 'cash', NULL, '2026-11-20 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(19, 1, 23, 3, 220.50, 'cash', NULL, '2026-11-12 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(20, 1, 24, 3, 66.00, 'cash', NULL, '2026-11-13 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(21, 1, 26, 3, 189.00, 'cash', NULL, '2026-11-19 11:13:49', '2026-12-04 11:13:49', '2026-12-04 11:13:49'),
(22, 2, 27, 4, 124.00, 'cash', NULL, '2026-11-14 11:13:51', '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(23, 2, 28, 4, 155.00, 'cash', NULL, '2026-12-03 11:13:51', '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(24, 2, 29, 4, 10.50, 'cash', NULL, '2026-10-31 11:13:51', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(25, 2, 30, 4, 35.60, 'cash', NULL, '2026-11-06 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(26, 2, 32, 4, 141.00, 'cash', NULL, '2026-10-21 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(27, 2, 33, 4, 184.30, 'cash', NULL, '2026-11-22 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(28, 2, 34, 4, 150.00, 'cash', NULL, '2026-11-17 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(29, 2, 35, 4, 41.50, 'cash', NULL, '2026-12-03 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(30, 2, 37, 4, 45.80, 'cash', NULL, '2026-11-13 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(31, 2, 38, 4, 74.00, 'cash', NULL, '2026-11-16 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(32, 2, 39, 4, 16.50, 'cash', NULL, '2026-11-09 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(33, 2, 40, 4, 221.35, 'cash', NULL, '2026-12-02 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(34, 2, 42, 4, 157.90, 'cash', NULL, '2026-10-25 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(35, 2, 43, 4, 188.00, 'cash', NULL, '2026-10-25 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(36, 2, 44, 4, 91.50, 'cash', NULL, '2026-10-27 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(37, 2, 45, 4, 89.00, 'cash', NULL, '2026-11-29 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(38, 2, 47, 4, 94.53, 'cash', NULL, '2026-11-20 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(39, 2, 48, 4, 95.00, 'cash', NULL, '2026-11-19 11:13:52', '2026-12-04 11:13:52', '2026-12-04 11:13:52'),
(40, 2, 49, 4, 124.00, 'cash', NULL, '2026-12-01 11:13:53', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(41, 2, 50, 4, 27.25, 'cash', NULL, '2026-11-26 11:13:53', '2026-12-04 11:13:53', '2026-12-04 11:13:53'),
(42, 2, 52, 4, 262.50, 'cash', NULL, '2026-12-01 11:13:53', '2026-12-04 11:13:53', '2026-12-04 11:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3cXp2t9Cz9aS69gzLmv1QzItQjb0R9zlOlk5MiCb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWdoUlRZY2RxVGp4WHpaMFllbDNNeGNJWVRkMndNYm9GeVpLRzZVQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9wcml2YWN5IjtzOjU6InJvdXRlIjtzOjc6InByaXZhY3kiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1796405569),
('3GN84QcvDyTwGxN3R9P4u0q4K9Z5P4bGUPNhXYpW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSmZiNkZZRFdlSEhZSlFJMkZFUDdoN0NSYlpaWnUyVjBHZm5qMTdUSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9jb29raWUtcG9saWN5IjtzOjU6InJvdXRlIjtzOjEzOiJjb29raWUucG9saWN5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796405570),
('6F7OXmGySoooTyR4QO6qoZ9Wao24r89LG0Jg2VRw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOHZQZzFuOVFNVDc5b0hqVVhZd3owRVZ5MTBmejVhOFFpT2Z4NnpGbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9mYXEiO3M6NToicm91dGUiO3M6MzoiZmFxIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796405566),
('8T0jl16rUVfs8OUGll4JuxmzWuzqMVZwFlDD2yhB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXMyZm5WWWN6cHBRdmtUeUtzWkxrSjZybVJ0UEg5dkxzRU42a3RBcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796405568),
('BXwqZ5e32qaCaKaGSfZkvTIuw0ixkvjzNnji4jvE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRGtDN1NCRmZtNW5MWnc3cDZmbHBoT000S0IydzFMOU5HVThUUXBHRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9hZG1pbi9yZXBvcnRzIjtzOjU6InJvdXRlIjtzOjE5OiJhZG1pbi5yZXBvcnRzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiODgwYzkwMmMxNDNkZGYyZTI3MGU3ZTg1MmFkOTU0NGFiMmY3YzdmY2NiMjNjYzhiOGM3NDlhYTc5Yjc3MmViOCI7fQ==', 1796405599),
('CsrRrONjCfuAtfe1KDPmnSu3vpZOsax0Lrk6pEsU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmxnalBtWDdvQkFud2Noc3c4bVRGM2RtU05BbTYyWVgyYm5tVWFMQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9zb2x1dGlvbnMiO3M6NToicm91dGUiO3M6OToic29sdXRpb25zIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796405564),
('dltQyvYxPYkTCvfO5FMyenmsUfrEVSIiA9WNU0YM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidUdXcUVjdzU0aGxIY01ZaTA1d0dtOXdnWVJucGJ1WldEQm41RGR4NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796405568),
('EzwDnru2HxnffMbv6XMRIUndDersmVFrHLgA75wK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU3BLdjVRUVlOREJKZFRyd2hwd09sa0FyYWUwRk94Q2R1MEFteE84QiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796405565),
('G7eek0DQVPFjXP6zmEPdRWlCpw7mgeCrDzFW8cd7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNE9HQUlWQk9wZ3Jndk9zVXRQazRBRldJRmJXeG9XbnV2OTRuN1puTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9mZWF0dXJlcyI7czo1OiJyb3V0ZSI7czo4OiJmZWF0dXJlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796405564),
('i33DvejPRJt1xwqMAks94XZD10xWf9uy2VqtE74Y', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUGFsbk52NXRJMllkUGdBaVg1ZGNDbkYyajRnNHVvYWxnOVhrTGFhZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9hcHAvcHJvZmlsZSI7czo1OiJyb3V0ZSI7czoxOToidGVuYW50LnByb2ZpbGUuZWRpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImYzNmNhMDA1NDAwYWZiNmExM2VjYTZiZmFmMzA2ZjgxYjI2OWRhMTM0NjYzYWI3ODI3YTA4ODU3ZWE2NTFiY2EiO30=', 1796405687),
('L8cMglQeft4fAnWtFcf8OXgWVxZzIo3hx93xf6lb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUJqV1pLdTduckpwR3NKYWF5eDJWTjFzSWJYaFA4Wm9Ud0VGR3pnTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9ibG9nIjtzOjU6InJvdXRlIjtzOjEwOiJibG9nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796405567),
('NduNQnIMz5IXfPPELC45o6zFeGhdkQRF5ZC15a2y', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieERJZ21ocEFBVWVBQTVVWm1OWlBTZHRZcTk3R24zMGpNVmt3Z3pKdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9yZWZ1bmQtcG9saWN5IjtzOjU6InJvdXRlIjtzOjEzOiJyZWZ1bmQucG9saWN5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796405570),
('oNyZyF3Ya3CfALGAVUn0VtQ5e8KEO9vIp5WkPLbB', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTUZ4Z0k5bkFGellGMWw4MFU5a0theFlpOHUyaUpzWnFpSkJoY2I0cyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9hZG1pbi9jb3Vwb25zL2NyZWF0ZSI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uY291cG9ucy5jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI4ODBjOTAyYzE0M2RkZjJlMjcwZTdlODUyYWQ5NTQ0YWIyZjdjN2ZjY2IyM2NjOGI4Yzc0OWFhNzliNzcyZWI4Ijt9', 1796405622),
('sjbmcER2iEm5YEq2a2N0Rw4qb1kynx1xmh7IXaz1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTkh1TGV2aUpidEhXakF3Q29HcTVLV015QmZSUTAxYzVBaWF2a0dmUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9jb250YWN0IjtzOjU6InJvdXRlIjtzOjc6ImNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1796405567),
('TZQUz80fJr98bKqZ43Sh0zR1UmmULC4ehOyi9W1P', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiM3lkMzVkeEF4bmxoMzk2MUZadlg3Q202d1NkaFF4ZE41N0R6dml3ciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zZXR0aW5ncyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uc2V0dGluZ3MuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI4ODBjOTAyYzE0M2RkZjJlMjcwZTdlODUyYWQ5NTQ0YWIyZjdjN2ZjY2IyM2NjOGI4Yzc0OWFhNzliNzcyZWI4Ijt9', 1796411293),
('vnmNJCXwHE9POuFu4q2u6hWlz03leNIQikRISwlh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMDFNNVhmMjMyam44a3d2ZDJTb0lMTW1oWHlQWlRJeDY4eDF5UE9MSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796405563),
('z4QU24jReOqepaamUs2GwICg75TA19kXgUFjUlH4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOXNJd0l1WFdIMXZMOUlMbmViTDhXaFRKQXVGN01tSWVWR1R4UWRjNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC9wcmljaW5nIjtzOjU6InJvdXRlIjtzOjc6InByaWNpbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1796405566),
('Zes6sSzm4UdkVHtynM78uDoixMHH79OkczVLxL02', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10068', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFZocHJVTHlBWXg0OUREWGNNd2xKNUFZU3F4NGltek9BSHRjVWRJVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMC90ZXJtcyI7czo1OiJyb3V0ZSI7czo1OiJ0ZXJtcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796405569);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE IF NOT EXISTS `stock_movements` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `warehouse_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(14,3) NOT NULL,
  `unit_cost` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `reference_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint UNSIGNED DEFAULT NULL,
  `note` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occurred_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_warehouse_id_foreign` (`warehouse_id`),
  KEY `stock_movements_product_id_foreign` (`product_id`),
  KEY `stock_movements_user_id_foreign` (`user_id`),
  KEY `stock_movements_tenant_id_product_id_index` (`tenant_id`,`product_id`),
  KEY `stock_movements_tenant_id_occurred_at_index` (`tenant_id`,`occurred_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
CREATE TABLE IF NOT EXISTS `subscriptions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trialing',
  `billing_cycle` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `starts_at` timestamp NOT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `grace_ends_at` timestamp NULL DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `coupon_id` bigint UNSIGNED DEFAULT NULL,
  `auto_renew` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subscriptions_plan_id_foreign` (`plan_id`),
  KEY `subscriptions_coupon_id_foreign` (`coupon_id`),
  KEY `subscriptions_tenant_id_status_index` (`tenant_id`,`status`),
  KEY `subscriptions_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `tenant_id`, `plan_id`, `status`, `billing_cycle`, `starts_at`, `trial_ends_at`, `ends_at`, `cancelled_at`, `grace_ends_at`, `amount`, `currency`, `coupon_id`, `auto_renew`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 3, 'trialing', 'monthly', '2026-12-04 11:13:42', '2026-12-18 11:13:42', '2026-12-18 11:13:42', NULL, NULL, 0.00, 'USD', NULL, 1, NULL, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(2, 2, 2, 'trialing', 'monthly', '2026-12-04 11:13:50', '2026-12-18 11:13:50', '2026-12-18 11:13:50', NULL, NULL, 0.00, 'GBP', NULL, 1, NULL, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_balance` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `suppliers_tenant_id_name_index` (`tenant_id`,`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `tenant_id`, `name`, `company`, `email`, `phone`, `address`, `city`, `country`, `opening_balance`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Meridian Wholesale', NULL, 'orders@meridian.test', '+1 555 0201', NULL, NULL, NULL, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(2, 1, 'Harbour Imports', NULL, 'sales@harbour.test', '+1 555 0202', NULL, NULL, NULL, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(3, 1, 'Atlas Supply Co.', NULL, 'hello@atlas.test', '+1 555 0203', NULL, NULL, NULL, 0.00, 1, NULL, '2026-12-04 11:13:46', '2026-12-04 11:13:46', NULL),
(4, 2, 'Meridian Wholesale', NULL, 'orders@meridian.test', '+1 555 0201', NULL, NULL, NULL, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(5, 2, 'Harbour Imports', NULL, 'sales@harbour.test', '+1 555 0202', NULL, NULL, NULL, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL),
(6, 2, 'Atlas Supply Co.', NULL, 'hello@atlas.test', '+1 555 0203', NULL, NULL, NULL, 0.00, 1, NULL, '2026-12-04 11:13:51', '2026-12-04 11:13:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `support_replies`
--

DROP TABLE IF EXISTS `support_replies`;
CREATE TABLE IF NOT EXISTS `support_replies` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_staff` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `support_replies_ticket_id_foreign` (`ticket_id`),
  KEY `support_replies_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

DROP TABLE IF EXISTS `support_tickets`;
CREATE TABLE IF NOT EXISTS `support_tickets` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ticket_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `last_reply_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `support_tickets_ticket_no_unique` (`ticket_no`),
  KEY `support_tickets_tenant_id_foreign` (`tenant_id`),
  KEY `support_tickets_user_id_foreign` (`user_id`),
  KEY `support_tickets_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `tenant_id`, `user_id`, `ticket_no`, `category`, `subject`, `priority`, `status`, `last_reply_at`, `closed_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 3, 'TKT-W8CXOILK', 'Billing', 'Question about upgrading to Professional', 'medium', 'open', '2026-12-04 06:13:49', NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:49', NULL),
(2, 2, 4, 'TKT-3P7QJWRK', 'Billing', 'Question about upgrading to Professional', 'medium', 'open', '2026-12-04 06:13:53', NULL, '2026-12-04 11:13:53', '2026-12-04 11:13:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `key`, `value`, `group`, `type`, `created_at`, `updated_at`) VALUES
(1, 'platform_name', 'BusinessHub', 'general', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(2, 'tagline', 'Run your entire business from one beautiful workspace.', 'general', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(3, 'support_email', 'support@businesshub.test', 'contact', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(4, 'sales_email', 'sales@businesshub.test', 'contact', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(5, 'contact_phone', '+1 (555) 019-2830', 'contact', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(6, 'contact_address', '120 Market Street, Suite 400, San Francisco, CA 94105', 'contact', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(7, 'footer_about', 'BusinessHub is the all-in-one business management platform for retail, wholesale and service businesses. Sell, stock, account and grow — all in one place.', 'general', 'string', '2026-12-04 11:13:38', '2026-12-04 11:13:38'),
(8, 'facebook_url', 'https://facebook.com', 'social', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(9, 'twitter_url', 'https://twitter.com', 'social', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(10, 'linkedin_url', 'https://linkedin.com', 'social', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(11, 'instagram_url', 'https://instagram.com', 'social', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(12, 'default_currency', 'USD', 'billing', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(13, 'currency_symbol', '$', 'billing', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(14, 'grace_period_days', '7', 'billing', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(15, 'default_trial_days', '14', 'billing', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(16, 'meta_title', 'BusinessHub — All-in-one business management platform', 'seo', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(17, 'meta_description', 'Manage sales, purchases, inventory, customers, employees and finances from one secure multi-tenant platform. Start your free 14-day trial today.', 'seo', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39'),
(18, 'maintenance_mode', '0', 'general', 'string', '2026-12-04 11:13:39', '2026-12-04 11:13:39');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

DROP TABLE IF EXISTS `tenants`;
CREATE TABLE IF NOT EXISTS `tenants` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `business_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `currency_symbol` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$',
  `timezone` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UTC',
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `owner_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trial',
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `onboarding_completed_at` timestamp NULL DEFAULT NULL,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `suspension_reason` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settings` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenants_uuid_unique` (`uuid`),
  UNIQUE KEY `tenants_slug_unique` (`slug`),
  KEY `tenants_owner_id_foreign` (`owner_id`),
  KEY `tenants_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `uuid`, `name`, `slug`, `business_type`, `email`, `phone`, `country`, `address`, `currency`, `currency_symbol`, `timezone`, `logo`, `owner_id`, `status`, `trial_ends_at`, `onboarding_completed_at`, `suspended_at`, `suspension_reason`, `settings`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '7fce16a7-1b82-40cd-9a37-a6a21709be28', 'Acme Retail', 'acme-retail', 'Retail', 'owner@acme.test', '+1 555 0100', 'United States', '120 Market Street, San Francisco, CA', 'USD', '$', 'UTC', NULL, 3, 'trial', '2026-12-18 11:13:42', NULL, NULL, NULL, NULL, '2026-12-04 11:13:41', '2026-12-04 11:13:42', NULL),
(2, 'f4fadfd3-f6c0-4d9c-bde1-70426c79a4c3', 'Nova Traders', 'nova-traders', 'Wholesale', 'owner@nova.test', '+44 20 7946 0102', 'United Kingdom', '48 Bishopsgate, London', 'GBP', '£', 'UTC', NULL, 4, 'trial', '2026-12-18 11:13:50', NULL, NULL, NULL, NULL, '2026-12-04 11:13:49', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tenant_domains`
--

DROP TABLE IF EXISTS `tenant_domains`;
CREATE TABLE IF NOT EXISTS `tenant_domains` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `domain` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_domains_domain_unique` (`domain`),
  KEY `tenant_domains_tenant_id_foreign` (`tenant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_settings`
--

DROP TABLE IF EXISTS `tenant_settings`;
CREATE TABLE IF NOT EXISTS `tenant_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_settings_tenant_id_key_unique` (`tenant_id`,`key`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenant_settings`
--

INSERT INTO `tenant_settings` (`id`, `tenant_id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 1, 'invoice_prefix', 'INV', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(2, 1, 'invoice_footer', 'Thank you for your business.', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(3, 1, 'receipt_footer', 'Thank you! Please come again.', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(4, 1, 'invoice_tax_percent', '0', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(5, 1, 'low_stock_alerts', '1', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(6, 1, 'email_notifications', '1', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(7, 1, 'date_format', 'M d, Y', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(8, 1, 'enable_pos', '1', '2026-12-04 11:13:42', '2026-12-04 11:13:42'),
(9, 2, 'invoice_prefix', 'INV', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(10, 2, 'invoice_footer', 'Thank you for your business.', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(11, 2, 'receipt_footer', 'Thank you! Please come again.', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(12, 2, 'invoice_tax_percent', '0', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(13, 2, 'low_stock_alerts', '1', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(14, 2, 'email_notifications', '1', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(15, 2, 'date_format', 'M d, Y', '2026-12-04 11:13:50', '2026-12-04 11:13:50'),
(16, 2, 'enable_pos', '1', '2026-12-04 11:13:50', '2026-12-04 11:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL DEFAULT '5',
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `role`, `company`, `content`, `rating`, `avatar`, `is_published`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Ayesha Rahman', 'Owner', 'Rahman Grocers', 'We replaced three spreadsheets and a paper ledger with BusinessHub. Stock counts that used to take a weekend now take twenty minutes.', 5, NULL, 1, 0, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(2, 'Daniel Okafor', 'Operations Manager', 'Brightline Distribution', 'The purchase and warehouse transfer flow is exactly how our business works. Our team learned it in an afternoon.', 5, NULL, 1, 1, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(3, 'Maria Santos', 'Accountant', 'Santos & Co.', 'Profit and loss, cash flow and customer dues in one place. Month-end closing is finally calm.', 5, NULL, 1, 2, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(4, 'James Whitfield', 'Founder', 'Whitfield Home', 'Support answered on a Sunday and solved my import problem in ten minutes. That is worth the subscription alone.', 5, NULL, 1, 3, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(5, 'Priya Nair', 'Retail Director', 'Nair Lifestyle', 'The POS is fast, the invoice looks professional, and the dashboard tells me what I need before I ask.', 5, NULL, 1, 4, '2026-12-04 11:13:40', '2026-12-04 11:13:40'),
(6, 'Tobias Klein', 'General Manager', 'Klein Trading', 'Role-based access means my team sees what they need and nothing else. Exactly what we wanted.', 5, NULL, 1, 5, '2026-12-04 11:13:40', '2026-12-04 11:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

DROP TABLE IF EXISTS `units`;
CREATE TABLE IF NOT EXISTS `units` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_name` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `units_tenant_id_foreign` (`tenant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `tenant_id`, `name`, `short_name`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Piece', 'pcs', 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(2, 1, 'Kilogram', 'kg', 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(3, 1, 'Litre', 'L', 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(4, 1, 'Box', 'box', 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(5, 2, 'Piece', 'pcs', 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(6, 2, 'Kilogram', 'kg', 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(7, 2, 'Litre', 'L', 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL),
(8, 2, 'Box', 'box', 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `usage_records`
--

DROP TABLE IF EXISTS `usage_records`;
CREATE TABLE IF NOT EXISTS `usage_records` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `metric` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` bigint UNSIGNED NOT NULL DEFAULT '0',
  `recorded_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usage_records_tenant_id_metric_recorded_at_unique` (`tenant_id`,`metric`,`recorded_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_platform_admin` tinyint(1) NOT NULL DEFAULT '0',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_uuid_unique` (`uuid`),
  KEY `users_created_by_foreign` (`created_by`),
  KEY `users_tenant_id_status_index` (`tenant_id`,`status`),
  KEY `users_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `uuid`, `tenant_id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `avatar`, `designation`, `status`, `is_platform_admin`, `last_login_at`, `created_by`, `deleted_at`) VALUES
(1, '7980fb04-1a1c-461b-b3d4-97eac061bf4e', NULL, 'Platform Administrator', 'admin@businesshub.test', NULL, '2026-12-04 11:13:37', '$2y$12$fVXB5ztsDjZonBUlEvpvAur.xxjiIPG.P6Q7KDdNYrSLldECqF/3u', NULL, '2026-12-04 11:13:37', '2026-12-04 13:06:29', NULL, NULL, 'active', 1, '2026-12-04 13:06:29', NULL, NULL),
(2, 'fbe86675-c9ef-4e99-8364-53529a3de25e', NULL, 'Support Specialist', 'support@businesshub.test', NULL, '2026-12-04 11:13:38', '$2y$12$TtG1zrmZAMYI0DwATn/pR.ap7BJZJ4xzuJV8UX/933I5vtZLthL86', NULL, '2026-12-04 11:13:38', '2026-12-04 11:13:38', NULL, NULL, 'active', 0, NULL, NULL, NULL),
(3, '46ef8238-d4c3-4723-9ba7-0b8eaadf32a4', 1, 'Ava Thompson', 'owner@acme.test', '+1 555 0100', '2026-12-04 11:13:43', '$2y$12$oUKW11U20J02jtvy0H1.vOZp5D5PeqHB5illH8AcxdJTLEuvQdTTG', NULL, '2026-12-04 11:13:41', '2026-12-04 11:34:01', NULL, NULL, 'active', 0, '2026-12-04 11:34:01', NULL, NULL),
(4, '3c306bc0-edbd-4af1-842a-5d052a4e7337', 2, 'Noah Patel', 'owner@nova.test', '+44 20 7946 0102', '2026-12-04 11:13:51', '$2y$12$4LEF/EEx8cccPMPvbY5OK.BYPzRxhKYSV/kU6D1t.ciJmxhNEX3q.', NULL, '2026-12-04 11:13:50', '2026-12-04 11:13:51', NULL, NULL, 'active', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
CREATE TABLE IF NOT EXISTS `warehouses` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `warehouses_tenant_id_foreign` (`tenant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `tenant_id`, `name`, `code`, `address`, `phone`, `is_default`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Main Warehouse', 'MAIN', NULL, NULL, 1, 1, '2026-12-04 11:13:42', '2026-12-04 11:13:42', NULL),
(2, 2, 'Main Warehouse', 'MAIN', NULL, NULL, 1, 1, '2026-12-04 11:13:50', '2026-12-04 11:13:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warehouse_stocks`
--

DROP TABLE IF EXISTS `warehouse_stocks`;
CREATE TABLE IF NOT EXISTS `warehouse_stocks` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED NOT NULL,
  `warehouse_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` decimal(14,3) NOT NULL DEFAULT '0.000',
  `avg_cost` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warehouse_stocks_warehouse_id_product_id_unique` (`warehouse_id`,`product_id`),
  KEY `warehouse_stocks_product_id_foreign` (`product_id`),
  KEY `warehouse_stocks_tenant_id_product_id_index` (`tenant_id`,`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouse_stocks`
--

INSERT INTO `warehouse_stocks` (`id`, `tenant_id`, `warehouse_id`, `product_id`, `quantity`, `avg_cost`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 80.000, 12.5000, '2026-12-04 11:13:44', '2026-12-04 11:13:44'),
(2, 1, 1, 2, 120.000, 6.0000, '2026-12-04 11:13:44', '2026-12-04 11:13:44'),
(3, 1, 1, 3, 60.000, 3.2000, '2026-12-04 11:13:44', '2026-12-04 11:13:44'),
(4, 1, 1, 4, 45.000, 4.1000, '2026-12-04 11:13:44', '2026-12-04 11:13:44'),
(5, 1, 1, 5, 150.000, 2.4000, '2026-12-04 11:13:44', '2026-12-04 11:13:44'),
(6, 1, 1, 6, 200.000, 1.8000, '2026-12-04 11:13:44', '2026-12-04 11:13:44'),
(7, 1, 1, 7, 30.000, 6.4000, '2026-12-04 11:13:45', '2026-12-04 11:13:45'),
(8, 1, 1, 8, 25.000, 9.8000, '2026-12-04 11:13:45', '2026-12-04 11:13:45'),
(9, 1, 1, 9, 70.000, 3.6000, '2026-12-04 11:13:45', '2026-12-04 11:13:45'),
(10, 1, 1, 10, 18.000, 18.0000, '2026-12-04 11:13:45', '2026-12-04 11:13:45'),
(11, 1, 1, 11, 55.000, 4.2500, '2026-12-04 11:13:45', '2026-12-04 11:13:45'),
(12, 1, 1, 12, 35.000, 7.1000, '2026-12-04 11:13:46', '2026-12-04 11:13:46'),
(13, 2, 2, 13, 80.000, 12.5000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(14, 2, 2, 14, 120.000, 6.0000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(15, 2, 2, 15, 60.000, 3.2000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(16, 2, 2, 16, 45.000, 4.1000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(17, 2, 2, 17, 150.000, 2.4000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(18, 2, 2, 18, 200.000, 1.8000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(19, 2, 2, 19, 30.000, 6.4000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(20, 2, 2, 20, 25.000, 9.8000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(21, 2, 2, 21, 70.000, 3.6000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(22, 2, 2, 22, 18.000, 18.0000, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(23, 2, 2, 23, 55.000, 4.2500, '2026-12-04 11:13:51', '2026-12-04 11:13:51'),
(24, 2, 2, 24, 35.000, 7.1000, '2026-12-04 11:13:51', '2026-12-04 11:13:51');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `brands_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cash_registers`
--
ALTER TABLE `cash_registers`
  ADD CONSTRAINT `cash_registers_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cash_transactions`
--
ALTER TABLE `cash_transactions`
  ADD CONSTRAINT `cash_transactions_cash_register_id_foreign` FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cash_transactions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cash_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `categories_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  ADD CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coupon_usages_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `coupon_usages_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_customer_group_id_foreign` FOREIGN KEY (`customer_group_id`) REFERENCES `customer_groups` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `customers_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_groups`
--
ALTER TABLE `customer_groups`
  ADD CONSTRAINT `customer_groups_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_expense_category_id_foreign` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD CONSTRAINT `expense_categories_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD CONSTRAINT `financial_transactions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `financial_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `plan_features`
--
ALTER TABLE `plan_features`
  ADD CONSTRAINT `plan_features_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_images_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchases_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_payments`
--
ALTER TABLE `purchase_payments`
  ADD CONSTRAINT `purchase_payments_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `returns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `returns_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `return_items`
--
ALTER TABLE `return_items`
  ADD CONSTRAINT `return_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `return_items_return_id_foreign` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `roles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sale_payments`
--
ALTER TABLE `sale_payments`
  ADD CONSTRAINT `sale_payments_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`),
  ADD CONSTRAINT `subscriptions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `suppliers_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_replies`
--
ALTER TABLE `support_replies`
  ADD CONSTRAINT `support_replies_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tenants`
--
ALTER TABLE `tenants`
  ADD CONSTRAINT `tenants_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tenant_domains`
--
ALTER TABLE `tenant_domains`
  ADD CONSTRAINT `tenant_domains_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tenant_settings`
--
ALTER TABLE `tenant_settings`
  ADD CONSTRAINT `tenant_settings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `usage_records`
--
ALTER TABLE `usage_records`
  ADD CONSTRAINT `usage_records_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD CONSTRAINT `warehouses_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warehouse_stocks`
--
ALTER TABLE `warehouse_stocks`
  ADD CONSTRAINT `warehouse_stocks_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `warehouse_stocks_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `warehouse_stocks_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
