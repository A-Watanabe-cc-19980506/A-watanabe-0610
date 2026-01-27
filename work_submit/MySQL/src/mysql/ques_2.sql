USE `database`;

SELECT
  COUNT(DISTINCT name) AS name_list
FROM
  students;