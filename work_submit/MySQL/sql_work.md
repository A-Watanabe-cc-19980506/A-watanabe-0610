# 問1
- 全生徒の生徒数を表示してください。
- 表示されるカラム名は「amount」とします。
```
SELECT COUNT(*) AS amount FROM students;
```

# 問2
- 全生徒の中から同じnameを除いた総数を表示してください。
- 表示されるカラム名は「name_list」とします。
```
SELECT DISTINCT name AS name_list FROM students;
```

# 問3
- 学年ごとの生徒数を表示してください。
- 表示されるカラム名は「grade」、「amount」とします。
```
SELECT COUNT(name) AS amount, grade FROM students GROUP BY grade;
```

# 問4
- 全生徒のうち、女性と男性が何人ずつかを表示してください。
- 表示されるカラム名は「gend」、「amount」とします。

```
SELECT CASE(gender) WHEN 0 THEN '女性' ELSE '男性' END AS gend, COUNT(name) AS amount FROM students GROUP BY gender;
```

# 問5
- 全生徒のうち、学年ごとに女性と男性が何人ずつかを表示してください。
- 表示されるカラム名は「grade_gend」、「amount」とします。

```
SELECT 
     CONCAT(grade,'_',CASE(gender) WHEN 0 THEN '女性' ELSE '男性' END) AS grade_gend
    ,COUNT(name) AS amount 
FROM students 
GROUP BY grade, gender 
ORDER BY grade, gender
    ;
```

# 問6
- 生徒ごとに各教科の合計点数を表示してください。
- 表示されるカラム名は「student_id」、「name」、「sum_all」とします。
```
SELECT 
     scr.student_id AS student_id
    ,std.name AS name
    ,sum(scr.score) AS sum_all 
FROM scores scr
    INNER JOIN students std
    ON std.id = scr.student_id
GROUP BY 
     student_id
    ,name
ORDER BY
    student_id
    ;
```

# 問7
- 生徒ごとに理系教科、文系教科、全教科それぞれの合計点数を分けて表示してください。
- 表示されるカラム名は「student_id」、「name」、「bun」、「ri」、「sum_all」とします。

```
SELECT
     scr.student_id
    ,std.name
    ,SUM(CASE WHEN sub.category = 1 THEN scr.score ELSE 0 END) AS bun
    ,SUM(CASE WHEN sub.category = 2 THEN scr.score ELSE 0 END) AS ri
    ,SUM(scr.score) AS sum_all
FROM scores scr
    INNER JOIN students std ON std.id = scr.student_id
    INNER JOIN subjects sub ON sub.id = scr.subject_id
GROUP BY scr.student_id, std.name
ORDER BY scr.student_id
    ;
```
