-- 問1
SELECT COUNT(*) AS amount FROM students;

-- 問2
SELECT COUNT(DISTINCT name) AS name_list FROM students;

-- 問3
SELECT grade, COUNT(*) AS amount FROM students GROUP BY grade;

-- 問4
SELECT 
  CASE WHEN gender = 0 THEN '女性' ELSE '男性' END AS gend, 
  COUNT(*) AS amount 
FROM students 
GROUP BY gender;

-- 問5
SELECT 
  CONCAT(grade, '_', CASE WHEN gender = 0 THEN '女性' ELSE '男性' END) AS grade_gend, 
  COUNT(*) AS amount 
FROM students 
GROUP BY grade, gender;

-- 問6
SELECT 
  s.id AS student_id, 
  s.name, 
  SUM(sc.score) AS sum_all
FROM students s
JOIN scores sc ON s.id = sc.student_id
GROUP BY s.id, s.name;

--問7
SELECT 
  s.id AS student_id, 
  s.name, 
  SUM(CASE WHEN sub.category = 1 THEN sc.score ELSE 0 END) AS bun,
  SUM(CASE WHEN sub.category = 2 THEN sc.score ELSE 0 END) AS ri,
  SUM(sc.score) AS sum_all
FROM students s
JOIN scores sc ON s.id = sc.student_id
JOIN subjects sub ON sc.subject_id = sub.id
GROUP BY s.id, s.name;
