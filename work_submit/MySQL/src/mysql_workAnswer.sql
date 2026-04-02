-- 全生徒の生徒数を表示してください。表示されるカラム名は「amount」とします。
SELECT COUNT(*) AS amount FROM students;

-- 全生徒の中から同じnameを除いた総数を表示してください。表示されるカラム名は「name_list」とします。
SELECT COUNT(DISTINCT name) AS name_list FROM students;

-- 学年ごとの生徒数を表示してください。表示されるカラム名は「grade」、「amount」とします。
SELECT grade, COUNT(*) AS amount 
FROM students 
GROUP BY grade;

-- 全生徒のうち、女性と男性が何人ずつかを表示してください。表示されるカラム名は「gend」、「amount」とします。
SELECT gender AS gend, COUNT(*) AS amount 
FROM students 
GROUP BY gender;

-- 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。表示されるカラム名は「grade_gend」、「amount」とします。
SELECT CONCAT(grade, '年-', CASE WHEN gender = 0 THEN '女' ELSE '男' END) AS grade_gend, COUNT(*) AS amount 
FROM students 
GROUP BY grade, gender;

-- 生徒ごとに各教科の合計点数を表示してください。表示されるカラム名は「student_id」、「name」、「sum_all」とします。
SELECT s.id AS student_id,  s.name,  SUM(sc.score) AS sum_all 
FROM students AS s
JOIN scores AS sc ON s.id = sc.student_id
GROUP BY s.id, s.name;

-- 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。
SELECT s.id AS student_id, s.name, 
    SUM(CASE WHEN sub.category = 1 THEN sc.score ELSE 0 END) AS bun,
    SUM(CASE WHEN sub.category = 2 THEN sc.score ELSE 0 END) AS ri,
    SUM(sc.score) AS sum_all
FROM students AS s
JOIN scores AS sc ON s.id = sc.student_id
JOIN subjects AS sub ON sc.subject_id = sub.id
GROUP BY s.id, s.name;
