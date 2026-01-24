USE `database`;

SELECT
  S.id,
  S.name,
  SUM(SC.score) AS sum_all
FROM
  students S
  JOIN scores SC ON S.id = S.id
GROUP BY
  S.id,
  S.name;