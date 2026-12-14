\echo '--- Add school 2 with its own data ---'
INSERT INTO schools(name) VALUES ('School 2');
INSERT INTO classes(name, school_id) VALUES ('7.A', 2);
INSERT INTO teachers(first_name,last_name,school_id) VALUES ('New','Teacher',2);
INSERT INTO students(first_name,last_name,class_id,school_id)
VALUES ('New','Student',(SELECT id FROM classes WHERE school_id=2 AND name='7.A'),2);

\echo '--- MUST FAIL: school 1 student with a school 2 class ---'
INSERT INTO students(first_name,last_name,class_id,school_id)
VALUES ('Bad','Row',(SELECT id FROM classes WHERE school_id=2 LIMIT 1),1);

\echo '--- MUST FAIL: school 2 teacher grading a school 1 student ---'
INSERT INTO grades(student_id,subject_id,teacher_id,grade,school_id)
VALUES (1, 1, (SELECT id FROM teachers WHERE school_id=2), 8, 1);

\echo '--- Data per school ---'
SELECT school_id, count(*) FROM students GROUP BY school_id ORDER BY school_id;