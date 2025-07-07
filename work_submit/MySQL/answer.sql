/*問1全生徒の生徒数を表示してください。表示されるカラム名は「amount」とします。*/
SELECT COUNT(*) AS amount FROM students;

/*全生徒の中から同じnameを除いた総数を表示してください。表示されるカラム名は「name_list」とします。*/
SELECT COUNT(DISTINCT name) AS name_list
FROM students;

/*学年ごとの生徒数を表示してください。表示されるカラム名は「grade」、「amount」とします。*/
SELECT grade, COUNT(*) AS amount
FROM students
GROUP BY grade;

/*全生徒のうち、女性と男性が何人ずつかを表示してください。表示されるカラム名は「gend」、「amount」とします。*/
SELECT CASE gender WHEN 0 THEN '女性' WHEN 1 THEN '男性' END AS gend, COUNT(*) AS amount
FROM students
GROUP BY gender;

/*全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。表示されるカラム名は「grade_gend」、「amount」とします。*/
SELECT CONCAT(grade, '_', CASE gender WHEN 0 THEN '女性' WHEN 1 THEN '男性' END) AS grade_gend, COUNT(*) AS amount
FROM students
GROUP BY grade, gender;

/*生徒ごとに各教科の合計点数を表示してください。表示されるカラム名は「student_id」、「name」、「sum_all」とします。*/
SELECT s.id AS student_id, s.name, SUM(sc.score) AS sum_all
FROM students AS s
JOIN scores AS sc ON s.id = sc.student_id
GROUP BY s.id, s.name;

/*生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。*/
SELECT students.id AS student_id, students.name, SUM(CASE WHEN subjects.category = 1 THEN scores.score ELSE 0 END) AS bun, SUM(CASE WHEN subjects.category = 2 THEN scores.score ELSE 0 END) AS ri, SUM(scores.score) AS sum_all
FROM students
JOIN scores ON students.id = scores.student_id
JOIN subjects ON scores.subject_id = subjects.id
GROUP BY students.id, students.name;  