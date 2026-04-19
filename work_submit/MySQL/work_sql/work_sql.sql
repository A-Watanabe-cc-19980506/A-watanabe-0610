-- 問1
-- 全生徒の生徒数を表示してください。表示されるカラム名は「amount」とします。
SELECT
COUNT(name) AS amount
FROM
students;

-- 問2
-- 全生徒の中から同じnameを除いた総数を表示してください。表示されるカラム名は「name_list」とします。
SELECT
COUNT(DISTINCT name) AS name_list
FROM
students;

-- 問3
-- 学年ごとの生徒数を表示してください。表示されるカラム名は「grade」、「amount」とします。
SELECT
grade,
COUNT(name) AS amount
FROM  students 
GROUP BY
grade;

-- 問4
-- 全生徒のうち、女性と男性が何人ずつかを表示してください。表示されるカラム名は「gend」、「amount」とします。
SELECT
CASE WHEN gender = 0 THEN '女性' ELSE '男性' END AS gend,
COUNT(name) AS amount
FROM  students 
GROUP BY
gender;

-- 問5
-- 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。表示されるカラム名は「grade_gend」、「amount」とします。
SELECT
CONCAT(grade, '年',' ', CASE WHEN gender = 0 THEN '女性' ELSE '男性' END) AS grade_gend,
COUNT(*) AS amount
FROM
students
GROUP BY
grade, gender;

-- 問6
-- 生徒ごとに各教科の合計点数を表示してください。表示されるカラム名は「student_id」、「name」、「sum_all」とします。
SELECT
a.id AS student_id,
a.name AS name,
b.score AS sum_all
FROM
  students AS a
LEFT JOIN
(SELECT 
student_id,
SUM(score) as score
FROM
scores
GROUP BY 
student_id
) AS b
ON 
a.id = b.student_id;

-- 問7
-- 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。
SELECT 
a.id,
a.name,
SUM(CASE WHEN category = '1' THEN score else 0 end) as bun,
SUM(CASE WHEN category = '2' THEN score else 0 end) as ri,
SUM(score)sum_all
from
students a
LEFT JOIN
scores b
ON
a.id = b.student_id
LEFT JOIN
subjects c
ON
b.subject_id = c.id
GROUP BY 
a.id,a.name;