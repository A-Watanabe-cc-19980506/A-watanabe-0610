USE `database`;

SELECT
  grade,
  COUNT(*) AS amount
FROM
  students
GROUP BY
  grade
ORDER BY
  grade;