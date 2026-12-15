# SchoolPlus

An e-klase-style school management system built with Laravel and PostgreSQL.
Stores grades, absences and timetables for 1200 students and 100 teachers,
and supports multiple schools.

## Tech stack
- Laravel (PHP), PostgreSQL 17, Laragon

## Roles
- **Student**: grades, timetable, absences (account created by an admin)
- **Teacher**: own timetable, grade entry, absence marking (created by admin)
- **Admin**: schools, classes, teacher accounts (created via `php artisan user:create-admin`)

## Setup
1. Create the database: `CREATE DATABASE school;`
2. Copy `.env.example` to `.env` and set `DB_CONNECTION=pgsql`, `DB_DATABASE=school`
3. `composer install`
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan db:seed`
7. `php artisan serve`

Demo logins (password `password`): `admin@school.test`, `teacher@school.test`, `student@school.test`

## Database design (v1: one school)
Tables: roles, users, teachers, classes, students, subjects, lessons, grades, absences.
- Foreign keys link all related data.
- UNIQUE constraints prevent duplicate absences and timetable clashes
  (a class or teacher cannot have two lessons at the same time).
- CHECK constraints keep grades between 1 and 10.
- PostgreSQL row-level locking and MVCC let many teachers enter grades at once.
- Access rights: role table plus role middleware in Laravel.

## Change #1: multi-school data model

### What changed
- New `schools` table; the existing school became school #1.
- `school_id` added to classes, teachers, students, subjects, lessons, grades, absences and users.
- Class and subject names are now unique per school, not globally.
- Composite foreign keys `(id, school_id)` make the database reject rows that
  link data from two different schools.
- In the app, a global scope (`SchoolScope`) filters every query by the user's school.

### How data was preserved
1. Backup taken first with `pg_dump` (see `docs/backup_proof.txt`).
2. Snapshot of old tables copied to a `snap` schema.
3. Migration used only `ALTER TABLE ... ADD COLUMN`, backfill `UPDATE`, then constraints.
   No `DROP TABLE`. The migration ran in a single transaction.
4. Verification (see `docs/verify_output.txt`):
   - row counts identical before and after
   - `EXCEPT` queries returned 0 rows (no old row missing or changed)
   - md5 checksum of old grades equals the checksum after migration
   - no rows without a school
5. Isolation test (see `docs/isolation_output.txt`): inserting a row that mixes
   two schools fails with a foreign key violation.

### Files
- `database/sql/01_schema_v1.sql` to `06_isolation_test.sql`
- `database/migrations/` (v1 schema and `add_multischool_support`)
- `docs/` (evidence outputs)
