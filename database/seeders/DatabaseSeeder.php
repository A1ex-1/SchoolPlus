<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // roles, subjects, teachers, classes, students, grades, lessons, absences
        DB::unprepared(file_get_contents(database_path('sql/02_seed.sql')));

        $roles = DB::table('roles')->pluck('id', 'name');
        $pw = Hash::make('password');

        DB::table('users')->insert([
            'email' => 'admin@school.test', 'password' => $pw, 'role_id' => $roles['admin'],
        ]);

        $teacherUser = DB::table('users')->insertGetId([
            'email' => 'teacher@school.test', 'password' => $pw, 'role_id' => $roles['teacher'],
        ]);
        DB::table('teachers')->where('id', 1)->update(['user_id' => $teacherUser]);

        $studentUser = DB::table('users')->insertGetId([
            'email' => 'student@school.test', 'password' => $pw, 'role_id' => $roles['student'],
        ]);
        DB::table('students')->where('id', 1)->update(['user_id' => $studentUser]);
    }
}