-- 問1 --
SELECT COUNT(id) AS amount 
FROM students;
-- 問2 --
SELECT COUNT(DISTINCT name) AS name_list 
FROM students;
-- 問3 --
SELECT grade,COUNT(grade) AS amount 
FROM students 
GROUP BY grade;
-- 問4 --
SELECT CASE gender 
           WHEN 0 THEN '女性'
           WHEN 1 THEN '男性'
           ELSE NULL
       END AS gend
        ,COUNT(gender) AS amount    
FROM students
GROUP BY gender;           
-- 問5 --
SELECT CONCAT(grade,"_",
         CASE gender 
           WHEN 0 THEN '女性'
           WHEN 1 THEN '男性'
           ELSE NULL
         END) AS grade_gend
         ,COUNT(gender) AS amount    
FROM students
GROUP BY grade,gender;
-- 問6 --
SELECT scores.student_id,name
       ,SUM(CASE WHEN scores.subject_id BETWEEN 1 AND 5 THEN score ELSE NULL END) AS sum_all
FROM students
INNER JOIN scores
ON scores.student_id = students.id
GROUP BY scores.student_id;
-- 問7 -- 
SELECT student_id,students.name
       ,SUM(CASE WHEN subjects.category = 1 THEN score END) AS bun
       ,SUM(CASE WHEN subjects.category = 2 THEN score END) AS ri
       ,SUM(CASE WHEN scores.subject_id BETWEEN 1 AND 5 THEN scores.score ELSE NULL END) AS sum_all
FROM students
INNER 
  JOIN scores
  ON students.id = scores.student_id
  JOIN subjects
  ON subjects.id = scores.subject_id
GROUP BY student_id;