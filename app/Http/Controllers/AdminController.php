<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $schools = DB::table('schools')
            ->leftJoin('classes', 'classes.school_id', '=', 'schools.id')
            ->groupBy('schools.id', 'schools.name')
            ->orderBy('schools.name')
            ->selectRaw('schools.id, schools.name, count(classes.id) as class_count')
            ->get();

        return view('admin.dashboard', compact('schools'));
    }

    public function storeSchool(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:150|unique:schools,name']);
        DB::table('schools')->insert(['name' => $data['name']]);

        return back()->with('status', 'School created.');
    }

    public function classes()
    {
        $classes = DB::table('classes')
            ->join('schools', 'schools.id', '=', 'classes.school_id')
            ->orderBy('schools.name')->orderBy('classes.name')
            ->get(['classes.id', 'classes.name', 'schools.name as school_name']);
        $schools = DB::table('schools')->orderBy('name')->get();

        return view('admin.classes', compact('classes', 'schools'));
    }

    public function storeClass(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:10',
            'school_id' => 'required|exists:schools,id',
        ]);

        $exists = DB::table('classes')
            ->where('school_id', $data['school_id'])->where('name', $data['name'])->exists();
        if ($exists) {
            return back()->withErrors(['name' => 'This school already has a class with that name.'])->withInput();
        }

        DB::table('classes')->insert($data);

        return back()->with('status', 'Class created.');
    }

    public function createTeacher()
    {
        $schools = DB::table('schools')->orderBy('name')->get();
        return view('admin.create-teacher', compact('schools'));
    }

    public function storeTeacher(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8',
            'school_id'  => 'required|exists:schools,id',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'email'     => $data['email'],
                'password'  => $data['password'],
                'role_id'   => Role::where('name', 'teacher')->value('id'),
                'school_id' => $data['school_id'],
            ]);

            Teacher::create([
                'user_id'    => $user->id,
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'school_id'  => $data['school_id'],
            ]);
        });

        return redirect()->route('admin.dashboard')->with('status', 'Teacher account created.');
    }
}