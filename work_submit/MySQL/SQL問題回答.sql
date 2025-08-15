-- 問1
SELECT
    COUNT(*) AS amount 
FROM
    students; 


-- 問2
SELECT
    COUNT(DISTINCT name) AS name_list 
FROM
    students; 


-- 問3
SELECT
    grade
    , COUNT(*) AS amount 
FROM
    students 
GROUP BY
    grade; 


-- 問4
SELECT
    gender AS gend
    , COUNT(*) AS amount 
FROM
    students 
GROUP BY
    gender; 


-- 問5
SELECT
    CONCAT(grade, '-', gender) AS grade_gend
    , COUNT(*) AS amount 
FROM
    students 
GROUP BY
    grade
    , gender; 


-- 問6
SELECT
    students.id AS student_id
    , students.name AS name
    , SUM(scores.score) AS sum_all 
FROM
    scores 
INNER JOIN students 
	ON scores.student_id = students.id 
GROUP BY
    students.id
    , students.name; 


-- 問7 
SELECT
    scores.student_id
    , students.name AS name
    , SUM( CASE WHEN subjects.category = 1 THEN scores.score ElSE 0 END) AS bun
    , SUM( CASE WHEN subjects.category = 2 THEN scores.score ElSE 0 END) AS ri 
    , SUM(scores.score) AS sum_all 
FROM
    scores 
INNER JOIN students 
        ON scores.student_id = students.id 
INNER JOIN subjects 
        ON scores.subject_id = subjects.id 
GROUP BY
    scores.student_id
    , students.name;
