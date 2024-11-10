-- –â1
SELECT count(*) AS amount FROM students;

-- –â‘è2
SELECT 
    count(distinct name) AS name_list
FROM students;

-- –â‘è3
SELECT 
    grade,
    count(*) AS amount
FROM students
GROUP BY grade;

-- –â‘è4
SELECT
    gender AS gend,
    count(*) AS amount
FROM students
GROUP BY gender;

-- –â‘è5
SELECT
    concat(grade, '_', gender) as grade_gend,
    count(*) AS amount
FROM students
GROUP BY grade, gender
ORDER BY grade_gend;

-- –â‘è6
SELECT
    st.id AS student_id,
    st.name,
    SUM(sc.score) AS sum_all
FROM students AS st
JOIN scores AS sc
    ON st.id = sc.student_id
GROUP BY student_id, name
ORDER BY student_id;

-- –â‘è7
SELECT
    st.id AS student_id,
    st.name,
    SUM(CASE WHEN sc.subject_id IN(1,2,5) THEN sc.score else 0 END) AS bun,
    SUM(CASE WHEN sc.subject_id IN(3,4) THEN sc.score else 0 END) AS ri,
    SUM(sc.score) AS sum_all
FROM students AS st
JOIN scores AS sc
    ON st.id = sc.student_id
JOIN subjects AS sub
    ON sc.subject_id = sub.id
GROUP BY student_id, name
ORDER BY student_id;
