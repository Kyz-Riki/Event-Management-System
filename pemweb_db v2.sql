-- ===============================
-- Table: admin
-- ===============================
CREATE TABLE `admin` (
  `id` varchar(6) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('superadmin','admin') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===============================
-- Table: categories
-- ===============================
CREATE TABLE `categories` (
  `category_id` varchar(6) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===============================
-- Table: events
-- ===============================
CREATE TABLE `events` (
  `event_id` varchar(6) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `category_id` varchar(6) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `registration_start` datetime DEFAULT NULL,
  `registration_end` datetime DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif','draft') NOT NULL DEFAULT 'draft',
  `harga` INT UNSIGNED NOT NULL,
  `created_by` varchar(6) DEFAULT NULL,
  `updated_by` varchar(6) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`event_id`),
  KEY `category_id` (`category_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `events_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  CONSTRAINT `events_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===============================
-- Table: mahasiswa
-- ===============================
CREATE TABLE `mahasiswa` (
  `nim` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`nim`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===============================
-- Table: registrations
-- ===============================
CREATE TABLE `registrations` (
  `registration_id` varchar(14) NOT NULL,
  `user_id` varchar(10) NOT NULL COMMENT 'NIM Mahasiswa',
  `event_id` varchar(6) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `proof_of_payment` varchar(255) NOT NULL,
  `verified_by` varchar(10) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`registration_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_event_id` (`event_id`),
  KEY `idx_status` (`status`),
  KEY `idx_registrations_event_user` (`event_id`,`user_id`),
  KEY `idx_registrations_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ===============================
-- Sample Data: Admin & Superadmin
-- ===============================
-- Password: superadmin123 (hashed)
-- Password: admin123 (hashed)
INSERT INTO `admin` (`id`, `name`, `email`, `password`, `phone`, `role`, `created_at`) VALUES
('ADM001', 'Super Administrator', 'superadmin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'superadmin', '2025-01-01 08:00:00'),
('ADM002', 'Admin Event 1', 'admin1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567891', 'admin', '2025-01-05 09:00:00'),
('ADM003', 'Admin Event 2', 'admin2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567892', 'admin', '2025-01-05 09:30:00');

-- ===============================
-- Sample Data: Categories
-- ===============================
INSERT INTO `categories` (`category_id`, `name`, `description`, `is_active`) VALUES
('CAT001', 'Seminar', 'Seminar dan workshop edukatif', 1),
('CAT002', 'Kompetisi', 'Lomba dan kompetisi mahasiswa', 1),
('CAT003', 'Olahraga', 'Kegiatan olahraga dan turnamen', 1),
('CAT004', 'Seni & Budaya', 'Pentas seni dan pameran budaya', 1),
('CAT005', 'Teknologi', 'Event teknologi dan inovasi', 1);

-- ===============================
-- Sample Data: Mahasiswa
-- ===============================
-- Password: mahasiswa123 (hashed)
INSERT INTO `mahasiswa` (`nim`, `name`, `email`, `password`, `phone`, `jurusan`, `created_at`) VALUES
('2023010001', 'Budi Santoso', 'budi.santoso@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560001', 'Teknik Informatika', '2023-08-01 08:00:00'),
('2023010002', 'Siti Nurhaliza', 'siti.nur@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560002', 'Sistem Informasi', '2023-08-01 08:00:00'),
('2023010003', 'Ahmad Fauzi', 'ahmad.fauzi@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560003', 'Teknik Informatika', '2023-08-01 08:00:00'),
('2023010004', 'Dewi Lestari', 'dewi.lestari@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560004', 'Manajemen Informatika', '2023-08-01 08:00:00'),
('2023010005', 'Rizky Pratama', 'rizky.pratama@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560005', 'Teknik Komputer', '2023-08-01 08:00:00');

-- ===============================
-- Sample Data: Events
-- ===============================
INSERT INTO `events` (`event_id`, `title`, `description`, `banner`, `category_id`, `location`, `start_date`, `end_date`, `registration_start`, `registration_end`, `capacity`, `harga`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`, `status`) VALUES
-- Event dari Superadmin (created_by = NULL untuk superadmin)
('EVT001', 'Seminar Nasional Teknologi 2025', 'Seminar nasional dengan tema perkembangan teknologi AI dan Machine Learning di Indonesia', 'event_EVT001_120000.jpg', 'CAT001', 'Auditorium Utama Kampus', '2025-03-15 09:00:00', '2025-03-15 16:00:00', '2025-02-01 00:00:00', '2025-03-10 23:59:00', 200, 50000, NULL, NULL, '2025-01-15 10:00:00', NULL, 0, 'aktif'),
('EVT002', 'Hackathon 2025', 'Kompetisi pengembangan aplikasi 48 jam untuk mahasiswa se-Indonesia', 'event_EVT002_120000.jpg', 'CAT002', 'Lab Komputer Gedung A', '2025-04-20 08:00:00', '2025-04-22 17:00:00', '2025-03-01 00:00:00', '2025-04-15 23:59:00', 50, 100000, NULL, NULL, '2025-01-20 11:00:00', NULL, 0, 'aktif'),
('EVT003', 'Workshop Mobile Development', 'Pelatihan pengembangan aplikasi mobile menggunakan Flutter', 'event_EVT003_120000.jpg', 'CAT005', 'Ruang Workshop Lantai 3', '2025-05-10 13:00:00', '2025-05-10 17:00:00', '2025-04-15 00:00:00', '2025-05-08 23:59:00', 30, 75000, NULL, NULL, '2025-02-01 09:00:00', NULL, 0, 'aktif'),

-- Event dari Admin 1
('EVT004', 'Turnamen Futsal Mahasiswa', 'Turnamen futsal antar fakultas dengan total hadiah 10 juta rupiah', 'event_EVT004_120000.jpg', 'CAT003', 'Lapangan Futsal Kampus', '2025-06-01 08:00:00', '2025-06-03 18:00:00', '2025-05-01 00:00:00', '2025-05-28 23:59:00', 16, 500000, 'ADM002', NULL, '2025-03-01 08:00:00', NULL, 0, 'aktif'),
('EVT005', 'Pameran Seni Rupa', 'Pameran karya seni rupa mahasiswa dan seniman lokal', 'event_EVT005_120000.jpg', 'CAT004', 'Galeri Seni Kampus', '2025-07-15 10:00:00', '2025-07-20 20:00:00', '2025-06-15 00:00:00', '2025-07-12 23:59:00', 100, 0, 'ADM002', NULL, '2025-04-01 10:00:00', NULL, 0, 'aktif'),

-- Event dari Admin 2
('EVT006', 'Seminar Kewirausahaan Digital', 'Belajar membangun bisnis online dari para praktisi sukses', 'event_EVT006_120000.jpg', 'CAT001', 'Aula Gedung B', '2025-08-10 09:00:00', '2025-08-10 15:00:00', '2025-07-10 00:00:00', '2025-08-08 23:59:00', 150, 25000, 'ADM003', NULL, '2025-05-01 09:00:00', NULL, 0, 'aktif'),
('EVT007', 'Lomba Karya Tulis Ilmiah', 'Kompetisi penulisan karya ilmiah tingkat nasional', 'event_EVT007_120000.jpg', 'CAT002', 'Online (Submission)', '2025-09-01 00:00:00', '2025-09-30 23:59:00', '2025-07-01 00:00:00', '2025-08-25 23:59:00', 200, 150000, 'ADM003', NULL, '2025-05-15 11:00:00', NULL, 0, 'aktif');

-- ===============================
-- Sample Data: Registrations
-- ===============================
INSERT INTO `registrations` (`registration_id`, `user_id`, `event_id`, `registration_date`, `status`, `note`, `proof_of_payment`, `verified_by`, `updated_at`, `is_deleted`) VALUES
-- Registrasi untuk EVT001 (Seminar Nasional - Superadmin Event)
('RTG20250201001', '2023010001', 'EVT001', '2025-02-01 10:30:00', 'diterima', NULL, 'bukti_RTG20250201001_103000.jpg', 'ADM001', '2025-02-01 15:00:00', 0),
('RTG20250202001', '2023010002', 'EVT001', '2025-02-02 09:15:00', 'diterima', NULL, 'bukti_RTG20250202001_091500.jpg', 'ADM001', '2025-02-02 14:20:00', 0),
('RTG20250203001', '2023010003', 'EVT001', '2025-02-03 11:45:00', 'pending', NULL, 'bukti_RTG20250203001_114500.jpg', NULL, '2025-02-03 11:45:00', 0),

-- Registrasi untuk EVT002 (Hackathon - Superadmin Event)
('RTG20250305001', '2023010001', 'EVT002', '2025-03-05 08:20:00', 'diterima', 'Tim: Code Warriors', 'bukti_RTG20250305001_082000.jpg', 'ADM001', '2025-03-06 10:00:00', 0),
('RTG20250306001', '2023010004', 'EVT002', '2025-03-06 14:30:00', 'pending', 'Tim: Tech Innovators', 'bukti_RTG20250306001_143000.jpg', NULL, '2025-03-06 14:30:00', 0),

-- Registrasi untuk EVT004 (Turnamen Futsal - Admin 1 Event)
('RTG20250501001', '2023010002', 'EVT004', '2025-05-01 07:45:00', 'diterima', 'Tim Fakultas Teknik', 'bukti_RTG20250501001_074500.jpg', 'ADM002', '2025-05-02 09:00:00', 0),
('RTG20250502001', '2023010005', 'EVT004', '2025-05-02 10:15:00', 'pending', 'Tim Fakultas Ekonomi', 'bukti_RTG20250502001_101500.jpg', NULL, '2025-05-02 10:15:00', 0),

-- Registrasi untuk EVT006 (Seminar Kewirausahaan - Admin 2 Event)
('RTG20250710001', '2023010003', 'EVT006', '2025-07-10 13:20:00', 'diterima', NULL, 'bukti_RTG20250710001_132000.jpg', 'ADM003', '2025-07-11 08:30:00', 0),
('RTG20250711001', '2023010005', 'EVT006', '2025-07-11 16:40:00', 'ditolak', 'Kuota penuh', 'bukti_RTG20250711001_164000.jpg', 'ADM003', '2025-07-12 09:00:00', 0);

ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `events_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id`);
COMMIT;
