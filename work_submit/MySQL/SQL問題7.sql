SELECT	students.id,
		students.name,
		SUM(CASE WHEN category = '1' THEN score ELSE 0 END) AS bun,
		SUM(CASE WHEN category = '2' THEN score ELSE 0 END) AS ri,
		SUM(score) AS sum_all
FROM scores
LEFT OUTER JOIN students ON scores.student_id = students.id
LEFT OUTER JOIN subjects ON scores.subject_id = subjects.id
GROUP BY student_id;