<?php
namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = auth()->user()->student()->with('schoolClass')->firstOrFail();

        $recent = Grade::with('subject')
            ->where('student_id', $student->id)
            ->orderByDesc('graded_on')->limit(15)->get();

        $averages = DB::table('grades')
            ->join('subjects', 'subjects.id', '=', 'grades.subject_id')
            ->where('grades.student_id', $student->id)
            ->groupBy('subjects.name')
            ->selectRaw('subjects.name, round(avg(grades.grade), 2) as avg, count(*) as total')
            ->get();

        $absences = $student->absences()->count();

        return view('student.dashboard', compact('student', 'recent', 'averages', 'absences'));
    }
}