-- 問1: 全生徒の生徒数を表示してください。
SELECT COUNT(*) AS amount FROM students;

-- 問2: 全生徒の中から同じ名前を除いた総数を表示してください。
SELECT COUNT(DISTINCT name) AS name_list FROM students;

-- 問3: 学年ごとの生徒数を表示してください。
SELECT grade, COUNT(*) AS amount FROM students GROUP BY grade;

-- 問4: 全生徒のうち、女性と男性が何人ずつかを表示してください。
SELECT 
    CASE WHEN gender = 0 THEN '女性' ELSE '男性' END AS gend,
    COUNT(*) AS amount 
FROM students 
GROUP BY gender;

-- 問5: 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。
SELECT 
    grade, 
    CASE WHEN gender = 0 THEN '女性' ELSE '男性' END AS grade_gend,
    COUNT(*) AS amount 
FROM students 
GROUP BY grade, gender;

-- 問6: 生徒ごとに各教科の合計点数を表示してください。
SELECT 
    student_id, 
    name, 
    SUM(score) AS sum_all 
FROM scores 
JOIN students ON students.id = scores.student_id 
GROUP BY student_id, name;

-- 問7: 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。
SELECT 
    student_id, 
    name, 
    SUM(CASE WHEN subjects.category = 1 THEN score ELSE 0 END) AS bun,
    SUM(CASE WHEN subjects.category = 2 THEN score ELSE 0 END) AS ri,
    SUM(score) AS sum_all 
FROM scores 
JOIN students ON students.id = scores.student_id 
JOIN subjects ON subjects.id = scores.subject_id 
GROUP BY student_id, name;