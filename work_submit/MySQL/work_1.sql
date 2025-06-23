SELECT * FROM students;
SELECT * FROM subjects;
SELECT * FROM scores;

問1
SELECT COUNT(*) AS amount FROM students;

問2
SELECT COUNT(DISTINCT NAME) AS name_list FROM students;

問3
SELECT grade,COUNT(grade) AS amount FROM students GROUP BY grade;

問4
SELECT gender AS gend,COUNT(gender) AS amount FROM students GROUP BY gender;

問5
SELECT CONCAT(grade, '_' , gender) AS grade_gend, COUNT(*) AS amount FROM students GROUP BY grade, gender;

問6
SELECT students.id AS student_id, 
students.`name`, 
SUM(scores.score) AS sum_all 
FROM students 
JOIN scores 
ON students.id = scores.student_id 
GROUP BY students.id, students.name 
ORDER BY students.id;

問7
SELECT students.id AS student_id, 
students.`name`, 
SUM(CASE WHEN subjects.category =1 THEN scores.score ELSE 0 END) AS bun, 
SUM(CASE WHEN subjects.category =2 THEN scores.score ELSE 0 END) AS ri, 
SUM(scores.score) AS sum_all 
FROM students 
JOIN scores ON students.id = scores.student_id 
JOIN subjects ON scores.subject_id = subjects.id 
GROUP BY students.id, students.`name` 
ORDER BY students.id;