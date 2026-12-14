CREATE TABLE roles (
  id   smallserial PRIMARY KEY,
  name text NOT NULL UNIQUE            -- admin, teacher, student
);

CREATE TABLE users (
  id             serial PRIMARY KEY,
  email          text NOT NULL UNIQUE,
  password       text NOT NULL,
  remember_token varchar(100),
  role_id        smallint NOT NULL REFERENCES roles(id)
);

CREATE TABLE teachers (
  id         serial PRIMARY KEY,
  user_id    int UNIQUE REFERENCES users(id),
  first_name text NOT NULL,
  last_name  text NOT NULL
);

CREATE TABLE classes (
  id                 serial PRIMARY KEY,
  name               varchar(10) NOT NULL UNIQUE,   -- e.g. 7.A
  homeroom_teacher_id int REFERENCES teachers(id)
);

CREATE TABLE students (
  id         serial PRIMARY KEY,
  user_id    int UNIQUE REFERENCES users(id),
  first_name text NOT NULL,
  last_name  text NOT NULL,
  class_id   int NOT NULL REFERENCES classes(id)
);

CREATE TABLE subjects (
  id   serial PRIMARY KEY,
  name text NOT NULL UNIQUE
);

CREATE TABLE lessons (          -- timetable
  id         serial PRIMARY KEY,
  class_id   int NOT NULL REFERENCES classes(id),
  subject_id int NOT NULL REFERENCES subjects(id),
  teacher_id int NOT NULL REFERENCES teachers(id),
  weekday    smallint NOT NULL CHECK (weekday BETWEEN 1 AND 5),
  lesson_no  smallint NOT NULL CHECK (lesson_no BETWEEN 1 AND 10),
  UNIQUE (class_id,   weekday, lesson_no),   -- class can't have two lessons at once
  UNIQUE (teacher_id, weekday, lesson_no)    -- teacher can't be in two places
);

CREATE TABLE grades (
  id         bigserial PRIMARY KEY,
  student_id int NOT NULL REFERENCES students(id),
  subject_id int NOT NULL REFERENCES subjects(id),
  teacher_id int NOT NULL REFERENCES teachers(id),
  grade      smallint NOT NULL CHECK (grade BETWEEN 1 AND 10),
  graded_on  date NOT NULL DEFAULT current_date,
  created_at timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE absences (
  id           bigserial PRIMARY KEY,
  student_id   int NOT NULL REFERENCES students(id),
  lesson_id    int NOT NULL REFERENCES lessons(id),
  absence_date date NOT NULL,
  reason       text NOT NULL DEFAULT 'unexcused'
               CHECK (reason IN ('unexcused','sick','excused')),
  UNIQUE (student_id, lesson_id, absence_date)   -- no duplicate absence records
);

CREATE INDEX ON grades (student_id);
CREATE INDEX ON absences (student_id, absence_date);
CREATE INDEX ON students (class_id);
