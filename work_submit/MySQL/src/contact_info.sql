-- --------------------------------------------------------
-- ホスト:                          127.0.0.1
-- サーバーのバージョン:                   8.0.39 - MySQL Community Server - GPL
-- サーバー OS:                      Linux
-- HeidiSQL バージョン:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--  テーブル database.contact_info の構造をダンプしています
CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` char(30) NOT NULL,
  `age` int NOT NULL,
  `gender` int NOT NULL,
  `question` text NOT NULL,
  `display_flg` tinyint(1) NOT NULL,
  `request` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- テーブル database.contact_info: ~12 rows (約) のデータをダンプしています
DELETE FROM `contact_info`;
INSERT INTO `contact_info` (`id`, `name`, `age`, `gender`, `question`, `display_flg`, `request`) VALUES
	(1, '山田太郎', 1, 1, 'これは質問です', 1, 'これは要望です'),
	(2, '10', 0, 2, '1\r\n', 1, '1\r\n'),
	(3, '5', 4, 2, '5', 1, '5'),
	(4, '11', 6, 2, '11', 1, '11男性'),
	(5, '11', 0, 2, '111男性', 1, '111'),
	(6, '性別確認', 2, 1, '男性入力', 1, '男性'),
	(7, '40', 3, 2, '女性', 1, '女性'),
	(8, '50', 4, 1, '男性', 1, '男性'),
	(9, '60', 5, 2, '女性', 1, '女性'),
	(10, '公開する', 0, 2, '公開する', 1, '公開する'),
	(11, '公開しない', 0, 2, '公開しないテスト', 0, '公開しないてすと'),
	(12, '公開しない', 5, 1, 'しない', 0, 'しないてすと');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
