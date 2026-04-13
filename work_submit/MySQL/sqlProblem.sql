-- 問1
select count(*) as amount from students;

-- 問2
select distinct name as name_list from students;

-- 問3
select grade, count(*) as amount from students group by grade;

-- 問4
select case gender when 0 then '女性' when 1 then '男性' end as gend,count(*) as amount from students group by gender;

-- 問5
select concat(grade,'年生_',case gender when 0 then '女性' when 1 then '男性' end) as grade_gend,count(*) as amount FROM students group by gender , grade;

-- 問6
select scores.student_id, students.name, sum(scores.score) as sum_all from students join scores on students.id = scores.student_id group by scores.student_id ;

-- 問7
select scores.student_id, students.name, 
sum(case when category = 1 then scores.score else 0 end ) as bun,
sum(case when category = 2 then scores.score else 0 end ) as ri,
sum(scores.score) as sum_all
from students join scores on students.id = scores.student_id join subjects on scores.subject_id = subjects.id 
group by scores.student_id
order by students.id ;



