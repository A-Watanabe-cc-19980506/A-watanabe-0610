USE `database`;

SELECT
  s.id AS id,
  s.name,
  SUM(
    CASE
      WHEN sub.category = '1' THEN e.score
      ELSE 0
    END
  ) AS bun,
  SUM(
    CASE
      WHEN sub.category = '2' THEN e.score
      ELSE 0
    END
  ) AS ri,
  SUM(e.score) AS sum_all
FROM
  students s
  JOIN scores e ON s.id = e.student_id
  JOIN subjects sub ON e.subject_id = sub.id
GROUP BY
  s.id,
  s.name;