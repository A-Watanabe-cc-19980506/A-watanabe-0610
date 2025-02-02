/*問１*/
SELECT COUNT(id) AS amount
FROM students;
/*問2*/
SELECT COUNT(DISTINCT NAME) AS name_list
FROM students;
/*問3*/
SELECT grade, COUNT(*) AS amount
FROM students
GROUP BY grade;
/*問4*/
/*0:女性, 1:男性*/
SELECT (
REPLACE(
REPLACE(gender, 0, '女性'), 1, '男性')) AS gend, COUNT(*) AS amount
FROM students
GROUP BY gender;
/*問5*/
/*学年　性別(0:女性, 1:男性)*/
SELECT GROUP_CONCAT(DISTINCT case when grade LIKE 1 then
REPLACE(grade, 1, '1年') when grade LIKE 2 then
REPLACE(grade, 2, '2年') when grade LIKE 3 then
REPLACE(grade, 3, '3年') END,
REPLACE(
REPLACE(gender, 0, '女性'), 1, '男性')) AS grade_gend, COUNT(*) AS amount
FROM students
GROUP BY grade,gender;
/*問6*/
SELECT id AS student_id, NAME AS 'name',sum_all
FROM students
LEFT JOIN(
SELECT student_id, SUM(score) AS sum_all
FROM scores
GROUP BY student_id) AS score ON students.id = score.student_id;
/*問7*/
SELECT id AS student_id, NAME AS 'name',bun,ri,sum_all
FROM students
LEFT JOIN(
SELECT student_id, SUM(score) AS bun
FROM scores
WHERE subject_id IN(1,2,5)
GROUP BY student_id) AS score_bun ON students.id = score_bun.student_id
LEFT JOIN(
SELECT student_id, SUM(score) AS ri
FROM scores
WHERE subject_id IN(3,4)
GROUP BY student_id) AS score_ri ON students.id = score_ri.student_id
LEFT JOIN(
SELECT student_id, SUM(score) AS sum_all
FROM scores
GROUP BY student_id) AS score ON students.id = score.student_id;
