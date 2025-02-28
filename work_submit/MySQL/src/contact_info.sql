DROP TABLE IF EXISTS contact_info;

CREATE TABLE contact_info (
    id INT NOT NULL AUTO_INCREMENT,
    name CHAR(30) NOT NULL,
    age INT NOT NULL,
    gender INT NOT NULL,
    question TEXT NOT NULL,
    display_flg TINYINT(1) NOT NULL,
    request TEXT,
    PRIMARY KEY (id)
)ENGINE = InnoDB DEFAULT CHARSET = utf8mb4
	COLLATE = utf8mb4_0900_ai_ci;


INSERT INTO 
	contact_info (id,name,age,gender,question,display_flg,request)
VALUES
	(1,'田中',1,2,'テスト1',0,''),
	(2,'佐藤',3,1,'テスト2',1,''),
	(3,'吉田',5,1,'テスト3',1,''),
	(4,'山田',2,2,'テスト4',1,''),
	(5,'高橋',4,2,'テスト5',1,''),
	(6,'斎藤',5,2,'テスト6',0,''),
	(7,'西川',3,1,'テスト7',0,'');
