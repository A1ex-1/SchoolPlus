<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function show()
    {
        $classes = DB::table('classes')
            ->join('schools', 'schools.id', '=', 'classes.school_id')
            ->orderBy('schools.name')->orderBy('classes.name')
            ->get(['classes.id', 'classes.name as class_name', 'schools.name as school_name']);

        return view('register', compact('classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|confirmed',
            'class_id'   => 'required|exists:classes,id',
        ]);

        $user = DB::transaction(function () use ($data) {
            $class = SchoolClass::findOrFail($data['class_id']);

            $user = User::create([
                'email'     => $data['email'],
                'password'  => $data['password'], // hashed by the model cast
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

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}