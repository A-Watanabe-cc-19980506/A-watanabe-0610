USE `database`;

--問１の回答
SELECT
    COUNT(*) AS amount
FROM
    students;

--問２の回答
SELECT
    COUNT(DISTINCT name) AS name_list
FROM
    students;

--問３の回答
SELECT
    grade,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    grade
ORDER BY
    grade;

--問４の回答
SELECT
    gend,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    gend
ORDER BY
    gend;

--問５の回答
SELECT
    CONCAT(grade, '-', gender) AS grade_gend,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    grade,
    gender
ORDER BY
    grade,
    gender;

--問６の回答
SELECT
    S.student_id,
    S.name,
    SUM(SC.score) AS sum_all
FROM
    students S
    JOIN scores SC ON S.student_id = SC.student_id
GROUP BY
    S.student_id,
    S.name;

--問７の回答
SELECT
    s.id AS student_id,
    s.name,
    SUM(
        CASE
            WHEN sub.category = 'bun' THEN e.score
            ELSE 0
        END
    ) AS bun,
    SUM(
        CASE
            WHEN sub.category = 'ri' THEN e.score
            ELSE 0
        END
    ) AS ri,
    SUM(e.score) AS sum_all
FROM
    students s
    JOIN exams e ON s.id = e.student_id
    JOIN subjects sub ON e.subject_id = sub.id
GROUP BY
    s.id,
    s.name;