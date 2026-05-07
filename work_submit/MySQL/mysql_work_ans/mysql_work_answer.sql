/*問1*/
SELECT COUNT(*) AS amount FROM database.students;

/*問2*/
SELECT COUNT(DISTINCT name) AS name_list FROM database.students;

/*問3*/
SELECT grade,COUNT(*) AS amount FROM database.students GROUP BY grade;

/*問4*/
SELECT gender AS gend,COUNT(*) AS amount FROM database.students GROUP BY gender;

/*問5*/
SELECT grade, gender AS grade_gend, COUNT(*) AS amount 
FROM database.students 
GROUP BY grade, gender
ORDER BY grade ASC, grade_gend ASC;

/*問6*/
SELECT 
s.id AS student_id,
s.name,
SUM(sc.score) AS sum_all
FROM database.students s
LEFT JOIN database.scores sc ON s.id = sc.student_id
GROUP BY s.id, s.name;

/*問7*/
SELECT
s.id AS student_id,
s.name AS name,
SUM(CASE WHEN sub.category = 1 THEN sc.score ELSE 0 END) AS bun,
SUM(CASE WHEN sub.category = 2 THEN sc.score ELSE 0 END) AS ri,
SUM(sc.score) AS sum_all
FROM database.students s
LEFT JOIN database.scores sc ON s.id = sc.student_id
LEFT JOIN database.subjects sub ON sc.subject_id = sub.id
GROUP BY s.id, s.name;