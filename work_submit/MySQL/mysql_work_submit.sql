-- 問1
SELECT count(*) AS amount FROM students;

-- 問題2
SELECT 
    count(distinct name) AS name_list
FROM students;

-- 問題3
SELECT 
    grade,
    count(*) AS amount
FROM students
GROUP BY grade;

-- 問題4
SELECT
    CASE 
        WHEN gender = 0 THEN '女性'
        WHEN gender = 1 THEN '男性'
    END AS gender,
    count(*) AS amount
FROM students
GROUP BY gender;

-- 問題5
SELECT
    concat(grade, '_',
        CASE 
            WHEN gender = 0 THEN '女性'
            WHEN gender = 1 THEN '男性'
        END
    ) AS grade_gend,
    count(*) AS amount
FROM students
GROUP BY grade, gender
ORDER BY grade_gend;

-- 問題6
SELECT
    st.id AS student_id,
    st.name,
    SUM(sc.score) AS sum_all
FROM students AS st
JOIN scores AS sc
    ON st.id = sc.student_id
GROUP BY student_id, name
ORDER BY student_id;

-- 問題7
SELECT
    st.id AS student_id,
    st.name,
    SUM(CASE WHEN sub.category IN(1) THEN sc.score else 0 END) AS bun,
    SUM(CASE WHEN sub.category IN(2)THEN sc.score else 0 END) AS ri,
    SUM(sc.score) AS sum_all
FROM students AS st
JOIN scores AS sc
    ON st.id = sc.student_id
JOIN subjects AS sub
    ON sc.subject_id = sub.id
GROUP BY student_id, name
ORDER BY student_id;
