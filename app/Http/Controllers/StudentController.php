<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Grade;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    private function currentStudent()
    {
        return auth()->user()->student()->with('schoolClass')->firstOrFail();
    }

    public function dashboard()
    {
        $student = $this->currentStudent();

        $recent = Grade::with('subject')
            ->where('student_id', $student->id)
            ->orderByDesc('graded_on')->orderByDesc('id')->limit(15)->get();

        // Raw query: global scopes don't apply here, so filter by school explicitly
        $averages = DB::table('grades')
            ->join('subjects', 'subjects.id', '=', 'grades.subject_id')
            ->where('grades.student_id', $student->id)
            ->where('grades.school_id', $student->school_id)
            ->groupBy('subjects.name')
            ->selectRaw('subjects.name, round(avg(grades.grade), 2) as avg, count(*) as total')
            ->get();

        $absences = $student->absences()->count();

        return view('student.dashboard', compact('student', 'recent', 'averages', 'absences'));
    }

    public function grades()
    {
        $student = $this->currentStudent();

        $grades = Grade::with(['subject', 'teacher'])
            ->where('student_id', $student->id)
            ->orderByDesc('graded_on')->orderByDesc('id')
            ->get()
            ->groupBy(fn ($g) => $g->subject->name);

        return view('student.grades', compact('student', 'grades'));
    }

    public function timetable()
    {
        $student = $this->currentStudent();

        $lessons = Lesson::with(['subject', 'teacher'])
            ->where('class_id', $student->class_id)->get();

        $grid = [];
        foreach ($lessons as $l) {
            $grid[$l->lesson_no][$l->weekday] = $l;
        }
        ksort($grid);

        return view('student.timetable', compact('student', 'grid'));
    }

    public function absences()
    {
        $student = $this->currentStudent();

        $absences = Absence::with('lesson.subject')
            ->where('student_id', $student->id)
            ->orderByDesc('absence_date')->get();

        return view('student.absences', compact('student', 'absences'));
    }
}