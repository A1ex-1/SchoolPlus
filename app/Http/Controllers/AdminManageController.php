<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminManageController extends Controller
{
        public function students(Request $request)
    {
        $classes = DB::table('classes')
            ->join('schools', 'schools.id', '=', 'classes.school_id')
            ->orderBy('schools.name')->orderBy('classes.name')
            ->get(['classes.id', 'classes.name', 'schools.name as school_name']);

        $q = trim((string) $request->query('q', ''));

        $list = DB::table('students')
            ->join('classes', 'classes.id', '=', 'students.class_id')
            ->join('schools', 'schools.id', '=', 'students.school_id')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('students.first_name', 'ilike', "%$q%")
                    ->orWhere('students.last_name', 'ilike', "%$q%");
                });
            })
            ->selectRaw('students.id, students.first_name, students.last_name,
                classes.name as class_name, schools.name as school_name,
                (select count(*) from grades g where g.student_id = students.id) as grade_count,
                (select count(*) from absences a where a.student_id = students.id) as absence_count')
            ->orderBy('students.last_name')->orderBy('students.first_name')
            ->simplePaginate(20)->withQueryString();

        return view('admin.students', compact('classes', 'list', 'q'));
    }
    public function destroyStudent(int $student)
    {
        $s = DB::table('students')->where('id', $student)->first();
        abort_unless($s, 404);

        DB::transaction(function () use ($s) {
            DB::table('absences')->where('student_id', $s->id)->delete();
            DB::table('grades')->where('student_id', $s->id)->delete();
            DB::table('students')->where('id', $s->id)->delete();
            if ($s->user_id) {
                DB::table('users')->where('id', $s->user_id)->delete();
            }
        });

        return back()->with('status', 'Student deleted.');
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8',
            'class_id'   => 'required|exists:classes,id',
        ]);

        $class = DB::table('classes')->where('id', $data['class_id'])->first();

        DB::transaction(function () use ($data, $class) {
            $user = User::create([
                'email'     => $data['email'],
                'password'  => $data['password'],
                'role_id'   => Role::where('name', 'student')->value('id'),
                'school_id' => $class->school_id,
            ]);

            Student::create([
                'user_id'    => $user->id,
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'class_id'   => $class->id,
                'school_id'  => $class->school_id,
            ]);
        });

        return back()->with('status', 'Student account created.');
    }

    // ---------- Subjects ----------
    public function subjects()
    {
        $schools = DB::table('schools')->orderBy('name')->get();
        $subjects = DB::table('subjects')
            ->join('schools', 'schools.id', '=', 'subjects.school_id')
            ->orderBy('schools.name')->orderBy('subjects.name')
            ->get(['subjects.name', 'schools.name as school_name']);

        return view('admin.subjects', compact('schools', 'subjects'));
    }

    public function storeSubject(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'school_id' => 'required|exists:schools,id',
        ]);

        $exists = DB::table('subjects')
            ->where('school_id', $data['school_id'])->where('name', $data['name'])->exists();
        if ($exists) {
            return back()->withErrors(['name' => 'This school already has that subject.'])->withInput();
        }

        DB::table('subjects')->insert($data);
        return back()->with('status', 'Subject created.');
    }
    public function timetable(Request $request)
    {
        $classes = DB::table('classes')
            ->join('schools', 'schools.id', '=', 'classes.school_id')
            ->orderBy('schools.name')->orderBy('classes.name')
            ->get(['classes.id', 'classes.name', 'classes.school_id', 'schools.name as school_name']);

        $class = $request->filled('class_id')
            ? DB::table('classes')->where('id', $request->class_id)->first()
            : null;

        $lessons = collect(); $subjects = collect(); $teachers = collect();
        if ($class) {
            $lessons = DB::table('lessons')
                ->join('subjects', 'subjects.id', '=', 'lessons.subject_id')
                ->join('teachers', 'teachers.id', '=', 'lessons.teacher_id')
                ->where('lessons.class_id', $class->id)
                ->orderBy('lessons.weekday')->orderBy('lessons.lesson_no')
                ->get(['lessons.id', 'lessons.weekday', 'lessons.lesson_no',
                       'subjects.name as subject', 'teachers.first_name', 'teachers.last_name']);

            $subjects = DB::table('subjects')->where('school_id', $class->school_id)->orderBy('name')->get();
            $teachers = DB::table('teachers')->where('school_id', $class->school_id)
                ->orderBy('last_name')->orderBy('first_name')->get();
        }

        return view('admin.timetable', compact('classes', 'class', 'lessons', 'subjects', 'teachers'));
    }

    public function storeLesson(Request $request)
    {
        $data = $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'weekday'    => 'required|integer|between:1,5',
            'lesson_no'  => 'required|integer|between:1,10',
        ]);

        $class = DB::table('classes')->where('id', $data['class_id'])->first();
        $sameSchool = DB::table('subjects')->where('id', $data['subject_id'])->where('school_id', $class->school_id)->exists()
            && DB::table('teachers')->where('id', $data['teacher_id'])->where('school_id', $class->school_id)->exists();
        abort_unless($sameSchool, 422, 'Subject and teacher must belong to the class\'s school.');

        try {
            DB::table('lessons')->insert($data + ['school_id' => $class->school_id]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') { // unique violation
                return back()->withErrors(['lesson_no' => 'Clash: that class or that teacher already has a lesson in this slot.'])->withInput();
            }
            throw $e;
        }

        return back()->with('status', 'Lesson added.');
    }

    public function destroyLesson(int $lesson)
    {
        if (DB::table('absences')->where('lesson_id', $lesson)->exists()) {
            return back()->withErrors(['lesson' => 'This lesson has absence records and cannot be deleted.']);
        }
        DB::table('lessons')->where('id', $lesson)->delete();
        return back()->with('status', 'Lesson removed.');
    }
}