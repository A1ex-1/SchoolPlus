<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SchoolPlus</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header>
  <strong>SchoolPlus</strong>

  @auth
    @if(auth()->user()->roleName() === 'student')
      <nav>
        <a href="{{ route('student.dashboard') }}">Dashboard</a>
        <a href="{{ route('student.grades') }}">Grades</a>
        <a href="{{ route('student.timetable') }}">Timetable</a>
        <a href="{{ route('student.absences') }}">Absences</a>
      </nav>
    @elseif(auth()->user()->roleName() === 'teacher')
      <nav>
        <a href="{{ route('teacher.dashboard') }}">Timetable</a>
      </nav>
    @elseif(auth()->user()->roleName() === 'admin')
      <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.teachers.create') }}">Create teacher</a>
      </nav>
    @endif

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <span>{{ auth()->user()->email }} ({{ auth()->user()->roleName() }})</span>
      <button>Log out</button>
    </form>
  @endauth
</header>

<main>@yield('content')</main>
</body>
</html>