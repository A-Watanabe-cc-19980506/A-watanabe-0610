-- SQL問題の解答ファイル
SELECT COUNT(*) AS amount FROM students;
SELECT COUNT(DISTINCT name) AS name_list FROM students;
SELECT grade,COUNT(*) AS amount FROM students GROUP BY grade;
SELECT gender AS gend,COUNT(*) AS amount  FROM students GROUP BY gender;

SELECT 
   CONCAT(grade,'_',gender) AS grade_gend, COUNT(*) AS amount
FROM students 
GROUP BY grade,gender;

SELECT 
   students.id AS student_id,
   students.name AS name,
   SUM(scores.score) AS sum_all
FROM students
JOIN scores ON students.id = scores.student_id
GROUP BY students.id;

SELECT 
   students.id AS student_id,
   students.name AS name,
   SUM(CASE
         WHEN scores.subject_id IN (1,2,5) THEN scores.score
         ELSE 0
      END) AS bun,
   SUM(CASE
         WHEN scores.subject_id IN (3,4) THEN scores.score
         ELSE 0
      END) AS ri,
   SUM(scores.score) AS sum_all
FROM students
JOIN scores ON students.id = scores.student_id
GROUP BY students.id;
