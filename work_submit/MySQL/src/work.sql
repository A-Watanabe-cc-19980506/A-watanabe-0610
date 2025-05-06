-- 問題1
SELECT COUNT(id) AS amount FROM students;
-- 問題2
SELECT COUNT(DISTINCT NAME) AS name_list FROM students;
SELECT id AS grade, student_id AS amount FROM students;
--問題3
SELECT grade, COUNT(id) AS amount FROM students GROUP BY grade;
--問題4
SELECT gender AS gend, COUNT(gender) AS amount FROM students GROUP BY gender;
--問題5
SELECT CONCAT(grade, '_', case gender when 0 then 'female' ELSE 'male' END) AS grade_gend,
COUNT(*) AS amount FROM students
GROUP BY grade, gender 
ORDER BY grade, gender;
--問題6
SELECT s.id AS student_id, s.name, SUM(sc.score) AS sum_all
FROM students s
JOIN scores sc ON s.id = sc.student_id
GROUP BY s.id, s.name;
--問題7
SELECT students.id AS student_id, students.`name`,
SUM(case when subjects.category = 1 then scores.score ELSE 0 END) AS bun,
SUM(case when subjects.category = 2 then scores.score ELSE 0 END) AS ri,
SUM(scores.score) AS sum_all FROM students
JOIN scores ON students.id = scores.student_id
JOIN subjects ON scores.subject_id = subjects.id
GROUP BY students.id, students.`name`
ORDER BY students.id;



-- mysql　hp3
CREATE TABLE contact_info (id INT PRIMARY KEY auto_increment, name CHAR(30) NOT NULL, age INT(1) NOT NULL, gender INT(1) NOT NULL, question TEXT NOT NULL, display_flg BOOLEAN NOT NULL, request TEXT);


