-- 問1 全生徒の生徒数を表示
SELECT COUNT(*) AS amount FROM students;

-- 問2 全生徒の中から同じnameを除いた総数を表示
SELECT COUNT(DISTINCT name) AS name_list FROM students;

-- 問3 学年ごとの生徒数を表示
SELECT grade, COUNT(*) AS amount 
FROM students 
GROUP BY grade;

-- 問4 全生徒のうち、女性と男性が何人ずつかを表示
SELECT gender AS gend, COUNT(*) AS amount 
FROM students 
GROUP BY gender;

-- 問5 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示
SELECT CONCAT(grade, '_', gender) AS grade_gend, COUNT(*) AS amount 
FROM students 
GROUP BY grade, gender;

-- 問6 生徒ごとに各教科の合計点数を表示
SELECT ST.id AS student_id, ST.name, SUM(SC.score) AS sum_all
FROM students AS ST
LEFT JOIN scores AS SC 
ON ST.id = SC.student_id
GROUP BY ST.id, ST.name;

-- 問7 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示
SELECT 
    ST.id AS student_id, 
    ST.name,
    SUM(CASE WHEN sub.category = 1 THEN SC.score ELSE 0 END) AS bun,
    SUM(CASE WHEN sub.category = 2 THEN SC.score ELSE 0 END) AS ri,
    SUM(SC.score) AS sum_all
FROM students AS ST
LEFT JOIN scores AS SC ON ST.id = SC.student_id
LEFT JOIN subjects AS sub ON SC.subject_id = sub.id
GROUP BY ST.id, ST.name;