SELECT scores.student_id,students.name,SUM(score) AS sum_all
FROM students 
RIGHT OUTER JOIN scores ON students.id = scores.student_id
GROUP BY scores.student_id,students.name;