-- -------------------------------------------------------------
-- TablePlus 6.1.8(574)
--
-- https://tableplus.com/
--
-- Database: database
-- Generation Time: 2024-11-26 12:13:08.9320
-- -------------------------------------------------------------


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


CREATE TABLE `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` char(30) NOT NULL,
  `age` int NOT NULL,
  `gender` int NOT NULL,
  `question` text NOT NULL COMMENT '質問',
  `display_flg` tinyint(1) NOT NULL COMMENT '公開フラグ',
  `request` text COMMENT '要望',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='お問い合わせ情報';

INSERT INTO `contact_info` (`id`, `name`, `age`, `gender`, `question`, `display_flg`, `request`) VALUES
(1, 'iu', 2, 1, 'あいうえお', 1, 'kk'),
(2, 'user', 1, 1, 'aiueo', 1, NULL),
(3, 'ああ', 1, 1, 'aiueo', 1, NULL),
(16, 'ああ', 0, 0, ' gfd', 0, ''),
(17, 'ああ', 0, 0, 'hyd', 0, ''),
(18, 'ああ', 0, 0, 'hgd', 1, 'hdg'),
(19, 'ああ', 0, 0, 'dw', 0, ''),
(20, 'ああ', 0, 0, 'dw', 0, ''),
(21, 'ああ', 0, 0, 'gfs', 0, ''),
(22, 'ああ', 0, 0, 'gfs', 0, ''),
(23, 'ああ', 0, 0, 'gfs', 0, ''),
(24, 'ああ', 0, 0, 'gggg', 0, ''),
(25, 'ああ', 0, 0, 'hh', 0, 'hh'),
(26, 'ああ', 2, 0, 'hh', 0, 'hh'),
(27, 'ああ', 7, 0, 'cd', 0, 'cxz'),
(28, 'ああ', 2, 0, 'htd', 0, ''),
(29, 'ああ', 2, 0, 'htd', 0, ''),
(30, 'ああ', 5, 0, 'gbx', 0, 'gf'),
(31, 'ああ', 5, 0, 'gbx', 0, 'gf'),
(32, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(33, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(34, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(35, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(36, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(37, 'ああ', 1, 0, 'hr', 0, ''),
(38, 'ああ', 1, 0, 'fsd', 0, 'fdsa'),
(39, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(40, 'ああ', 5, 0, 'gbx', 0, 'gf'),
(41, 'ああ', 5, 0, 'gbx', 0, 'gf'),
(42, 'ああ', 6, 0, 'dwsq', 0, 'Dw'),
(43, 'ああ', 1, 0, 'csa', 0, ''),
(44, 'ああ', 1, 0, 'csa', 0, ''),
(45, 'ああ', 1, 0, 'csa', 0, ''),
(46, 'ああ', 1, 0, 'c', 0, 'cx'),
(47, 'ああ', 1, 0, 'c', 0, 'cx'),
(48, 'ああ', 1, 0, 'c', 0, 'cx'),
(49, 'ああ', 1, 0, 'c', 0, 'cx'),
(50, 'ああ', 1, 0, 'c', 0, 'cx'),
(51, 'ああ', 1, 0, 'c', 0, 'cx'),
(52, 'っっf', 5, 0, 'ファ', 0, ''),
(53, 'っっf', 5, 0, 'ファ', 0, ''),
(54, 'っっf', 5, 0, 'cxz', 0, ''),
(55, 'っっf', 5, 0, 'cxz', 0, ''),
(56, 'ああ', 1, 0, 'fdz', 0, 'fdzs'),
(57, 'ああ', 1, 0, 'fdz', 0, 'fdzs'),
(58, 'ああ', 4, 0, 'htg', 1, 'hgd'),
(59, 'ああ', 1, 0, 'jhgf', 0, 'jhfg'),
(60, 'ゆゆああああああああああああああああああああああああああああ', 7, 0, ' b', 1, ''),
(61, 'ああ', 7, 0, 'あああああ', 1, ''),
(62, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(63, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(64, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(65, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(66, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(67, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(68, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(69, '中村ゆうか', 2, 0, '(・ー・)', 1, ''),
(70, 'ああ', 2, 0, 'hhhhhttt', 0, ''),
(71, 'ああ', 2, 0, 'hhhhhttt', 0, ''),
(72, 'ああ', 1, 0, 'gvfds', 0, ''),
(73, 'ああ', 1, 0, 'gvfds', 0, ''),
(74, 'qq', 5, 0, 'qqq', 0, ''),
(75, 'qq', 5, 0, 'qqq', 0, ''),
(76, 'ああ', 1, 0, 'cds', 0, ''),
(77, 'ああ', 1, 0, ' x', 0, ' x'),
(78, 'ああ', 1, 0, ' x', 0, ' x'),
(79, 'ああ', 4, 0, ' xz', 0, ''),
(80, '辻', 1, 0, 'おお', 1, ''),
(81, '犬飼', 1, 0, 'ああ', 0, ''),
(82, '二宮', 2, 0, 'ああ', 1, ''),
(83, '氷見', 1, 1, 'っd', 0, ''),
(84, '生駒', 1, 0, 'っf', 1, ''),
(85, '水上', 1, 0, 'っc', 1, ''),
(86, '隠岐', 1, 0, 'っd', 0, ''),
(87, 'ああ', 1, 0, 'vd', 0, '');


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;