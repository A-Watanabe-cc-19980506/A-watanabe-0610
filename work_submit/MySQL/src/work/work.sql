/*問題１*/
SELECT
  COUNT(id) AS amount
FROM
  students;

/*問題２*/
SELECT
  COUNT(DISTINCT NAME) AS name_list
FROM
  students;

/*問題３*/
SELECT
  grade AS grade
  , COUNT(*) AS amount
FROM
  students
GROUP BY
  grade;

/*問題４*/
SELECT
  gender AS gend
  , COUNT(*) AS amount
FROM
  students
GROUP BY
  gender;

/*問題５*/
SELECT
  CONCAT(grade, '_', gender) "grade_gend"
  , COUNT(gender) AS amount
FROM
  students
GROUP BY
  CONCAT(grade, '_', gender);

/*問題６*/
SELECT
  students.id AS student_id
  , students.NAME AS NAME
  , SUM(scores.score) AS sum_all
FROM
  students
INNER JOIN
  scores
ON
  students.id = scores.student_id
GROUP BY
  students.id;

/*問題７*/
SELECT
  students.id AS student_id
  , students.NAME AS NAME
  , SUM(CASE WHEN subjects.category = 1 then scores.score end) AS bun
  , SUM(CASE WHEN subjects.category = 2 then scores.score end) AS ri
  , SUM(scores.score) AS sum_all
FROM
  students
INNER JOIN
  scores
ON
  students.id = scores.student_id
INNER JOIN
  subjects
ON
  scores.subject_id = subjects.id
GROUP BY
  students.id;