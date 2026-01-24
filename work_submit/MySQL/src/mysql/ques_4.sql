USE `database`;

SELECT
  gender,
  COUNT(*) AS amount
FROM
  students
GROUP BY
  gender
ORDER BY
  gender;