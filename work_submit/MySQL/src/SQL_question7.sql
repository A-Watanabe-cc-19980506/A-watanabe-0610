SELECT
    s.id AS student_id,
    s.name,
    SUM(
        CASE
            WHEN sub.category = 1 THEN sc.score
            ELSE 0
        END
    ) AS bun,
    SUM(
        CASE
            WHEN sub.category = 2 THEN sc.score
            ELSE 0
        END
    ) AS ri,
    SUM(sc.score) AS sum_all
FROM
    students s
    JOIN scores sc ON s.id = sc.student_id
    JOIN subjects sub on sc.subject_id = sub.id
GROUP BY
    s.id,
    s.name;