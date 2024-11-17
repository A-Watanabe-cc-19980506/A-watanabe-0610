INSERT INTO contact_info
            (name, age, gender, question, display_flg, request)
--  VALUES  (:name, :age, :gender, :question, :display_flg, :request);
    VALUES  ('“c’†', '2', '1', 'test', '1', 'test');
    
SELECT * FROM contact_info 
    WHERE display_flg = 1
    ORDER BY id DESC;

DELETE FROM contact_info
ALTER TABLE contact_info AUTO_INCREMENT = 1;
;
