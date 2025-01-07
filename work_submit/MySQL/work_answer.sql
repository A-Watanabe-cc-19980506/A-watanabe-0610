-- 問1

-- 全生徒の生徒数を表示してください。

-- 表示されるカラム名は「amount」とします。

SELECT COUNT(*) as amount FROM students;

-- 問2

-- 全生徒の中から同じnameを除いた総数を表示してください。

-- 表示されるカラム名は「name_list」とします。

SELECT COUNT(DISTINCT name) as name_list FROM students;

-- 問3

-- 学年ごとの生徒数を表示してください。

-- 表示されるカラム名は「grade」、「amount」とします。

SELECT grade, COUNT(*) AS amount
FROM students
GROUP BY grade;

-- 問4

-- 全生徒のうち、女性と男性が何人ずつかを表示してください。

-- 表示されるカラム名は「gend」、「amount」とします。

SELECT 
  CASE gender WHEN 0 THEN "女性" ELSE "男性" END as gend,
  COUNT(*) as amount
FROM students
GROUP BY gender;

-- 問5

-- 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。

-- 表示されるカラム名は「grade_gend」、「amount」とします。

SELECT
  CONCAT(grade, "_", CASE gender WHEN 0 THEN "女性" ELSE "男性" END) as grade_gend,
  COUNT(*)
FROM
  students
GROUP BY grade_gend
ORDER BY grade_gend;

-- 問6

-- 生徒ごとに各教科の合計点数を表示してください。

-- 表示されるカラム名は「student_id」、「name」、「sum_all」とします。

SELECT
  students.id as student_id,
  students.name as name,
  SUM(scores.score) as sum_all
FROM
  students
INNER JOIN scores ON students.id = scores.student_id
GROUP BY
  students.id;

-- 問7

-- 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。

-- 表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。

SELECT
  students.id as student_id,
  students.name as name,
  SUM(
    CASE subjects.category WHEN 1 THEN scores.score ELSE 0 END
  ) as bun,
  SUM(
    CASE subjects.category WHEN 2 THEN scores.score ELSE 0 END
  ) as ri,
  SUM(scores.score) as sum_all
FROM
  students
INNER JOIN scores ON students.id = scores.student_id
INNER JOIN subjects ON scores.subject_id = subjects.id
GROUP BY
  students.id;