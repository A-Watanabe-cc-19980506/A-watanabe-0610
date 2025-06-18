問1 
SELECT 
    COUNT(*) AS amount 
FROM 
    students;

問2 
SELECT 
    COUNT(DISTINCT name) AS name_list 
FROM 
    students;

問3 
SELECT 
    grade, 
    COUNT(grade) AS amount 
FROM 
    students 
GROUP BY grade;

問4 
SELECT  
    CASE WHEN gender = 0 THEN '女性' WHEN gender = 1 THEN '男性'END AS gend,
    COUNT(gender) AS amount 
FROM 
    students 
GROUP BY gender;

問5 
SELECT 
    CONCAT(CASE WHEN grade THEN CONCAT(grade, '年') END, 
    CASE WHEN gender = 0 THEN '女性' WHEN gender = 1 THEN '男性'END)AS grade_gend, 
    CASE WHEN COUNT(gender) THEN CONCAT(COUNT(gender),'人')END AS amount 
FROM 
    students 
GROUP BY grade,gender;

問6 
SELECT 
    scores.student_id,
    students.name, 
    SUM(scores.score)AS sum_all 
FROM 
    students 
RIGHT OUTER JOIN scores ON students.id = scores.student_id 
GROUP BY scores.student_id;

問7 
SELECT 
	student_id,
	students.name, 
	COALESCE(SUM(CASE WHEN subjects.category = 1 THEN scores.score END),0)AS bun,
	COALESCE(SUM(CASE WHEN subjects.category = 2 THEN scores.score END),0)AS ri,
	COALESCE(SUM(scores.score),0)AS sum_all 
FROM 
	students 
LEFT OUTER JOIN scores ON students.id = scores.student_id 
LEFT OUTER JOIN subjects ON scores.subject_id = subjects.id
GROUP BY 
	students.id,students.name;