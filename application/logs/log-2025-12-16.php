<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-16 07:45:45 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 07:54:00 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 07:54:04 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 07:54:04 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 08:08:12 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 08:08:12 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 08:09:29 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 08:09:29 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 08:15:22 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 08:15:22 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 08:20:15 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 08:41:37 --> Query error: Unknown column 'a.nama_produk' in 'field list' - Invalid query: SELECT
             DISTINCT a.nama_produk AS id,
             a.nama_produk AS text
         FROM m_suplyer a
         WHERE a.isdeleted = 0
           AND a.status_aktif = 'Aktif'
           AND a.nama_produk IS NOT NULL
           AND a.nama_produk != '' AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:41:55 --> Query error: Unknown column 'a.nama_produk' in 'field list' - Invalid query: SELECT
             DISTINCT a.nama_produk AS id,
             a.nama_produk AS text
         FROM m_suplyer a
         WHERE a.isdeleted = 0
           AND a.status_aktif = 'Aktif'
           AND a.nama_produk IS NOT NULL
           AND a.nama_produk != '' AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:42:20 --> Query error: Unknown column 'a.nama_produk' in 'field list' - Invalid query: SELECT
             DISTINCT a.nama_produk AS id,
             a.nama_produk AS text
         FROM m_suplyer a
         WHERE a.isdeleted = 0
           AND a.status_aktif = 'Aktif'
           AND a.nama_produk IS NOT NULL
           AND a.nama_produk != '' AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:49:53 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ') AS created, IFNULL(t.status, 'O') AS status, -- Mapping ke variabel lama 'supl' at line 7 - Invalid query: SELECT t.id, t.idsuplyer, CONCAT(
                'PB', DATE_FORMAT(COALESCE(t.tanggal_pembelian, t.created), '%Y%m%d'), LPAD(t.id, 4, '0')
            ) AS kode, s.kode AS kode_supplier, t.alamat, t.kategori, t.sub_kategori, -- AMBIL NAMA PRODUK DARI m_suplyer.nama (jika di t_pembelian kosong)
            -- Logic Baru: s.nama adalah Nama Produk
            COALESCE(t.nama_produk, s.nama) as nama_produk, -- Logic Baru: s.nama_supplier adalah Nama Supplier s.nama_supplier, t.qty, t.harga, t.total, t.foto_bukti, COALESCE(
                DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d'), DATE_FORMAT(t.created, '%Y-%m-%d')
            ) AS created, IFNULL(t.status, 'O') AS status, -- Mapping ke variabel lama 'suplyer' agar frontend tidak error
            s.nama_supplier AS suplyer
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) = 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) = 2025
ORDER BY `created` DESC
ERROR - 2025-12-16 08:50:05 --> Query error: Unknown column 'a.nama_produk' in 'field list' - Invalid query: SELECT
             DISTINCT a.nama_produk AS id,
             a.nama_produk AS text
         FROM m_suplyer a
         WHERE a.isdeleted = 0
           AND a.status_aktif = 'Aktif'
           AND a.nama_produk IS NOT NULL
           AND a.nama_produk != '' AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:55:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ') AS created, IFNULL(t.status, 'O') AS status, -- Mapping ke variabel lama 'supl' at line 7 - Invalid query: SELECT t.id, t.idsuplyer, CONCAT(
                'PB', DATE_FORMAT(COALESCE(t.tanggal_pembelian, t.created), '%Y%m%d'), LPAD(t.id, 4, '0')
            ) AS kode, s.kode AS kode_supplier, t.alamat, t.kategori, t.sub_kategori, -- AMBIL NAMA PRODUK DARI m_suplyer.nama (jika di t_pembelian kosong)
            -- Logic Baru: s.nama adalah Nama Produk
            COALESCE(t.nama_produk, s.nama) as nama_produk, -- Logic Baru: s.nama_supplier adalah Nama Supplier s.nama_supplier, t.qty, t.harga, t.total, t.foto_bukti, COALESCE(
                DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d'), DATE_FORMAT(t.created, '%Y-%m-%d')
            ) AS created, IFNULL(t.status, 'O') AS status, -- Mapping ke variabel lama 'suplyer' agar frontend tidak error
            s.nama_supplier AS suplyer
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) = 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) = 2025
ORDER BY `created` DESC
ERROR - 2025-12-16 08:57:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:57:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:57:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:58:02 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:58:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:58:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:59:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 08:59:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:01:34 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 09:01:38 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 09:01:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 09:01:53 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 09:01:53 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 09:03:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025' at line 6 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ERROR - 2025-12-16 09:03:46 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025' at line 6 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ERROR - 2025-12-16 09:03:58 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025' at line 6 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ERROR - 2025-12-16 09:06:07 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ') AS created, IFNULL(t.status, 'O') AS status, s.nama_supplier AS suplyer
FROM `' at line 6 - Invalid query: SELECT t.id, t.idsuplyer, CONCAT(
                'PB', DATE_FORMAT(COALESCE(t.tanggal_pembelian, t.created), '%Y%m%d'), LPAD(t.id, 4, '0')
            ) AS kode, s.kode AS kode_supplier, t.alamat, t.kategori, t.sub_kategori, -- AMBIL NAMA PRODUK DARI m_suplyer.nama (jika di t_pembelian kosong)
            COALESCE(t.nama_produk, s.nama) as nama_produk, -- Logic Baru: s.nama_supplier adalah Nama Supplier s.nama_supplier, t.qty, t.harga, t.total, t.foto_bukti, COALESCE(
                DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d'), DATE_FORMAT(t.created, '%Y-%m-%d')
            ) AS created, IFNULL(t.status, 'O') AS status, s.nama_supplier AS suplyer
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) = 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) = 2025
ORDER BY `created` DESC
ERROR - 2025-12-16 09:08:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:08:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:08:40 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:10:10 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:10:12 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:10:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:13:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:13:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 8 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:13:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama_supplier LIKE '%%' LIMIT 50' at line 10 - Invalid query: SELECT DISTINCT
                  nama_supplier AS id,
                  nama_supplier AS text,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
               AND nama_supplier IS NOT NULL 
               AND nama_supplier != ''
             ORDER BY nama_supplier ASC AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:14:04 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND a.nama LIKE '%%' LIMIT 50' at line 9 - Invalid query: SELECT
                  id,
                  nama AS text,
                  nama,
                  nama_supplier
             FROM m_suplyer
             WHERE isdeleted = 0
               AND status_aktif = 'Aktif'
             ORDER BY nama ASC AND a.nama LIKE '%%' LIMIT 50
ERROR - 2025-12-16 09:52:55 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 09:52:59 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 09:53:08 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 09:53:12 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 09:53:12 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:19:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:19:32 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 10:19:32 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:29:58 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `qty` = 10, `harga` = 10000, `total` = 100000, `tanggal_pembelian` = '2025-12-16', `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `updated` = '2025-12-16 10:29:58', `idsuplyer` = '3b3b5fb3-d3e0-11f0-b7f0-475bf1a66e34', `kode_supplier` = 'SUAAB', `alamat` = 'Jl. Sehat Selalu No. 5, Kota Contoh', `kategori` = 'Klinik / Praktek Dokter', `sub_kategori` = 'Klinik Spesialis', `nama_produk` = 'Cerebrofort Gold Strawberry'
WHERE `id` = '32'
ERROR - 2025-12-16 10:33:12 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:48:00 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 10:48:00 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:48:01 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 10:48:22 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:52:05 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 10:52:05 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:52:05 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 10:55:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 10:56:22 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 10:56:22 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:23:08 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:23:09 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:25:34 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 11:27:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:28:21 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:28:21 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:28:25 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:28:25 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:30:50 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:46:38 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:46:38 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:46:40 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:46:40 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:46:47 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:46:47 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:50:31 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:50:31 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:54:08 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:08 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:54:29 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 11:54:29 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 11:54:39 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:54:45 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:45 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:54:47 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:48 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:51 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:51 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:54:51 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:57 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:54:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:54:58 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:59:43 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 11:59:43 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 11:59:43 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 12:06:48 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:06:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:07:20 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:07:20 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:07:20 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:36 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:36 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:11:36 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:50 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:50 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:11:51 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:54 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:11:54 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:56 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:11:56 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:11:56 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:22:42 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:22:42 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:22:42 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:26:50 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:26:50 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:26:50 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:32:00 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 12:32:00 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 12:32:00 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:11:37 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 13:11:39 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 13:11:47 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:11:54 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:11:54 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:41:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:41:17 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:41:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:42:26 --> Query error: Duplicate entry 'PT001' for key 'm_suplyer.uq_kode_supplier_pt' - Invalid query: INSERT INTO `m_suplyer` (`kode`, `nama`, `nama_supplier`, `idkategori`, `idsubkategori`, `alamat`, `kondisi_pengiriman`, `telepon`, `keterangan`, `foto_produk`, `kode_supplier_pt`, `kategori`, `sub_kategori`, `status_aktif`, `num`, `isdeleted`, `useri`, `iduseri`, `created`, `id`, `idbarang`) VALUES ('SUAAR', 'Komix', 'PT. Komix Indonesia Persero', '694bbeb0-d3db-11f0-b7f0-475bf1a66e34', '2c393e2a-d3de-11f0-b7f0-475bf1a66e34', 'jl. Komix no. 25', 'dikirim menggunakan armada reguler', '0223134521', 'pengiriman low risk', '', 'PT001', 'Distributor / Subdis', 'Pedagang Besar Farmasi', 'Aktif', '18', 0, 'SUPER ADMIN', '248c5abb-ba14-11eb-a15e-3c970e7a4464', '2025-12-16 13:42:26', '62c74169-da4a-11f0-9dcf-5c80b6616b14', '62c74169-da4a-11f0-9dcf-5c80b6616b14')
ERROR - 2025-12-16 13:42:47 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:42:47 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:42:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:43:58 --> Query error: Duplicate entry 'PT001' for key 'm_suplyer.uq_kode_supplier_pt' - Invalid query: INSERT INTO `m_suplyer` (`kode`, `nama`, `nama_supplier`, `idkategori`, `idsubkategori`, `alamat`, `kondisi_pengiriman`, `telepon`, `keterangan`, `foto_produk`, `kode_supplier_pt`, `kategori`, `sub_kategori`, `status_aktif`, `num`, `isdeleted`, `useri`, `iduseri`, `created`, `id`, `idbarang`) VALUES ('SUAAR', 'Komix', 'PT. Komix Indonesia', '694bbeb0-d3db-11f0-b7f0-475bf1a66e34', '2c393e2a-d3de-11f0-b7f0-475bf1a66e34', 'jl. Komix no. 25', 'pengiriman menggunakan armada reguler ', '0212342124', 'pengiriman produk medium risk', '', 'PT001', 'Distributor / Subdis', 'Pedagang Besar Farmasi', 'Aktif', '18', 0, 'SUPER ADMIN', '248c5abb-ba14-11eb-a15e-3c970e7a4464', '2025-12-16 13:43:58', '99b66e3c-da4a-11f0-9dcf-5c80b6616b14', '99b66e3c-da4a-11f0-9dcf-5c80b6616b14')
ERROR - 2025-12-16 13:44:04 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:44:05 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:44:06 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:44:06 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:44:07 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:45:06 --> Query error: Duplicate entry 'PT001' for key 'm_suplyer.uq_kode_supplier_pt' - Invalid query: INSERT INTO `m_suplyer` (`kode`, `nama`, `nama_supplier`, `idkategori`, `idsubkategori`, `alamat`, `kondisi_pengiriman`, `telepon`, `keterangan`, `foto_produk`, `kode_supplier_pt`, `kategori`, `sub_kategori`, `status_aktif`, `num`, `isdeleted`, `useri`, `iduseri`, `created`, `id`, `idbarang`) VALUES ('SUAAR', 'Komix', 'PT. Komix Indonesia', '694bbeb0-d3db-11f0-b7f0-475bf1a66e34', '2c393e2a-d3de-11f0-b7f0-475bf1a66e34', 'jl. Komix no. 23', 'pengiriman menggunakan armada reguler', '0221232134', 'pengiriman medium risk', '', 'PT001', 'Distributor / Subdis', 'Pedagang Besar Farmasi', 'Aktif', '18', 0, 'SUPER ADMIN', '248c5abb-ba14-11eb-a15e-3c970e7a4464', '2025-12-16 13:45:06', 'c22039b9-da4a-11f0-9dcf-5c80b6616b14', 'c22039b9-da4a-11f0-9dcf-5c80b6616b14')
ERROR - 2025-12-16 13:52:03 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:52:03 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 13:52:03 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 13:52:04 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 14:00:51 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 14:00:59 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 14:01:03 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 14:01:03 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 14:01:04 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 14:01:13 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 14:01:13 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 14:01:13 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 14:50:15 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 14:50:24 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 14:50:29 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 14:50:29 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 14:55:57 --> Query error: Unknown column 't.nama_supplier' in 'field list' - Invalid query: SELECT t.id, t.idsuplyer, CONCAT(
            'PB', DATE_FORMAT(COALESCE(t.tanggal_pembelian, t.created), '%Y%m%d'), LPAD(t.id, 4, '0')
        ) AS kode, COALESCE(s.kode, t.kode_supplier) AS kode_supplier, COALESCE(t.nama_supplier, s.nama_supplier) AS nama_supplier, COALESCE(t.nama_supplier, s.nama_supplier) AS suplyer, COALESCE(t.nama_produk, s.nama) AS nama_produk, COALESCE(t.alamat, s.alamat, '') AS alamat, COALESCE(t.kategori, s.kategori, '') AS kategori, COALESCE(t.sub_kategori, s.sub_kategori, '') AS sub_kategori, t.qty, t.harga, t.total, t.foto_bukti, COALESCE(
            DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d'), DATE_FORMAT(t.created, '%Y-%m-%d')
        ) AS created, IFNULL(t.status, 'O') AS status
FROM `t_pembeliansuplyer` `t`
LEFT JOIN m_suplyer s ON s.id COLLATE utf8mb4_general_ci = t.idsuplyer COLLATE utf8mb4_general_ci
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) = 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) = 2025
ORDER BY `created` DESC
ERROR - 2025-12-16 15:10:06 --> Severity: error --> Exception: Call to undefined method Parse_android::_is_uuid() C:\laragon\www\kalbe-md-nds-web1\application\controllers\Parse_android.php 2873
ERROR - 2025-12-16 16:12:15 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-16 16:12:37 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:12:47 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:14:09 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 16:14:10 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:14:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:14:58 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:14:59 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 16:15:02 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:16:37 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:19:35 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-16 16:19:35 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-16 16:19:35 --> 404 Page Not Found: Img/profil
