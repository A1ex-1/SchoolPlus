<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $teacher = auth()->user()->teacher()->firstOrFail();

        $lessons = Lesson::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('weekday')->orderBy('lesson_no')
            ->get();

        return view('teacher.dashboard', compact('teacher', 'lessons'));
    }

    public function lesson(Lesson $lesson)
    {
        $this->authorizeLesson($lesson);
        $lesson->load(['schoolClass', 'subject']);

        $students = Student::where('class_id', $lesson->class_id)
            ->orderBy('last_name')->orderBy('first_name')->get();

        $absentIds = Absence::where('lesson_id', $lesson->id)
            ->whereDate('absence_date', today())
            ->pluck('student_id')->all();

        $recentGrades = Grade::with('student')
            ->where('subject_id', $lesson->subject_id)
            ->where('teacher_id', $lesson->teacher_id)
            ->whereIn('student_id', $students->pluck('id'))
            ->orderByDesc('graded_on')->orderByDesc('id')
            ->limit(15)->get();

        return view('teacher.lesson', compact('lesson', 'students', 'absentIds', 'recentGrades'));
    }

    public function storeGrade(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($lesson);

        $data = $request->validate([
            'student_id' => 'required|integer',
            'grade'      => 'required|integer|between:1,10',
        ]);

        // The student must belong to this lesson's class
        $student = Student::where('id', $data['student_id'])
            ->where('class_id', $lesson->class_id)->firstOrFail();

        Grade::create([
            'student_id' => $student->id,
            'subject_id' => $lesson->subject_id,
            'teacher_id' => $lesson->teacher_id,
            'grade'      => $data['grade'],
            'graded_on'  => today(),
            'school_id'  => $lesson->school_id,
        ]);

        return back()->with('status', 'Grade saved.');
    }

    public function storeAbsences(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($lesson);

        $request->validate(['absent' => 'array', 'absent.*' => 'integer']);

        $classStudentIds = Student::where('class_id', $lesson->class_id)->pluck('id')->all();
        $absent = array_values(array_intersect($request->input('absent', []), $classStudentIds));

        DB::transaction(function () use ($lesson, $absent) {
            // Replace today's absences for this lesson with the submitted list
            Absence::where('lesson_id', $lesson->id)
                ->whereDate('absence_date', today())->delete();

            foreach ($absent as $studentId) {
                Absence::create([
                    'student_id'   => $studentId,
                    'lesson_id'    => $lesson->id,
                    'absence_date' => today(),
                    'reason'       => 'unexcused',
                    'school_id'    => $lesson->school_id,
                ]);
            }
        });

        return back()->with('status', 'Absences saved.');
    }

    private function authorizeLesson(Lesson $lesson): void
    {
        $teacher = auth()->user()->teacher()->firstOrFail();
        abort_unless($lesson->teacher_id === $teacher->id, 403);
    }
}