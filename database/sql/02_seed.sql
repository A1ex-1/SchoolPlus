INSERT INTO roles(name) VALUES ('admin'),('teacher'),('student');
INSERT INTO subjects(name) VALUES ('Math'),('Latvian'),('English'),('Physics');

INSERT INTO teachers(first_name,last_name)
SELECT 'Teacher'||g, 'Surname'||g FROM generate_series(1,100) g;

INSERT INTO classes(name, homeroom_teacher_id)
SELECT (1+(g-1)/4)||'.'||chr(64+1+(g-1)%4), g FROM generate_series(1,48) g;

INSERT INTO students(first_name,last_name,class_id)
SELECT 'Student'||g, 'Surname'||g, 1+(g-1)%48 FROM generate_series(1,1200) g;

INSERT INTO grades(student_id,subject_id,teacher_id,grade,graded_on)
SELECT 1+(g%1200), 1+(g%4), 1+(g%100), 1+(g%10), current_date - (g%200)
FROM generate_series(1,20000) g;

INSERT INTO lessons(class_id,subject_id,teacher_id,weekday,lesson_no)
SELECT c, 1+((c+d+n)%4), 1+((c*5+d*7+n*3)%100), d, n
FROM generate_series(1,48) c, generate_series(1,5) d, generate_series(1,6) n
ON CONFLICT DO NOTHING;

INSERT INTO absences(student_id,lesson_id,absence_date)
SELECT 1+(g%1200), 1+(g%(SELECT count(*) FROM lessons)), current_date-(g%150)
FROM generate_series(1,3000) g
ON CONFLICT DO NOTHING;