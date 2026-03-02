-- 問題１
SELECT COUNT(*) AS amount FROM students;

-- 問題２
SELECT COUNT(DISTINCT name) AS name_list FROM students;

-- 問題３
SELECT grade, COUNT(*) AS amount FROM students GROUP BY grade;

-- 問題４
SELECT gender AS gend, COUNT(*) AS amount FROM students GROUP BY gender;

-- 問題５
SELECT
  CONCAT(grade, '_', gender) AS grade_gend,
  COUNT(*) AS amount
FROM
  students
GROUP BY
  grade,
  gender;

-- 問題６
SELECT
  students.id AS student_id,
  students.name,
  SUM(scores.score) AS sum_all
FROM
  students
  JOIN scores ON students.id = scores.student_id
GROUP BY
  students.id,
  students.name;

-- 問題７
SELECT 
    scores.student_id,
    students.name,
    SUM(CASE WHEN subject_id IN (1, 2, 5) THEN score ELSE 0 END) AS bun,
    SUM(CASE WHEN subject_id IN (3, 4) THEN score ELSE 0 END) AS ri,
    SUM(score) AS sum_all
FROM 
    scores
JOIN 
    students ON scores.student_id = students.id
GROUP BY 
    scores.student_id, 
    students.name;
