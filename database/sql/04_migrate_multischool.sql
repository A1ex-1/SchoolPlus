-- 1. New table + the existing school becomes school #1
CREATE TABLE schools (
  id   serial PRIMARY KEY,
  name text NOT NULL UNIQUE
);
INSERT INTO schools(id, name) VALUES (1, 'Original school');
SELECT setval('schools_id_seq', 1);

-- 2. Add school_id as NULLABLE first, then backfill
ALTER TABLE classes  ADD COLUMN school_id int;
ALTER TABLE teachers ADD COLUMN school_id int;
ALTER TABLE students ADD COLUMN school_id int;
ALTER TABLE subjects ADD COLUMN school_id int;
ALTER TABLE lessons  ADD COLUMN school_id int;
ALTER TABLE grades   ADD COLUMN school_id int;
ALTER TABLE absences ADD COLUMN school_id int;
ALTER TABLE users    ADD COLUMN school_id int;

UPDATE classes  SET school_id = 1;
UPDATE teachers SET school_id = 1;
UPDATE students SET school_id = 1;
UPDATE subjects SET school_id = 1;
UPDATE lessons  SET school_id = 1;
UPDATE grades   SET school_id = 1;
UPDATE absences SET school_id = 1;
UPDATE users u SET school_id = 1 WHERE u.role_id <> (SELECT id FROM roles WHERE name='admin');

-- 3. Enforce it
ALTER TABLE classes  ALTER COLUMN school_id SET NOT NULL;
ALTER TABLE teachers ALTER COLUMN school_id SET NOT NULL;
ALTER TABLE students ALTER COLUMN school_id SET NOT NULL;
ALTER TABLE subjects ALTER COLUMN school_id SET NOT NULL;
ALTER TABLE lessons  ALTER COLUMN school_id SET NOT NULL;
ALTER TABLE grades   ALTER COLUMN school_id SET NOT NULL;
ALTER TABLE absences ALTER COLUMN school_id SET NOT NULL;

ALTER TABLE classes  ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE teachers ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE students ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE subjects ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE lessons  ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE grades   ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE absences ADD FOREIGN KEY (school_id) REFERENCES schools(id);
ALTER TABLE users    ADD FOREIGN KEY (school_id) REFERENCES schools(id);

-- 4. Names unique PER SCHOOL
ALTER TABLE classes  DROP CONSTRAINT classes_name_key;
ALTER TABLE classes  ADD CONSTRAINT classes_school_name_uq UNIQUE (school_id, name);
ALTER TABLE subjects DROP CONSTRAINT subjects_name_key;
ALTER TABLE subjects ADD CONSTRAINT subjects_school_name_uq UNIQUE (school_id, name);

-- 5. Composite keys so rows can't reference another school's data
ALTER TABLE classes  ADD CONSTRAINT classes_id_school_uq  UNIQUE (id, school_id);
ALTER TABLE teachers ADD CONSTRAINT teachers_id_school_uq UNIQUE (id, school_id);
ALTER TABLE students ADD CONSTRAINT students_id_school_uq UNIQUE (id, school_id);
ALTER TABLE subjects ADD CONSTRAINT subjects_id_school_uq UNIQUE (id, school_id);
ALTER TABLE lessons  ADD CONSTRAINT lessons_id_school_uq  UNIQUE (id, school_id);

ALTER TABLE students ADD FOREIGN KEY (class_id, school_id)   REFERENCES classes(id, school_id);
ALTER TABLE lessons  ADD FOREIGN KEY (class_id, school_id)   REFERENCES classes(id, school_id);
ALTER TABLE lessons  ADD FOREIGN KEY (teacher_id, school_id) REFERENCES teachers(id, school_id);
ALTER TABLE lessons  ADD FOREIGN KEY (subject_id, school_id) REFERENCES subjects(id, school_id);
ALTER TABLE grades   ADD FOREIGN KEY (student_id, school_id) REFERENCES students(id, school_id);
ALTER TABLE grades   ADD FOREIGN KEY (teacher_id, school_id) REFERENCES teachers(id, school_id);
ALTER TABLE grades   ADD FOREIGN KEY (subject_id, school_id) REFERENCES subjects(id, school_id);
ALTER TABLE absences ADD FOREIGN KEY (student_id, school_id) REFERENCES students(id, school_id);
ALTER TABLE absences ADD FOREIGN KEY (lesson_id, school_id)  REFERENCES lessons(id, school_id);

-- 6. Indexes
CREATE INDEX ON students (school_id, class_id);
CREATE INDEX ON grades   (school_id, student_id);
CREATE INDEX ON absences (school_id, student_id, absence_date);