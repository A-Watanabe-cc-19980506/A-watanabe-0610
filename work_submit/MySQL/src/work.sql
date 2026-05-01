/*My SQL問題1~7*/

/*問題1*/
SELECT COUNT(*) AS amount
FROM students;

/*問題2*/
SELECT COUNT(*) AS name_list
FROM students
WHERE name IN (
    SELECT name
    FROM students
    GROUP BY name
    HAVING COUNT(*) = 1
);

/*問題3*/
SELECT
    grade AS grade, 
    COUNT(*) AS amount
FROM
    students 
GROUP BY grade;

/*問題4*/
SELECT gender AS grade_gend, COUNT(*) AS amount FROM students GROUP BY gender;

/*問題5*/
SELECT 
    SUM(CASE WHEN gender = '0' THEN 1 ELSE 0 END) AS grade_gend,
    SUM(CASE WHEN gender = '1' THEN 1 ELSE 0 END) AS amount
FROM students
GROUP BY grade;

/*問題6*/
SELECT students.id AS student_id , name,  SUM(score)sum_all
FROM scores
INNER JOIN students
  ON students.id = student_id
GROUP BY students.id, name;

/*問題7*/
SELECT
    students.id AS students_id ,
    name,
   SUM(CASE WHEN subjects.category = '1' THEN score ELSE 0 END) AS bun,
   SUM(CASE WHEN subjects.category = '2' THEN score ELSE 0 END) AS ri,
   SUM(score)sum_all
FROM scores
INNER JOIN students
  ON students.id = student_id
INNER JOIN subjects
  ON subjects.id = subject_id 
GROUP BY students.id, name;