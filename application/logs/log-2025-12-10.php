<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-10 08:09:59 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 08:10:02 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 08:10:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 08:10:25 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-10 08:10:26 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 09:02:23 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 09:02:23'
WHERE `id` = '4'
ERROR - 2025-12-10 09:22:04 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ''12'
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) '2025'' at line 5 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) '12'
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) '2025'
ERROR - 2025-12-10 09:22:14 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ''12'
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) '2025'' at line 5 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) '12'
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) '2025'
ERROR - 2025-12-10 09:27:41 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025' at line 5 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ERROR - 2025-12-10 09:29:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025' at line 5 - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `t_pembeliansuplyer` `t`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ERROR - 2025-12-10 09:32:34 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 09:32:34'
WHERE `id` = '4'
ERROR - 2025-12-10 10:24:09 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ORDER BY `created` DE' at line 8 - Invalid query: SELECT `t`.`id`, `t`.`idsuplyer`, `t`.`kode_supplier`, `t`.`alamat`, `t`.`kategori`, `t`.`sub_kategori`, `t`.`nama_produk`, `t`.`qty`, `t`.`harga`, `t`.`total`, COALESCE(
            DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d %H:%i:%s'), DATE_FORMAT(t.created, '%Y-%m-%d %H:%i:%s')
        ) AS created, `s`.`nama` AS `suplyer`
FROM `t_pembeliansuplyer` `t`
LEFT JOIN `m_suplyer` `s` ON `s`.`id` = `t`.`idsuplyer`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) 2025
ORDER BY `created` DESC
ERROR - 2025-12-10 10:29:22 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT `t`.`id`, `t`.`idsuplyer`, `t`.`kode_supplier`, `t`.`alamat`, `t`.`kategori`, `t`.`sub_kategori`, `t`.`nama_produk`, `t`.`qty`, `t`.`harga`, `t`.`total`, COALESCE(
            DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d %H:%i:%s'), DATE_FORMAT(t.created, '%Y-%m-%d %H:%i:%s')
        ) AS created, `s`.`nama` AS `suplyer`
FROM `t_pembeliansuplyer` `t`
LEFT JOIN `m_suplyer` `s` ON `s`.`id` = `t`.`idsuplyer`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) = 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) = 2025
ORDER BY `created` DESC
ERROR - 2025-12-10 10:30:51 --> Query error: Illegal mix of collations (utf8mb4_general_ci,IMPLICIT) and (utf8mb4_0900_ai_ci,IMPLICIT) for operation '=' - Invalid query: SELECT `t`.`id`, `t`.`idsuplyer`, `t`.`kode_supplier`, `t`.`alamat`, `t`.`kategori`, `t`.`sub_kategori`, `t`.`nama_produk`, `t`.`qty`, `t`.`harga`, `t`.`total`, COALESCE(
            DATE_FORMAT(t.tanggal_pembelian, '%Y-%m-%d %H:%i:%s'), DATE_FORMAT(t.created, '%Y-%m-%d %H:%i:%s')
        ) AS created, `s`.`nama` AS `suplyer`
FROM `t_pembeliansuplyer` `t`
LEFT JOIN `m_suplyer` `s` ON `s`.`id` = `t`.`idsuplyer`
WHERE `t`.`isdeleted` = 0
AND `t`.`iduser` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b'
AND MONTH(COALESCE(t.tanggal_pembelian, t.created)) = 12
AND YEAR(COALESCE(t.tanggal_pembelian, t.created)) = 2025
ORDER BY `created` DESC
ERROR - 2025-12-10 11:25:23 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 11:25:24 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 11:25:33 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:25:33 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:26:01 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:26:10 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:26:36 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 11:26:44 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:26:50 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:26:57 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:27:24 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:27:28 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:27:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:27:48 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:28:03 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:28:05 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:28:10 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:28:33 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:28:37 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:28:41 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:29:00 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:29:13 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 11:29:15 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 12:00:16 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it.
 C:\laragon\www\kalbe-md-nds-web1\system\database\drivers\mysqli\mysqli_driver.php 201
ERROR - 2025-12-10 12:00:17 --> Unable to connect to the database
ERROR - 2025-12-10 12:12:37 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 13:39:34 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 13:39:34'
WHERE `id` = '1'
ERROR - 2025-12-10 13:54:24 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 14:28:17 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 14:28:17 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 14:28:27 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 14:28:27 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 14:32:07 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-12-10 14:32:07 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 14:32:08 --> 404 Page Not Found: Img/profil
ERROR - 2025-12-10 14:32:09 --> 404 Page Not Found: Assets/images
ERROR - 2025-12-10 15:40:29 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 15:40:29'
WHERE `id` = '4'
ERROR - 2025-12-10 16:43:13 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 16:43:13'
WHERE `id` = '2'
ERROR - 2025-12-10 16:48:43 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 16:48:43', '2025-12-10', 0)
ERROR - 2025-12-10 16:48:49 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 16:48:49', '2025-12-10', 0)
ERROR - 2025-12-10 16:51:20 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 16:51:20', '2025-12-10', 0)
ERROR - 2025-12-10 20:23:41 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 20:23:41', '2025-12-10', 0)
ERROR - 2025-12-10 20:29:24 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 20:29:24', '2025-12-10', 0)
ERROR - 2025-12-10 20:29:32 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 20:29:32', '2025-12-10', 0)
ERROR - 2025-12-10 20:44:00 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 20:44:00'
WHERE `id` = '3'
ERROR - 2025-12-10 20:44:46 --> Query error: Unknown column 'useru' in 'field list' - Invalid query: UPDATE `t_pembeliansuplyer` SET `isdeleted` = 1, `useru` = '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', `modified` = '2025-12-10 20:44:46'
WHERE `id` = '3'
ERROR - 2025-12-10 20:52:46 --> Severity: error --> Exception: Call to undefined function token() C:\laragon\www\kalbe-md-nds-web1\application\controllers\Parse_android.php 2106
ERROR - 2025-12-10 20:56:43 --> Severity: error --> Exception: Call to undefined function token() C:\laragon\www\kalbe-md-nds-web1\application\controllers\Parse_android.php 2106
ERROR - 2025-12-10 21:00:04 --> Query error: Column 'idsuplyer' cannot be null - Invalid query: INSERT INTO `t_pembeliansuplyer` (`idsuplyer`, `kode_supplier`, `alamat`, `kategori`, `sub_kategori`, `nama_produk`, `qty`, `harga`, `total`, `iduser`, `useri`, `created`, `tanggal_pembelian`, `isdeleted`) VALUES (NULL, 'PB251210003', '', '', '', '', 0, 0, 0, '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '5fcafd08-7d7a-11ef-b8cd-0a7b7988078b', '2025-12-10 21:00:04', '2025-12-10', 0)
