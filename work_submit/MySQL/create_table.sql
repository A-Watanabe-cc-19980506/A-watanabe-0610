CREATE TABLE contact_info(
    id          INT         PRIMARY KEY AUTO_INCREMENT COMMENT 'ユーザーID',
    name        CHAR(30)    NOT NULL COMMENT 'お名前',
    age         INT(1)      NOT NULL COMMENT 'ご年齢',
    gender      INT(1)      NOT NULL COMMENT '性別',
    question    TEXT        NOT NULL COMMENT 'お問い合わせ内容',
    display_flg BOOLEAN     NOT NULL COMMENT '公開フラグ',
    request     TEXT                 COMMENT 'ご要望'
) COMMENT='お問い合わせ情報';

INSERT INTO contact_info (name, age, gender, question, display_flg, request)
VALUES ('山田花子', 18, 2, 'こんにちは', 0, 'あいうえお');