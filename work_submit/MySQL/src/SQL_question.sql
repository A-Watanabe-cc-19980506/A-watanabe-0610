SELECT COUNT(*) AS amount FROM students;

SELECT COUNT(DISTINCT name) AS name_list FROM students;

SELECT grade, COUNT(*) AS amount FROM students GROUP BY grade;

SELECT gender AS gend, COUNT(*) AS amount FROM students GROUP BY gender;

SELECT CONCAT(grade, '_', gender) AS grade_gend, COUNT(*) AS amount FROM students GROUP BY grade, gender;

SELECT s.student_id AS student_id, st.name AS name, SUM(s.score) AS sum_all
FROM scores s
JOIN students st ON s.student_id = st.id
GROUP BY s.student_id, st.name;

SELECT s.student_id AS student_id, st.name AS name,
SUM(CASE WHEN sub.category = 1 THEN s.score ELSE 0 END) AS bun,
SUM(CASE WHEN sub.category = 2 THEN s.score ELSE 0 END) AS ri,
SUM(s.score) AS sum_all
FROM scores s
JOIN students st ON s.student_id = st.id
JOIN subjects sub ON s.subject_id = sub.id
GROUP BY s.student_id, st.name;


