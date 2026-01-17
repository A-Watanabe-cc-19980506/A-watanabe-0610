SELECT COUNT(*) AS amount
FROM students;

SELECT COUNT(DISTINCT name) AS name_list
FROM students;

SELECT grade, COUNT(*) AS amount
FROM students
GROUP BY grade;

SELECT gender, COUNT(*) AS amount
FROM students
GROUP BY gender;

SELECT 
  CONCAT(grade, '_', gender) AS grade_gend,
  COUNT(*) AS amount
FROM students
GROUP BY grade, gender;

SELECT
  students.id AS student_id,
  students.name,
  SUM(scores.score) AS sum_all
FROM students
JOIN scores
  ON students.id = scores.student_id
GROUP BY students.id, students.name;

SELECT 
  students.id AS student_id,
  students.name AS name,
  SUM(CASE WHEN category = 2 THEN score ELSE 0 END) AS ri,
  SUM(CASE WHEN category = 1 THEN score ELSE 0 END) AS bun,
  SUM(score) AS sum_all
FROM students
JOIN scores ON students.id = scores.student_id
JOIN subjects ON subjects.id = scores.subject_id
GROUP BY students.id, students.name;

SELECT * FROM scores;
SELECT * FROM subjects;