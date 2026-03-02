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
    students.id AS student_id, 
    students.name, 
    SUM(CASE WHEN subjects.category = 1 THEN scores.score ELSE 0 END) AS bun, 
    SUM(CASE WHEN subjects.category = 2 THEN scores.score ELSE 0 END) AS ri, 
    SUM(scores.score) AS sum_all 
FROM 
    students
LEFT JOIN 
    scores ON students.id = scores.student_id
LEFT JOIN 
    subjects ON scores.subject_id = subjects.id
GROUP BY 
    students.id, 
    students.name;