USE `database`;

SELECT
  CONCAT(grade, '-', gender) AS grade_gender,
  COUNT(*) AS amount
FROM
  students
GROUP BY
  grade,
  gender
ORDER BY
  grade,
  gender;