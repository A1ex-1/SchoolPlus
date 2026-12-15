@extends('layout')
@section('content')
<div class="card">
  <h2>{{ $lesson->subject->name }}: class {{ $lesson->schoolClass->name }}</h2>
  <p><a href="{{ route('teacher.dashboard') }}">&larr; Back to timetable</a></p>
  @if(session('status'))<p style="color:green">{{ session('status') }}</p>@endif
  @if($errors->any())
    <ul class="error">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  @endif
</div>

<div class="card">
  <h3>Absences today ({{ today()->format('d.m.Y') }})</h3>
  <form method="POST" action="{{ route('teacher.absences.store', $lesson) }}">
    @csrf
    <table>
      <tr><th>Student</th><th>Absent</th></tr>
      @foreach($students as $s)
        <tr>
          <td>{{ $s->fullName() }}</td>
          <td><input type="checkbox" name="absent[]" value="{{ $s->id }}" style="width:auto"
                @checked(in_array($s->id, $absentIds))></td>
        </tr>
      @endforeach
    </table>
    <br><button>Save absences</button>
  </form>
</div>

<div class="card">
  <h3>Add a grade</h3>
  <form method="POST" action="{{ route('teacher.grades.store', $lesson) }}">
    @csrf
    <select name="student_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select student</option>
      @foreach($students as $s)
        <option value="{{ $s->id }}">{{ $s->fullName() }}</option>
      @endforeach
    </select>
    <input type="number" name="grade" min="1" max="10" placeholder="Grade (1-10)" required>
    <button>Save grade</button>
  </form>
</div>

<div class="card">
  <h3>Recently entered grades</h3>
  <table>
    <tr><th>Date</th><th>Student</th><th>Grade</th></tr>
    @foreach($recentGrades as $g)
      <tr><td>{{ $g->graded_on->format('d.m.Y') }}</td><td>{{ $g->student->fullName() }}</td><td>{{ $g->grade }}</td></tr>
    @endforeach
  </table>
</div>
@endsection