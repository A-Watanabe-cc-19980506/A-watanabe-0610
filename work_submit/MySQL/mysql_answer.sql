-- 問1回答
SELECT 
	COUNT(*) AS amount 
FROM 
	students;


-- 問2回答
SELECT 
	COUNT(DISTINCT name) AS name_list 
FROM 
	students;


-- 問3回答
SELECT 
	grade AS grade,COUNT(*) AS amount 
FROM 
	students 
GROUP BY 
	grade;


-- 問4回答
SELECT 
	CASE gender 
		WHEN 0 THEN '女性' 
		WHEN 1 THEN '男性' 
		ELSE null
	END AS gend,COUNT(*) AS amount 
FROM 
	students 
GROUP BY 
	gender;


-- 問5回答
SELECT 
	CONCAT(grade,'_',CASE gender 
		WHEN 0 THEN '女性' 
		WHEN 1 THEN '男性' 
		ELSE null 
		END) AS grade_gend,COUNT(*) AS amount 
FROM 
	students 
GROUP BY 
	grade, gender;


-- 問6回答
SELECT
  students.id AS student_id,
  students.name AS name,
  SUM(scores.score) AS sum_all
FROM
  students
INNER JOIN
	scores ON students.id = scores.student_id
GROUP BY
  students.id;
  

-- 問7回答
SELECT 
	students.id AS student_id,
	students.name AS name,
	SUM(CASE 
		WHEN subjects.category = 1 THEN scores.score ELSE 0 END) AS bun,
	SUM(CASE 
		WHEN subjects.category = 2 THEN scores.score ELSE 0 END) AS ri,
	SUM(scores.score) AS sum_all 
FROM 
	scores
INNER JOIN 
	students ON scores.student_id = students.id
INNER JOIN 
	subjects ON scores.subject_id = subjects.id
GROUP BY 
	students.id;