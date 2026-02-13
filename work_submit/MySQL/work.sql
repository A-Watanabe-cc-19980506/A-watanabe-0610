SELECT
    COUNT(*) AS amount
FROM
    students;
    
SELECT
    COUNT(DISTINCT name) AS name_list
FROM
    students;

SELECT
    grade,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    grade;


SELECT
    gender,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    gender;


SELECT
    CONCAT(grade, '_', gender) AS grade_gend,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    grade,
    gender;
    
    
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
    
SELECT
    students.id AS student_id,
    students.name,
    SUM(
        CASE
            WHEN subjects.category = 1 THEN scores.score
            ELSE 0
        END
    ) AS bun,
    SUM(
        CASE
            WHEN subjects.category = 2 THEN scores.score
            ELSE 0
        END
    ) AS ri,
    SUM(scores.score) AS sum_all
FROM
    students
    JOIN scores ON students.id = scores.student_id
    JOIN subjects ON scores.subject_id = subjects.id
GROUP BY
    students.id,
    students.name;