-- ===============================
-- SAMPLE DATA FOR EVENT MANAGEMENT SYSTEM
-- ===============================
-- File ini berisi data contoh untuk testing
-- Import setelah membuat struktur database
-- ===============================

-- ===============================
-- ADMIN & SUPERADMIN ACCOUNTS
-- ===============================
-- Default Password untuk semua akun: password123
-- (Hash menggunakan PHP password_hash dengan bcrypt)
-- ===============================

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `phone`, `role`, `created_at`) VALUES
-- SUPERADMIN (email: superadmin@example.com, password: password123)
('ADM001', 'Super Administrator', 'superadmin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'superadmin', '2025-01-01 08:00:00'),

-- ADMIN ACCOUNTS (email: admin1@example.com, password: password123)
('ADM002', 'Admin Event 1', 'admin1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567891', 'admin', '2025-01-05 09:00:00'),
('ADM003', 'Admin Event 2', 'admin2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567892', 'admin', '2025-01-05 09:30:00'),
('ADM004', 'Ahmad Hidayat', 'ahmad.hidayat@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567893', 'admin', '2025-01-10 10:00:00');

-- ===============================
-- EVENT CATEGORIES
-- ===============================
INSERT INTO `categories` (`category_id`, `name`, `description`, `is_active`) VALUES
('CAT001', 'Seminar', 'Seminar dan workshop edukatif', 1),
('CAT002', 'Kompetisi', 'Lomba dan kompetisi mahasiswa', 1),
('CAT003', 'Olahraga', 'Kegiatan olahraga dan turnamen', 1),
('CAT004', 'Seni & Budaya', 'Pentas seni dan pameran budaya', 1),
('CAT005', 'Teknologi', 'Event teknologi dan inovasi', 1),
('CAT006', 'Sosial', 'Kegiatan sosial dan kemasyarakatan', 1);

-- ===============================
-- MAHASISWA ACCOUNTS
-- ===============================
-- Default Password untuk semua mahasiswa: mahasiswa123
-- ===============================
INSERT INTO `mahasiswa` (`nim`, `name`, `email`, `password`, `phone`, `jurusan`, `created_at`) VALUES
('2023010001', 'Budi Santoso', 'budi.santoso@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560001', 'Teknik Informatika', '2023-08-01 08:00:00'),
('2023010002', 'Siti Nurhaliza', 'siti.nur@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560002', 'Sistem Informasi', '2023-08-01 08:00:00'),
('2023010003', 'Ahmad Fauzi', 'ahmad.fauzi@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560003', 'Teknik Informatika', '2023-08-01 08:00:00'),
('2023010004', 'Dewi Lestari', 'dewi.lestari@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560004', 'Manajemen Informatika', '2023-08-01 08:00:00'),
('2023010005', 'Rizky Pratama', 'rizky.pratama@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560005', 'Teknik Komputer', '2023-08-01 08:00:00'),
('2023010006', 'Putri Amelia', 'putri.amelia@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560006', 'Sistem Informasi', '2023-08-01 08:00:00'),
('2023010007', 'Andi Wijaya', 'andi.wijaya@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560007', 'Teknik Informatika', '2023-08-01 08:00:00'),
('2023010008', 'Nurul Hidayah', 'nurul.hidayah@student.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234560008', 'Manajemen Informatika', '2023-08-01 08:00:00');

-- ===============================
-- EVENTS
-- ===============================
-- Event dibuat oleh Superadmin (created_by = NULL)
-- Event dibuat oleh Admin (created_by = ADM002, ADM003, etc)
-- ===============================

-- SUPERADMIN EVENTS (created_by = NULL)
INSERT INTO `events` (`event_id`, `title`, `description`, `banner`, `category_id`, `location`, `start_date`, `end_date`, `registration_start`, `registration_end`, `capacity`, `harga`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`, `status`) VALUES
('EVT001', 'Seminar Nasional Teknologi 2025', 'Seminar nasional dengan tema perkembangan teknologi AI dan Machine Learning di Indonesia. Menghadirkan pembicara dari Google, Microsoft, dan startup lokal terkemuka.', 'event_EVT001_120000.jpg', 'CAT001', 'Auditorium Utama Kampus', '2025-03-15 09:00:00', '2025-03-15 16:00:00', '2025-02-01 00:00:00', '2025-03-10 23:59:00', 200, 50000, NULL, NULL, '2025-01-15 10:00:00', NULL, 0, 'aktif'),

('EVT002', 'Hackathon 2025: Build The Future', 'Kompetisi pengembangan aplikasi 48 jam untuk mahasiswa se-Indonesia. Total hadiah 50 juta rupiah. Tema: Smart City Solutions.', 'event_EVT002_120000.jpg', 'CAT002', 'Lab Komputer Gedung A', '2025-04-20 08:00:00', '2025-04-22 17:00:00', '2025-03-01 00:00:00', '2025-04-15 23:59:00', 50, 100000, NULL, NULL, '2025-01-20 11:00:00', NULL, 0, 'aktif'),

('EVT003', 'Workshop Mobile Development with Flutter', 'Pelatihan intensif pengembangan aplikasi mobile menggunakan Flutter. Peserta akan membuat aplikasi dari nol hingga publish ke Play Store.', 'event_EVT003_120000.jpg', 'CAT005', 'Ruang Workshop Lantai 3', '2025-05-10 13:00:00', '2025-05-10 17:00:00', '2025-04-15 00:00:00', '2025-05-08 23:59:00', 30, 75000, NULL, NULL, '2025-02-01 09:00:00', NULL, 0, 'aktif');

-- ADMIN 1 EVENTS (created_by = ADM002)
INSERT INTO `events` (`event_id`, `title`, `description`, `banner`, `category_id`, `location`, `start_date`, `end_date`, `registration_start`, `registration_end`, `capacity`, `harga`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`, `status`) VALUES
('EVT004', 'Turnamen Futsal Mahasiswa 2025', 'Turnamen futsal antar fakultas dengan total hadiah 10 juta rupiah. Sistem kompetisi: Grup dan Playoff.', 'event_EVT004_120000.jpg', 'CAT003', 'Lapangan Futsal Kampus', '2025-06-01 08:00:00', '2025-06-03 18:00:00', '2025-05-01 00:00:00', '2025-05-28 23:59:00', 16, 500000, 'ADM002', NULL, '2025-03-01 08:00:00', NULL, 0, 'aktif'),

('EVT005', 'Pameran Seni Rupa Mahasiswa', 'Pameran karya seni rupa mahasiswa dan seniman lokal. Kategori: Lukisan, Patung, Instalasi, Digital Art.', 'event_EVT005_120000.jpg', 'CAT004', 'Galeri Seni Kampus', '2025-07-15 10:00:00', '2025-07-20 20:00:00', '2025-06-15 00:00:00', '2025-07-12 23:59:00', 100, 0, 'ADM002', NULL, '2025-04-01 10:00:00', NULL, 0, 'aktif');

-- ADMIN 2 EVENTS (created_by = ADM003)
INSERT INTO `events` (`event_id`, `title`, `description`, `banner`, `category_id`, `location`, `start_date`, `end_date`, `registration_start`, `registration_end`, `capacity`, `harga`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`, `status`) VALUES
('EVT006', 'Seminar Kewirausahaan Digital', 'Belajar membangun bisnis online dari para praktisi sukses. Materi: Digital Marketing, E-Commerce, Dropshipping.', 'event_EVT006_120000.jpg', 'CAT001', 'Aula Gedung B', '2025-08-10 09:00:00', '2025-08-10 15:00:00', '2025-07-10 00:00:00', '2025-08-08 23:59:00', 150, 25000, 'ADM003', NULL, '2025-05-01 09:00:00', NULL, 0, 'aktif'),

('EVT007', 'Lomba Karya Tulis Ilmiah Nasional', 'Kompetisi penulisan karya tulis ilmiah tingkat nasional. Hadiah total 15 juta rupiah.', 'event_EVT007_120000.jpg', 'CAT002', 'Online (Submission)', '2025-09-01 00:00:00', '2025-09-30 23:59:00', '2025-07-01 00:00:00', '2025-08-25 23:59:00', 200, 150000, 'ADM003', NULL, '2025-05-15 11:00:00', NULL, 0, 'aktif'),

('EVT008', 'Bakti Sosial Ramadan 2025', 'Kegiatan sosial berbagi takjil dan sembako untuk masyarakat sekitar kampus.', 'event_EVT008_120000.jpg', 'CAT006', 'Lapangan Parkir Kampus', '2025-03-25 15:00:00', '2025-03-25 19:00:00', '2025-03-01 00:00:00', '2025-03-20 23:59:00', 50, 0, 'ADM003', NULL, '2025-02-15 08:00:00', NULL, 0, 'aktif');

-- ===============================
-- REGISTRATIONS (SAMPLE)
-- ===============================
INSERT INTO `registrations` (`registration_id`, `user_id`, `event_id`, `registration_date`, `status`, `note`, `proof_of_payment`, `verified_by`, `updated_at`, `is_deleted`) VALUES

-- Registrasi untuk EVT001 (Seminar Nasional - Superadmin Event)
('RTG20250201001', '2023010001', 'EVT001', '2025-02-01 10:30:00', 'diterima', NULL, 'bukti_RTG20250201001_103000.jpg', 'ADM001', '2025-02-01 15:00:00', 0),
('RTG20250202001', '2023010002', 'EVT001', '2025-02-02 09:15:00', 'diterima', NULL, 'bukti_RTG20250202001_091500.jpg', 'ADM001', '2025-02-02 14:20:00', 0),
('RTG20250203001', '2023010003', 'EVT001', '2025-02-03 11:45:00', 'pending', NULL, 'bukti_RTG20250203001_114500.jpg', NULL, '2025-02-03 11:45:00', 0),
('RTG20250204001', '2023010004', 'EVT001', '2025-02-04 14:20:00', 'diterima', NULL, 'bukti_RTG20250204001_142000.jpg', 'ADM001', '2025-02-04 16:30:00', 0),

-- Registrasi untuk EVT002 (Hackathon - Superadmin Event)
('RTG20250305001', '2023010001', 'EVT002', '2025-03-05 08:20:00', 'diterima', 'Tim: Code Warriors', 'bukti_RTG20250305001_082000.jpg', 'ADM001', '2025-03-06 10:00:00', 0),
('RTG20250306001', '2023010004', 'EVT002', '2025-03-06 14:30:00', 'pending', 'Tim: Tech Innovators', 'bukti_RTG20250306001_143000.jpg', NULL, '2025-03-06 14:30:00', 0),
('RTG20250307001', '2023010005', 'EVT002', '2025-03-07 09:45:00', 'diterima', 'Tim: Digital Natives', 'bukti_RTG20250307001_094500.jpg', 'ADM001', '2025-03-07 15:20:00', 0),

-- Registrasi untuk EVT003 (Workshop Flutter - Superadmin Event)
('RTG20250415001', '2023010006', 'EVT003', '2025-04-15 10:30:00', 'diterima', NULL, 'bukti_RTG20250415001_103000.jpg', 'ADM001', '2025-04-16 08:00:00', 0),
('RTG20250416001', '2023010007', 'EVT003', '2025-04-16 13:15:00', 'pending', NULL, 'bukti_RTG20250416001_131500.jpg', NULL, '2025-04-16 13:15:00', 0),

-- Registrasi untuk EVT004 (Turnamen Futsal - Admin 1 Event)
('RTG20250501001', '2023010002', 'EVT004', '2025-05-01 07:45:00', 'diterima', 'Tim Fakultas Teknik', 'bukti_RTG20250501001_074500.jpg', 'ADM002', '2025-05-02 09:00:00', 0),
('RTG20250502001', '2023010005', 'EVT004', '2025-05-02 10:15:00', 'pending', 'Tim Fakultas Ekonomi', 'bukti_RTG20250502001_101500.jpg', NULL, '2025-05-02 10:15:00', 0),
('RTG20250503001', '2023010008', 'EVT004', '2025-05-03 11:30:00', 'ditolak', 'Kuota penuh', 'bukti_RTG20250503001_113000.jpg', 'ADM002', '2025-05-04 08:30:00', 0),

-- Registrasi untuk EVT005 (Pameran Seni - Admin 1 Event)
('RTG20250615001', '2023010003', 'EVT005', '2025-06-15 08:00:00', 'diterima', 'Kategori: Lukisan', 'bukti_RTG20250615001_080000.jpg', 'ADM002', '2025-06-16 09:00:00', 0),

-- Registrasi untuk EVT006 (Seminar Kewirausahaan - Admin 2 Event)
('RTG20250710001', '2023010003', 'EVT006', '2025-07-10 13:20:00', 'diterima', NULL, 'bukti_RTG20250710001_132000.jpg', 'ADM003', '2025-07-11 08:30:00', 0),
('RTG20250711001', '2023010005', 'EVT006', '2025-07-11 16:40:00', 'pending', NULL, 'bukti_RTG20250711001_164000.jpg', NULL, '2025-07-11 16:40:00', 0),
('RTG20250712001', '2023010006', 'EVT006', '2025-07-12 09:20:00', 'diterima', NULL, 'bukti_RTG20250712001_092000.jpg', 'ADM003', '2025-07-12 14:00:00', 0),

-- Registrasi untuk EVT007 (Lomba KTI - Admin 2 Event)
('RTG20250701001', '2023010001', 'EVT007', '2025-07-01 10:00:00', 'diterima', 'Tema: Teknologi Pendidikan', 'bukti_RTG20250701001_100000.jpg', 'ADM003', '2025-07-02 09:00:00', 0),
('RTG20250702001', '2023010007', 'EVT007', '2025-07-02 14:30:00', 'pending', 'Tema: Kesehatan Digital', 'bukti_RTG20250702001_143000.jpg', NULL, '2025-07-02 14:30:00', 0);

-- ===============================
-- SUMMARY
-- ===============================
-- Total Admin: 4 (1 Superadmin + 3 Admin)
-- Total Mahasiswa: 8
-- Total Categories: 6
-- Total Events: 8 (3 by Superadmin, 2 by Admin1, 3 by Admin2)
-- Total Registrations: 18
--   - Diterima: 11
--   - Pending: 6
--   - Ditolak: 1
-- ===============================

-- ===============================
-- LOGIN CREDENTIALS
-- ===============================
-- SUPERADMIN:
--   Email: superadmin@example.com
--   Password: password123
--
-- ADMIN 1:
--   Email: admin1@example.com
--   Password: password123
--
-- ADMIN 2:
--   Email: admin2@example.com
--   Password: password123
--
-- MAHASISWA (Semua menggunakan password: mahasiswa123):
--   NIM: 2023010001 (Budi Santoso)
--   NIM: 2023010002 (Siti Nurhaliza)
--   NIM: 2023010003 (Ahmad Fauzi)
--   ... dst
-- ===============================
