SELECT CONCAT(
        grade, '_', CASE gender
            WHEN 0 THEN '女性'
            WHEN 1 THEN '男性'
        END
    ) AS grade_gend, COUNT(*) AS amount
FROM students
GROUP BY
    grade,
    gender
ORDER BY grade, gender;