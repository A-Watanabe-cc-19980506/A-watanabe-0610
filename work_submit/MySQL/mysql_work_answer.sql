USE `database`;
SELECT * FROM students LIMIT 5;
-- 問1：全生徒の生徒数
SELECT COUNT(*) AS amount
FROM students;
-- 問2：重複しない名前の数
SELECT COUNT(DISTINCT name) AS name_list
FROM students;
-- 問3：学年ごとの生徒数
SELECT grade,
       COUNT(*) AS amount
FROM students
GROUP BY grade
ORDER BY grade;
-- 問4：男女それぞれの人数
SELECT gender AS gend,
       COUNT(*) AS amount
FROM students
GROUP BY gender;
-- 問5：学年×男女の人数
SELECT CONCAT(grade, '_', gender) AS grade_gend,
       COUNT(*) AS amount
FROM students
GROUP BY grade, gender
ORDER BY grade, gender;
-- 問6：生徒ごとの全教科合計
SELECT  st.id AS student_id,
        st.name,
        SUM(sc.score) AS sum_all
FROM    students st
JOIN    scores   sc
          ON sc.student_id = st.id
GROUP BY st.id, st.name
ORDER BY st.id;
-- 問7：文系・理系・全教科の合計
SELECT  st.id AS student_id,
        st.name,
        SUM(CASE WHEN sub.category = '文系' THEN sc.score ELSE 0 END) AS bun,
        SUM(CASE WHEN sub.category = '理系' THEN sc.score ELSE 0 END) AS ri,
        SUM(sc.score) AS sum_all
FROM    students st
JOIN    scores   sc  ON sc.student_id = st.id
JOIN    subjects sub ON sc.subject_id = sub.id
GROUP BY st.id, st.name
ORDER BY st.id;



