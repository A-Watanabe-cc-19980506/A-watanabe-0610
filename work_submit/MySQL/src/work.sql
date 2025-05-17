-- 問1 全生徒の生徒数を表示してください。
-- 表示されるカラム名は「amount」とします。
SELECT COUNT(*) AS amount FROM database.students;

-- 問2 全生徒の中から同じnameを除いた総数を表示してください。
-- 全生徒の中から同じnameを除いた総数を表示してください。
SELECT COUNT(DISTINCT name) AS name_list FROM database.students;

-- 問3 学年ごとの生徒数を表示してください。
-- 表示されるカラム名は「grade」、「amount」とします。
SELECT grade AS grabe, COUNT(*) AS amount
FROM database.students
GROUP BY grade;

-- 問4 全生徒のうち、女性と男性が何人ずつかを表示してください。
-- 表示されるカラム名は「gend」、「amount」とします。
SELECT CASE WHEN gender = 0 THEN "女性"
WHEN gender = 1 THEN "男性"
END AS gend, COUNT(*) AS amount
FROM database.students
GROUP BY gender;

-- 問5 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。
-- 表示されるカラム名は「grade_gend」、「amount」とします。
SELECT 
CASE WHEN grade = 1 AND gender = 0 THEN "1年女性"
WHEN grade = 1 AND gender = 1 THEN "1年男性"
WHEN grade = 2 AND gender = 0 THEN "2年女性"
WHEN grade = 2 AND gender = 1 THEN "2年男性"
WHEN grade = 3 AND gender = 0 THEN "3年女性"
WHEN grade = 3 AND gender = 1 THEN "3年男性"
END AS grade_gend, COUNT(*) AS amount
FROM database.students
GROUP BY gender,grade;

-- 問6 生徒ごとに各教科の合計点数を表示してください。
-- 表示されるカラム名は「student_id」、「name」、「sum_all」とします。
SELECT DISTINCT student_id,students.name,SUM(scores.score) AS sum_all 
FROM database.students INNER JOIN database.scores ON scores.student_id = students.id 
GROUP BY scores.student_id;

-- 問7 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。
-- 表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。
SELECT DISTINCT student_id,students.name,
SUM(CASE WHEN subjects.category = 1 THEN scores.score ELSE 0 END) AS bun,
SUM(CASE WHEN subjects.category = 2 THEN scores.score ELSE 0 END) AS ri,
SUM(scores.score) AS sum_all 
FROM database.students INNER JOIN database.scores ON scores.student_id = students.id
INNER JOIN database.subjects ON scores.subject_id = subjects.id  
GROUP BY scores.student_id;


