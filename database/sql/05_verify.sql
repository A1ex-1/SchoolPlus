\echo '--- 1) Row counts AFTER (compare with BEFORE) ---'
SELECT 'classes' t, count(*) FROM classes UNION ALL
SELECT 'teachers', count(*) FROM teachers UNION ALL
SELECT 'students', count(*) FROM students UNION ALL
SELECT 'grades',   count(*) FROM grades   UNION ALL
SELECT 'absences', count(*) FROM absences UNION ALL
SELECT 'lessons',  count(*) FROM lessons;

\echo '--- 2) Old rows missing or changed (each must return 0 rows) ---'
SELECT * FROM snap.grades EXCEPT
SELECT id, student_id, subject_id, teacher_id, grade, graded_on, created_at FROM grades;

SELECT * FROM snap.absences EXCEPT
SELECT id, student_id, lesson_id, absence_date, reason FROM absences;

SELECT * FROM snap.students EXCEPT
SELECT id, user_id, first_name, last_name, class_id FROM students;

\echo '--- 3) Checksums (the two hashes must be identical) ---'
SELECT md5(string_agg(g::text, '|' ORDER BY id)) AS before_hash FROM snap.grades g;
SELECT md5(string_agg(row(id,student_id,subject_id,teacher_id,grade,graded_on,created_at)::text, '|' ORDER BY id)) AS after_hash FROM grades;

\echo '--- 4) Rows without a school (must be 0) ---'
SELECT count(*) AS grades_without_school FROM grades WHERE school_id IS NULL;