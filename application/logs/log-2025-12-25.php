<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-25 12:06:42 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer_h` `h`
LEFT JOIN `m_user` `u` ON `u`.`id` = `h`.`iduser`
LEFT JOIN m_suplyer s ON BINARY s.kode = BINARY COALESCE(NULLIF(h.kode_supplier,''), NULLIF(h.idsuplyer,'')) AND IFNULL(s.isdeleted,0)=0
LEFT JOIN (
            SELECT
                idtransaksi,
                SUM(IFNULL(qty,0))   AS total_qty,
                SUM(IFNULL(total,0)) AS grand_total,
                COUNT(*)             AS item_count,
                MIN(NULLIF(nama_produk,'')) AS produk_first,
                GROUP_CONCAT(NULLIF(nama_produk,'') SEPARATOR ', ') AS produk_list,
                MAX(NULLIF(foto_bukti,'')) AS foto_bukti,
                MAX(IFNULL(harga,0)) AS harga_unit
            FROM t_pembeliansuplyer_d
            WHERE IFNULL(isdeleted,0) = 0
            GROUP BY idtransaksi
        ) d ON BINARY d.idtransaksi = BINARY h.idtransaksi
WHERE IFNULL(h.isdeleted,0) = 0
AND `h`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(h.tanggal_pembelian, h.created)) = 12
AND YEAR(COALESCE(h.tanggal_pembelian, h.created)) = 2025
ERROR - 2025-12-25 12:10:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ';> ''
        ) a
        WHERE 1=1
     AND a.nama_supplier LIKE '%%' LIMIT ' at line 9 - Invalid query: 
        SELECT a.id, a.text, a.nama_supplier
        FROM (
            SELECT
                kode          AS id,
                nama_supplier AS text,
                nama_supplier AS nama_supplier
            FROM m_suplyer
            WHERE IFNULL(isdeleted,0) = 0
              AND IFNULL(kode,'') &lt;> ''
        ) a
        WHERE 1=1
     AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-25 12:11:30 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ';> ''
        ) a
        WHERE 1=1
     AND a.nama_supplier LIKE '%%' LIMIT ' at line 9 - Invalid query: 
        SELECT a.id, a.text, a.nama_supplier
        FROM (
            SELECT
                kode          AS id,
                nama_supplier AS text,
                nama_supplier AS nama_supplier
            FROM m_suplyer
            WHERE IFNULL(isdeleted,0) = 0
              AND IFNULL(kode,'') &lt;> ''
        ) a
        WHERE 1=1
     AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-25 12:11:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ';> ''
        ) a
        WHERE 1=1
     AND a.nama_supplier LIKE '%%' LIMIT ' at line 9 - Invalid query: 
        SELECT a.id, a.text, a.nama_supplier
        FROM (
            SELECT
                kode          AS id,
                nama_supplier AS text,
                nama_supplier AS nama_supplier
            FROM m_suplyer
            WHERE IFNULL(isdeleted,0) = 0
              AND IFNULL(kode,'') &lt;> ''
        ) a
        WHERE 1=1
     AND a.nama_supplier LIKE '%%' LIMIT 50
ERROR - 2025-12-25 12:38:49 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-25 12:47:51 --> Severity: Compile Error --> Cannot redeclare Parse_android::_is_uuid() C:\laragon\www\kalbe-md-nds-web1\application\controllers\Parse_android.php 3804
ERROR - 2025-12-25 12:47:58 --> Severity: Compile Error --> Cannot redeclare Parse_android::_is_uuid() C:\laragon\www\kalbe-md-nds-web1\application\controllers\Parse_android.php 3804
ERROR - 2025-12-25 12:48:03 --> Severity: Compile Error --> Cannot redeclare Parse_android::_is_uuid() C:\laragon\www\kalbe-md-nds-web1\application\controllers\Parse_android.php 3804
ERROR - 2025-12-25 13:08:13 --> Query error: Unknown column 'username' in 'field list' - Invalid query: SELECT namadepan, namabelakang, user, username, nama
FROM `m_user`
WHERE `id` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
 LIMIT 1
ERROR - 2025-12-25 13:10:58 --> Query error: Unknown column 'username' in 'field list' - Invalid query: SELECT namadepan, namabelakang, user, username, nama
FROM `m_user`
WHERE `id` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
 LIMIT 1
ERROR - 2025-12-25 13:21:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:21:01 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-25 13:21:06 --> 404 Page Not Found: Model_laporanpembeliansuplyer/index
ERROR - 2025-12-25 13:21:06 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:38:38 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:38:55 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:54:38 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:54:39 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:54:39 --> get_datatables() DB ERROR: {"code":1267,"message":"Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='"}
ERROR - 2025-12-25 13:54:39 --> get_datatables() Last Query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:54:39 --> ajax_list ERROR: DB error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='
ERROR - 2025-12-25 13:55:00 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-25 13:55:00 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-25 13:55:09 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:55:13 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:55:14 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:55:14 --> get_datatables() DB ERROR: {"code":1267,"message":"Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='"}
ERROR - 2025-12-25 13:55:14 --> get_datatables() Last Query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:55:14 --> ajax_list ERROR: DB error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='
ERROR - 2025-12-25 13:55:26 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-25 13:55:29 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:55:30 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-25 13:55:30 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:55:30 --> get_datatables() DB ERROR: {"code":1267,"message":"Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='"}
ERROR - 2025-12-25 13:55:30 --> get_datatables() Last Query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:55:30 --> ajax_list ERROR: DB error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='
ERROR - 2025-12-25 13:55:37 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 13:55:38 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-25 13:55:38 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:55:38 --> get_datatables() DB ERROR: {"code":1267,"message":"Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='"}
ERROR - 2025-12-25 13:55:38 --> get_datatables() Last Query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(CONCAT(usales.namadepan, ' ', usales.namabelakang), '') AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasidisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN `t_pembeliansuplyer_h` `b` ON `a`.`idtransaksi` = `b`.`idtransaksi`
LEFT JOIN `m_user` `usales` ON `usales`.`id` = `b`.`iduser`
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 13:55:38 --> ajax_list ERROR: DB error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '='
ERROR - 2025-12-25 14:10:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 14:10:17 --> Query error: Unknown column 'usales.nama' in 'field list' - Invalid query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(
                NULLIF(TRIM(CONCAT(IFNULL(usales.namadepan, ''), ' ', IFNULL(usales.namabelakang, ''))), ''), IFNULL(NULLIF(usales.nama, ''), IFNULL(usales.user, ''))
            ) AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasadisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN t_pembeliansuplyer_h b ON BINARY a.idtransaksi = BINARY b.idtransaksi
LEFT JOIN m_user usales ON BINARY usales.id = BINARY b.iduser
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 14:10:17 --> get_datatables() DB ERROR: {"code":1054,"message":"Unknown column 'usales.nama' in 'field list'"}
ERROR - 2025-12-25 14:10:17 --> get_datatables() Last Query: SELECT b.id, b.idtransaksi, b.idsuplyer, /* ========================= * NEW: ambil no_pembelian supaya controller bisa tampilkan langsung * ========================= */ b.no_pembelian, /* =========================
             * NEW: Sales ID + Nama Sales untuk grid/filter
             * - idsales dipakai untuk filter (select2)
             * - sales dipakai untuk tampilan kolom
             * ========================= */
            b.iduser AS idsales, IFNULL(
                NULLIF(TRIM(CONCAT(IFNULL(usales.namadepan, ''), ' ', IFNULL(usales.namabelakang, ''))), ''), IFNULL(NULLIF(usales.nama, ''), IFNULL(usales.user, ''))
            ) AS sales, b.kode_supplier, b.nama_supplier, b.alamat, b.kategori, b.sub_kategori, b.tanggal_pembelian, b.status, b.created, b.grand_total, a.id AS iddetail, a.idbarang, a.nama_produk, a.qty, a.harga, a.total, a.foto_bukti, /* ===== placeholder field lama (engine) ===== */
            b.tanggal_pembelian AS tglinvoice, '' AS regional, '' AS area, '' AS teamleader, b.nama_supplier AS nama, '' AS jabatan, '' AS toko, b.kode_supplier AS kodetoko, b.kategori AS grouptoko, '' AS jenisphoto, '' AS kelurahan, '' AS kecamatan, '' AS kabupaten, '' AS provinsi, a.foto_bukti AS foto, '' AS lokasi, '' AS remark, '' AS temp_id, '' AS lokasadisplay, '' AS rak, '' AS brand, a.nama_produk AS produk, '' AS dctoko, b.sub_kategori AS typetoko, '' AS foto_rak_ndb_before, '' AS foto_rak_ndb_after, '' AS keterangan_rak_ndb_before, '' AS keterangan_rak_ndb_after
FROM `t_pembeliansuplyer_d` `a`
LEFT JOIN t_pembeliansuplyer_h b ON BINARY a.idtransaksi = BINARY b.idtransaksi
LEFT JOIN m_user usales ON BINARY usales.id = BINARY b.iduser
WHERE `a`.`isdeleted` = '0'
AND `b`.`isdeleted` = '0'
AND `b`.`tanggal_pembelian` >= '2025-12-01'
AND `b`.`tanggal_pembelian` <= '2025-12-25'
AND `b`.`status` = 'C'
ORDER BY `b`.`created` DESC, `b`.`tanggal_pembelian` DESC, `b`.`kode_supplier` ASC, `a`.`nama_produk` ASC
 LIMIT 100
ERROR - 2025-12-25 14:10:17 --> ajax_list ERROR: DB error: Unknown column 'usales.nama' in 'field list'
ERROR - 2025-12-25 14:18:26 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 14:39:05 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 14:39:05 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-25 19:49:53 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-25 19:50:08 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 19:50:15 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 20:00:12 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-25 20:00:13 --> 404 Page Not Found: Assets/images
