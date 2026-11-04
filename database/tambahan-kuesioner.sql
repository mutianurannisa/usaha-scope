-- Tambahan tabel untuk kuesioner kesehatan organisasi (6 faktor) + hasil dari n8n
-- Cara pakai: phpMyAdmin > pilih database `usaha-scope` > tab Import > pilih file ini.
USE `usaha-scope`;

CREATE TABLE IF NOT EXISTS `org_surveys` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `jawaban` JSON NOT NULL,
  `skor_faktor` JSON NOT NULL,
  `total_skor` DECIMAL(4,1) NOT NULL,
  `skor100` TINYINT UNSIGNED NOT NULL,
  `status` VARCHAR(20) NOT NULL,
  `label` VARCHAR(40) NOT NULL,
  `rekomendasi` TEXT NOT NULL,
  `sumber` VARCHAR(10) NOT NULL DEFAULT 'lokal',
  `catatan` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `org_surveys_business_id_created_at_index` (`business_id`, `created_at`),
  CONSTRAINT `org_surveys_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
