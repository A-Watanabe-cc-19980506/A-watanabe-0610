/*問1 全生徒の生徒数を表示してください。*/
SELECT COUNT(id) AS amount FROM students;
/*問2 全生徒の中から同じnameを除いた総数を表示してください。 「name_list」*/
SELECT COUNT(DISTINCT name) AS name_list FROM students;
/*問 3 学 年 ご と の 生 徒 数 を 表 示 し て く だ さ い 。 「 grade 」 、 「 amount 」*/ 
SELECT grade AS grade, COUNT(grade) AS amount FROM students GROUP BY grade;
/* 問 4 全 生 徒 の う ち 、 女 性 と 男 性 が 何 人 ず つ か を 表 示 し て く だ さ い 。 「 gend 」 、 「 amount 」*/ 
SELECT gender as gend, COUNT(gender) as amount FROM students GROUP BY gender;
/* 問 5 全 生 徒 の う ち 、 学 年 ご と に 女 性 と 男 性 が 何 人 ず つ か を 表 示 し て く だ さ い 。 「 grade_gend 」 、 「 amount 」*/ 
SELECT CONCAT(grade,'-',gender) AS grade_gend,COUNT(gender) AS amount FROM students GROUP BY grade,gender ORDER BY grade;
/* 問 6 生 徒 ご と に 各 教 科 の 合 計 点 数 を 表 示 し て く だ さ い 。 「 student_id 」 、 「 name 」 、 「 sum_all 」*/
SELECT students.id AS student_id ,students.name as name,
    SUM(scores.score) AS sum_all 
FROM students 
INNER JOIN scores ON students.id = scores.student_id 
GROUP BY students.id;
/* 問 7 生 徒 ご と に 理 系 教 科 、 文 系 教 科 、 全 教 科 そ れ ぞ れ の 合 計 点 数 を 分 け て 表 示 し て く だ さ い 。 「 student_id 」 、 「 name 」 、 「 bun 」 、 「 ri 」 、 「 sum_all 」*/
SELECT students.id AS student_id ,students.name as name,
    SUM(CASE WHEN scores.subject_id = 1 OR scores.subject_id = 2 OR scores.subject_id = 5 THEN scores.score ELSE 0 END) AS bun,
    SUM(CASE WHEN scores.subject_id = 3 OR scores.subject_id = 4 THEN scores.score ELSE 0 END) AS ri, 
    SUM(scores.score) AS sum_all 
FROM students 
INNER JOIN scores ON students.id = scores.student_id 
INNER JOIN subjects ON scores.subject_id = subjects.id 
GROUP BY students.id;