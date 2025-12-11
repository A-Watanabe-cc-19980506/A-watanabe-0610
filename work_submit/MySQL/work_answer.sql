--問1
--全生徒の生徒数を表示してください。
--表示されるカラム名は「amount」とします。
SELECT COUNT(*) AS amount
FROM students;

--問2
--全生徒の中から同じnameを除いた総数を表示してください。
--表示されるカラム名は「name_list」とします。
SELECT COUNT(DISTINCT name) AS name_list
FROM students;

--問3
--学年ごとの生徒数を表示してください。
--表示されるカラム名は「grade」、「amount」とします。
SELECT grade, COUNT(*) AS amount
FROM students
GROUP BY grade;

--問4
--全生徒のうち、女性と男性が何人ずつかを表示してください。
--表示されるカラム名は「gend」、「amount」とします。
SELECT gender AS gend, COUNT(*) AS amount
FROM students
GROUP BY gender;

--問5
--全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。
--表示されるカラム名は「grade_gend」、「amount」とします。
SELECT 
    CONCAT(grade, '_', gender) AS grade_gend,
    COUNT(*) AS amount
FROM students
GROUP BY grade, gender;

--問6
--生徒ごとに各教科の合計点数を表示してください。
--表示されるカラム名は「student_id」、「name」、「sum_all」とします。
SELECT 
    students.id AS student_id,
    students.name,
    SUM(scores.score) AS sum_all
FROM students
JOIN scores
    ON students.id = scores.student_id
GROUP BY students.id, students.name;

--問7
--生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。
--表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。
SELECT 
    students.id AS student_id,
    students.name,
    SUM(CASE WHEN subjects.category = 1 THEN scores.score ELSE 0 END) AS bun,
    SUM(CASE WHEN subjects.category = 2 THEN scores.score ELSE 0 END) AS ri,
    SUM(scores.score) AS sum_all
FROM students
JOIN scores ON students.id = scores.student_id
JOIN subjects ON scores.subject_id = subjects.id
GROUP BY students.id, students.name;


--contact_infoテーブル作成
CREATE TABLE contact_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name CHAR(30) NOT NULL,
  age INT NOT NULL,
  gender INT NOT NULL,
  question TEXT NOT NULL,
  display_flg TINYINT(1) NOT NULL,
  request TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
