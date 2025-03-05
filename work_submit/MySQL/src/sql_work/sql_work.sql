USE database;
SELECT COUNT(*)AS amount FROM students;

SELECT COUNT(DISTINCT name)AS name_list FROM students;

SELECT grade, COUNT(*) AS amount FROM students GROUP BY grade;

SELECT  gender AS gend, COUNT(*) AS aount FROM students GROUP BY gender;

SELECT CONCAT( grade, '_', CASE WHEN gender=0 THEN 'male' ELSE 'female' END ) AS grade_gender, COUNT(*) AS aount FROM students GROUP BY grade,gender;

SELECT id AS student_id, name FROM students;

SELECT s.id AS student_id, s.name, SUM(sc.score) AS sum_all FROM students s
LEFT JOIN scores sc ON s.id = sc.student_id GROUP BY s.id, s.name;

SELECT s.id AS student_id, s.name, SUM(CASE WHEN su.category = 1 THEN sc.score END)AS bun, SUM(CASE WHEN su.category = 2 THEN sc.score END)AS ri, SUM(sc.score) AS sum_all FROM students s
LEFT JOIN scores sc ON s.id = sc.student_id 
RIGHT JOIN subjects su ON sc.subject_id = su.id GROUP BY s.id, s.name ; 