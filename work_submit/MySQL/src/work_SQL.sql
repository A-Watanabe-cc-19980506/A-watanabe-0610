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
    grade
ORDER BY
    grade;

SELECT
    CASE gender
        WHEN 0 THEN '男'
        WHEN 1 THEN '女'
    END AS gend,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    gender;

SELECT
    CONCAT (
        grade,
        '_',
        CASE gender
            WHEN 0 THEN '男'
            WHEN 1 THEN '女'
        END
    ) AS grade_gend,
    COUNT(*) AS amount
FROM
    students
GROUP BY
    grade,
    gender
ORDER BY
    grade,
    gender;

SELECT
    s.id AS student_id,
    s.name,
    SUM(sc.score) AS sum_all
FROM
    students AS s
    JOIN scores AS sc ON s.id = sc.student_id
GROUP BY
    s.id,
    s.name
ORDER BY
    s.id;

SELECT
    s.id AS student_id,
    s.name,
    SUM(
        CASE
            WHEN sc.subject_id IN (1, 3, 5) THEN sc.score
            ELSE 0
        END
    ) AS bun,
    SUM(
        CASE
            WHEN sc.subject_id IN (2, 4) THEN sc.score
            ELSE 0
        END
    ) AS ri,
    SUM(sc.score) AS sum_all
FROM
    students AS s
    JOIN scores AS sc ON s.id = sc.student_id
GROUP BY
    s.id,
    s.name
ORDER BY
    s.id;