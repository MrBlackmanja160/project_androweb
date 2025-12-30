<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-26 07:19:36 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 07:19:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 07:19:55 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 07:19:55 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 07:20:20 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 07:20:21 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:22:17 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 09:25:13 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:25:19 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:25:19 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:25:41 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:58:18 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 09:58:26 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:58:31 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 09:59:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:02:36 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:08:57 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 10:08:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:10:32 --> 404 Page Not Found: hq//index
ERROR - 2025-12-26 10:10:45 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 10:10:55 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:11:36 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 10:11:36 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:22:18 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:40:54 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:56:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:56:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 10:56:57 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 10:57:02 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 10:57:06 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 11:02:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 11:02:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 11:02:02 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 11:02:06 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 11:08:25 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 11:08:59 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 11:09:00 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 11:28:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 11:28:08 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:08 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:08 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:13 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:13 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:13 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:16 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:16 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:16 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:21 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:21 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:26 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:26 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:28 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:28 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:30 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:30 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:30 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:32 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:32 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:32 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:32 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:33 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:33 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:33 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:54 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:54 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:56 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:56 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COAL' at line 7 - Invalid query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 11:28:56 --> getKodeSupplier() DB ERROR: {"code":1064,"message":"You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'\nAND DATE(COAL' at line 7"}
ERROR - 2025-12-26 11:28:56 --> getKodeSupplier() Last Query: SELECT h.kode_supplier AS id, CONCAT(h.kode_supplier, ' - ', MAX(IFNULL(h.nama_supplier, ''))) AS text
FROM `t_pembeliansuplyer_h` `h`
WHERE IFNULL(h.isdeleted,0)=0
AND IFNULL(h.status,'') = 'C'
AND h.kode_supplier IS NOT NULL
AND TRIM(h.kode_supplier) <> 
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`kode_supplier`
ORDER BY `h`.`kode_supplier` ASC
 LIMIT 50
ERROR - 2025-12-26 12:23:29 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 12:23:30 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 12:49:54 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 12:49:58 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 12:50:41 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 12:50:44 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 12:50:45 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 13:04:56 --> Query error: Expression #2 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'blesscom-kalbe-md.b.namadepan' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT h.iduser AS id, COALESCE(NULLIF(TRIM(CONCAT(IFNULL(b.namadepan, ''), ' ', IFNULL(b.namabelakang, ''))), ''), NULLIF(b.user, ''), '') AS text
FROM `t_pembeliansuplyer_h` `h`
LEFT JOIN m_user b ON BINARY h.iduser = BINARY b.id
WHERE IFNULL(h.isdeleted,0)=0
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`iduser`
ERROR - 2025-12-26 13:07:06 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:07:07 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:07:19 --> Query error: Expression #2 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'blesscom-kalbe-md.b.namadepan' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT h.iduser AS id, COALESCE(NULLIF(TRIM(CONCAT(IFNULL(b.namadepan, ''), ' ', IFNULL(b.namabelakang, ''))), ''), NULLIF(b.user, ''), '') AS text
FROM `t_pembeliansuplyer_h` `h`
LEFT JOIN m_user b ON BINARY h.iduser = BINARY b.id
WHERE IFNULL(h.isdeleted,0)=0
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`iduser`
ERROR - 2025-12-26 13:07:43 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:07:44 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:08:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:08:17 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:08:38 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:08:38 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:08:47 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:08:53 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:09:02 --> Query error: Expression #2 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'blesscom-kalbe-md.b.namadepan' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT h.iduser AS id, COALESCE(NULLIF(TRIM(CONCAT(IFNULL(b.namadepan, ''), ' ', IFNULL(b.namabelakang, ''))), ''), NULLIF(b.user, ''), '') AS text
FROM `t_pembeliansuplyer_h` `h`
LEFT JOIN m_user b ON BINARY h.iduser = BINARY b.id
WHERE IFNULL(h.isdeleted,0)=0
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`iduser`
ERROR - 2025-12-26 13:09:15 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:09:15 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:33:25 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:33:25 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 13:33:27 --> 404 Page Not Found: hq/Laporanpembeliansuplyer/getKodeSupplier
ERROR - 2025-12-26 13:52:15 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:52:20 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:52:20 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 13:52:21 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 14:04:56 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 14:15:43 --> Severity: error --> Exception: syntax error, unexpected ';', expecting ']' C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanpembeliansuplyer.php 458
ERROR - 2025-12-26 14:23:06 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 14:23:06 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 14:50:44 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 14:50:44 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 14:50:54 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:02:25 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:02:26 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:02:30 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:09:49 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:09:50 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:10:36 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:10:37 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:10:38 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:11:48 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:13:13 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:13:18 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:26:06 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:26:07 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:26:08 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:26:12 --> Severity: error --> Exception: Call to undefined method Model_laporanpembeliansuplyer::getKodeSupplier() C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanpembeliansuplyer.php 1722
ERROR - 2025-12-26 15:30:09 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 15:30:11 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:30:22 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:31:10 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:31:12 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 15:31:19 --> Severity: error --> Exception: Call to undefined method Model_laporanpembeliansuplyer::getKodeSupplier() C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanpembeliansuplyer.php 1722
ERROR - 2025-12-26 15:40:12 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:40:13 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 15:40:14 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:42:54 --> Query error: Expression #2 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'blesscom-kalbe-md.b.namadepan' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT h.iduser AS id, COALESCE(NULLIF(TRIM(CONCAT(IFNULL(b.namadepan, ''), ' ', IFNULL(b.namabelakang, ''))), ''), NULLIF(b.user, ''), '') AS text
FROM `t_pembeliansuplyer_h` `h`
LEFT JOIN m_user b ON BINARY h.iduser = BINARY b.id
WHERE IFNULL(h.isdeleted,0)=0
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) >= '2025-12-01'
AND DATE(COALESCE(h.tanggal_pembelian, h.created)) <= '2025-12-26'
GROUP BY `h`.`iduser`
ERROR - 2025-12-26 15:47:58 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:47:58 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:48:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:48:02 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:48:02 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:48:36 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:48:37 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:48:38 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:48:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:48:49 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:50:02 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:50:03 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:50:04 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:58:58 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 15:58:59 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 15:59:03 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 16:18:34 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 16:18:35 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 16:32:39 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 16:32:44 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:32:44 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:33:04 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:33:04 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:33:29 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:33:29 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:41:14 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 16:41:23 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 16:41:25 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 16:53:53 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 16:53:59 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 16:54:04 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 16:54:08 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:08 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:20 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:20 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:27 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:27 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:29 --> Severity: Notice --> Undefined property: Laporanfotoactivitysmd::$inputf C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 16:54:29 --> Severity: error --> Exception: Call to a member function post() on null C:\laragon\www\kalbe-md-nds-web1\application\controllers\hq\Laporanfotoactivitysmd.php 1583
ERROR - 2025-12-26 19:56:10 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-26 19:56:20 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 19:56:24 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 19:56:24 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-26 21:14:46 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-26 21:14:47 --> 404 Page Not Found: Img/profil
