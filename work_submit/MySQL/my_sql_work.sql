CREATE TABLE IF NOT EXISTS `contact_info` (
    `id` int AUTO_INCREMENT NOT NULL PRIMARY KEY COMMENT 'ユーザーID',
    `name` varchar(30) NOT NULL COMMENT '名前',
    `age` int(1) NOT NULL COMMENT '年齢',
    `gender` int(1) COMMENT '性別',
    `question` text NOT NULL COMMENT '質問',
    `display_flg` boolean NOT NULL COMMENT '公開フラグ',
    `request` text COMMENT '要望'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;