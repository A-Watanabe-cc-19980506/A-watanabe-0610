-- 問題1
SELECT COUNT(id) as amount FROM scores;

-- 問題2
SELECT count(DISTINCT name) as name_list FROM students;

-- 問題3
SELECT grade, 
COUNT(grade) as amount FROM students GROUP BY grade;

-- 問題4
SELECT gender as gend, 
COUNT(gender) as amount FROM students GROUP BY gender;

-- 問題5
SELECT grade, 
gender as grade_gend, 
COUNT(gender) as amount FROM students GROUP BY grade,
gender;

-- 問題6
SELECT students.id AS student_id, 
students.name, 
SUM(scores.score) AS sum_all FROM students JOIN scores ON students.id = scores.student_id GROUP BY students.id, 
students.name ORDER BY students.id;

-- 問題7
SELECT students.id AS student_id, 
students.name, 
SUM(CASE WHEN subjects.category =1 THEN scores.score ELSE 0 END) AS bun, 
SUM(CASE WHEN subjects.category =2 THEN scores.score ELSE 0 END) AS ri, 
SUM(scores.score) AS sum_all FROM students JOIN scores ON students.id = scores.student_id JOIN subjects ON scores.subject_id = subjects.id GROUP BY students.id, 
students.name ORDER BY students.id;