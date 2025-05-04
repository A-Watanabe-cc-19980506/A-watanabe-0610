-- 問題1
SELECT COUNT(id) FROM students;
SELECT id AS amount FROM students;
-- 問題2
SELECT COUNT(DISTINCT NAME) AS name_list FROM students;
SELECT id AS grade, student_id AS amount FROM students;
SELECT grade, COUNT(id) AS amount FROM students GROUP BY grade;
SELECT gender AS gend, COUNT(gender) AS amount FROM students GROUP BY gender;
SELECT CONCAT(grade, '_', case gender when 0 then 'female' ELSE 'male' END) AS grade_gend, COUNT(*) AS amount FROM students
GROUP BY grade, gender ORDER BY grade, gender;

SELECT students.id AS student_id, students.`name`,
SUM(case when subjects.category = 1 then scores.score ELSE 0 END) AS bun,
SUM(case when subjects.category = 2 then scores.score ELSE 0 END) AS ri,
SUM(scores.score) AS sum_all FROM students
JOIN scores ON students.id = scores.student_id
JOIN subjects ON scores.subject_id = subjects.id
GROUP BY students.id, students.`name`
ORDER BY students.id;



-- mysql　hp3
CREATE TABLE contact_info (id INT PRIMARY KEY, NAME CHAR(30), age INT(1), gender INT(1), question TEXT,
display_flg BOOLEAN, repuest TEXT);
show full columns from contact_info;

ALTER TABLE contact_info MODIFY COLUMN id NOT NULL;
