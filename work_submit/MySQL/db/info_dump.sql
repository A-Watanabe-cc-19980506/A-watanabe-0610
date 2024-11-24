-- -------------------------------------------------------------
-- TablePlus 6.1.6(570)
--
-- https://tableplus.com/
--
-- Database: work
-- Generation Time: 2024-11-24 12:46:24.6670
-- -------------------------------------------------------------


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE IF NOT EXISTS `work` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `work`;

DROP TABLE IF EXISTS `contact_info`;
CREATE TABLE `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` char(30) NOT NULL,
  `age` int NOT NULL,
  `gender` int NOT NULL,
  `question` text NOT NULL,
  `display_flg` tinyint(1) NOT NULL,
  `request` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `contact_info` (`id`, `name`, `age`, `gender`, `question`, `display_flg`, `request`) VALUES
(1, '', 0, 1, '', 0, ''),
(2, 'a', 1, 1, 'a', 0, 'a'),
(3, 'a', 1, 1, 'a', 1, 'a'),
(4, 'ねこちゃん', 7, 1, 'あ', 0, 'あ'),
(5, 'ねこ', 1, 1, 'え', 1, 'え'),
(6, 'あ', 1, 1, 'あ', 0, 'あ'),
(7, 'a', 1, 2, 'a', 1, 'a'),
(8, 'a', 3, 1, 'a', 1, 'a'),
(9, 'ねこ', 5, 1, 'ねこ', 1, 'ねこ'),
(10, 'a', 1, 1, 'a', 0, 'a'),
(11, 'あ', 1, 2, 'Webサイトの構成は基本的には横書きですが、CSSを使うと縦書きに設定することも出来ます。縦書きをするためには、writing-modeとtext-orientationを主に設定する必要があります。\r\n\r\nwriting-modeでは水平方向と垂直方向、また右から左にコンテンツが流れていくのか、左から右にコンテンツが流れていくのかを設定することが出来ます。\r\n\r\nまたtext-orientationでは文字を90度回転させるかどうかを設定することが出来ます。それではこれらのプロパティについて見ていきましょう。', 1, 'あ'),
(12, 'a', 1, 1, 'a', 1, 'a'),
(13, 'a', 1, 1, 'a', 1, 'a'),
(14, 'a', 4, 1, 'a', 1, 'a'),
(15, 'a', 7, 1, 'a', 1, 'a'),
(16, 'あ', 2, 1, 'あ', 0, 'あ'),
(17, 'あ', 1, 1, 'あああああ', 0, 'あ'),
(18, 'a', 4, 1, 'a', 1, 'a'),
(19, 'a', 1, 1, 'a', 1, 'a'),
(20, 'a', 6, 1, 'a', 1, 'a'),
(21, 'a', 5, 1, 'a', 1, 'a'),
(22, 'ねこちゃん', 7, 2, 'あああああ', 1, ''),
(23, 'あ', 1, 1, 'あ', 1, ''),
(24, 'あ', 2, 2, 'あ', 1, ''),
(25, 'あ', 1, 1, 'あ', 1, 'あ'),
(26, 'a', 1, 1, 'a', 1, 'a'),
(27, '佐々木', 1, 2, 'こんにちは', 1, '');


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;