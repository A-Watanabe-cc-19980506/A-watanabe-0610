--問１
--問題）全生徒の生徒数を表示してください。
    --表示されるカラム名は「amount」とします。
--解答）
SELECT COUNT(*) AS amount FROM students;

--問２
--問題）全生徒の中から同じnameを除いた総数を表示してください。
    --表示されるカラム名は「name_list」とします。
--解答）
SELECT COUNT(DISTINCT name) AS name_list FROM students;

--問３
--問題）学年ごとの生徒数を表示してください。
    表示されるカラム名は「grade」、「amount」とします。
--解答）
SELECT grade AS grade, COUNT(*) AS amount FROM students GROUP BY grade;

--問4
--問題）全生徒のうち、女性と男性が何人ずつかを表示してください。
    --表示されるカラム名は「gend」、「amount」とします。
--解答）
SELECT (CASE gender WHEN 0 THEN '女性' WHEN 1 THEN '男性' ELSE null END) AS gend, 
COUNT(*) AS amount FROM students GROUP BY gender;

--問５
--問題）全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。
    --表示されるカラム名は「grade_gend」、「amount」とします。
--解答）
SELECT
(CASE WHEN gender = 1 THEN CONCAT(grade,'_','男性') 
WHEN gender = 0 THEN CONCAT(grade,'_','女性') ELSE null END) AS grade_gend,
COUNT(*) AS amount FROM students GROUP BY grade_gend;

--問６
--問題）生徒ごとに各教科の合計点数を表示してください。
    --表示されるカラム名は「student_id」、「name」、「sum_all」とします。
--解答）
SELECT students.id AS student_id, students.name, SUM(scores.score) AS sum_all FROM students 
JOIN scores ON scores.student_id = students.id
GROUP BY student_id;

--問７
--問題）生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。
    --表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。
--解答）
SELECT students.id AS student_id, students.name,
SUM(CASE WHEN subject_id IN ('1','2','5') THEN scores.score ELSE 0 END) AS bun,
SUM(CASE WHEN subject_id IN ('3','4') THEN scores.score ELSE 0 END) AS ri,
SUM(scores.score) AS sum_all FROM students 
JOIN scores ON scores.student_id = students.id
GROUP BY student_id;