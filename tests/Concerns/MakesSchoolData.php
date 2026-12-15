<?php

namespace Tests\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait MakesSchoolData
{
    protected array $roles = [];

    protected function seedRoles(): void
    {
        foreach (['admin', 'teacher', 'student'] as $r) {
            DB::table('roles')->insert(['name' => $r]);
        }
        $this->roles = DB::table('roles')->pluck('id', 'name')->all();
    }

    protected function makeSchool(): int
    {
        return DB::table('schools')->insertGetId(['name' => 'School '.Str::random(8)]);
    }

    protected function makeClass(int $schoolId, string $name = '7.A'): int
    {
        return DB::table('classes')->insertGetId(['name' => $name, 'school_id' => $schoolId]);
    }

    protected function makeSubject(int $schoolId): int
    {
        return DB::table('subjects')->insertGetId(['name' => 'Math', 'school_id' => $schoolId]);
    }

    /** @return array{0: User, 1: int} the user and the teachers.id */
    protected function makeTeacher(int $schoolId): array
    {
        $user = User::create([
            'email' => Str::random(8).'@test.local', 'password' => 'password',
            'role_id' => $this->roles['teacher'], 'school_id' => $schoolId,
        ]);
        $id = DB::table('teachers')->insertGetId([
            'user_id' => $user->id, 'first_name' => 'T', 'last_name' => 'Teacher', 'school_id' => $schoolId,
        ]);
        return [$user, $id];
    }

    /** @return array{0: User, 1: int} the user and the students.id */
    protected function makeStudent(int $schoolId, int $classId): array
    {
        $user = User::create([
            'email' => Str::random(8).'@test.local', 'password' => 'password',
            'role_id' => $this->roles['student'], 'school_id' => $schoolId,
        ]);
        $id = DB::table('students')->insertGetId([
            'user_id' => $user->id, 'first_name' => 'S', 'last_name' => 'Student',
            'class_id' => $classId, 'school_id' => $schoolId,
        ]);
        return [$user, $id];
    }

    protected function makeLesson(int $schoolId, int $classId, int $subjectId, int $teacherId): int
    {
        return DB::table('lessons')->insertGetId([
            'class_id' => $classId, 'subject_id' => $subjectId, 'teacher_id' => $teacherId,
            'weekday' => 1, 'lesson_no' => 1, 'school_id' => $schoolId,
        ]);
    }
}
