@extends('layout')
@section('content')
<div class="card">
  <h2>{{ $student->fullName() }}</h2>
  <p>Class {{ $student->schoolClass->name }} · Total absences: {{ $absences }}</p>
</div>

<div class="card">
  <h3>Averages by subject</h3>
  <table>
    <tr><th>Subject</th><th>Average</th><th>Grades</th></tr>
    @foreach($averages as $a)
      <tr><td>{{ $a->name }}</td><td>{{ $a->avg }}</td><td>{{ $a->total }}</td></tr>
    @endforeach
  </table>
</div>

<div class="card">
  <h3>Recent grades</h3>
  <table>
    <tr><th>Date</th><th>Subject</th><th>Grade</th></tr>
    @foreach($recent as $g)
      <tr><td>{{ $g->graded_on->format('d.m.Y') }}</td><td>{{ $g->subject->name }}</td><td>{{ $g->grade }}</td></tr>
    @endforeach
  </table>
</div>
@endsection