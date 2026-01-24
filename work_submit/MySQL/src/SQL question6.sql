SELECT s.id AS student_id, s.name, SUM(sc.score) AS sum_all
FROM students s
    JOIN scores sc ON s.id = sc.student_id
GROUP BY
    s.id,
    s.name;