-- 問題1
SELECT COUNT(id) as amount FROM database.students;

-- 問題2
SELECT COUNT(DISTINCT name) as name_list FROM database.students;

-- 問題3
SELECT 
   grade,
   COUNT(id) AS amount
FROM
   database.students
GROUP BY grade;

-- 問題4
SELECT 
  CASE 
    WHEN gender = 0 THEN '女性' 
    WHEN gender = 1 THEN '男性'
    ELSE null 
  END AS gend,
  COUNT(id) AS amount
FROM
   database.students
GROUP BY gender;

-- 問題5
SELECT 
  CASE 
    WHEN gender = 0 AND grade = 1 THEN '1年_女性'
    WHEN gender = 1 AND grade = 1 THEN '1年_男性'
    WHEN gender = 0 AND grade = 2 THEN '2年_女性'
    WHEN gender = 1 AND grade = 2 THEN '2年_男性'
    WHEN gender = 0 AND grade = 3 THEN '3年_女性'
    WHEN gender = 1 AND grade = 3 THEN '3年_男性'
    ELSE 0
  END AS grade_gend,
  COUNT(gender) AS amount
FROM
   database.students
GROUP BY grade_gend
ORDER BY grade_gend ASC;

-- 問題6
SELECT 
  database.students.id AS student_id,
  database.students.name,
  SUM(score) AS sum_all
FROM database.students
INNER JOIN database.scores
ON database.students.id = database.scores.student_id
GROUP BY student_id;

-- 問題7
SELECT 
  database.students.id AS student_id,
  database.students.name,
  SUM(CASE WHEN category =1 THEN score ELSE null END) AS bun,
  SUM(CASE WHEN category =2 THEN score ELSE null END) AS ri,
  SUM(score) AS sum_all
FROM database.students
INNER JOIN database.scores
ON database.students.id = database.scores.student_id
INNER JOIN database.subjects
ON database.scores.subject_id = database.subjects.id
GROUP BY student_id;