CREATE TABLE `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` char(30) NOT NULL COMMENT '名前',
  `age` int(1) NOT NULL COMMENT '年齢',
  `gender` int(1) NOT NULL COMMENT '性別',
  `question` text NOT NULL COMMENT '質問',
  `display_flg` boolean NOT NULL COMMENT '公開フラグ',
  `request` text COMMENT '要望',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC COMMENT='お問い合わせ情報';

insert into contact_info(id,name,age,gender,question,display_flg,request) values (1,'佐藤                            ',1,1,'問い合わせ1','1','公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (2,'田中                            ',2,2,'問い合わせ2','1','公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (3,'高橋                            ',3,1,'問い合わせ3','0','非公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (4,'山田                            ',4,2,'問い合わせ4','1','公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (5,'中村                            ',5,1,'問い合わせ5','1','公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (6,'小林                            ',6,2,'問い合わせ6','0','非公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (7,'鈴木                            ',7,1,'問い合わせ7','1','公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (8,'伊藤                            ',1,2,'問い合わせ8','1','公開');
insert into contact_info(id,name,age,gender,question,display_flg,request) values (9,'阿部                            ',2,1,'問い合わせ9','1',null);



