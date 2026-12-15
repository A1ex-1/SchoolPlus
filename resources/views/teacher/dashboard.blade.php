@extends('layout')
@section('content')
@php $days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday']; @endphp

<div class="card">
  <h2>{{ $teacher->fullName() }}</h2>
  <p>Your timetable. Click a lesson to enter grades and mark absences.</p>
</div>

<div class="card">
  <table>
    <tr><th>Day</th><th>Lesson</th><th>Class</th><th>Subject</th><th></th></tr>
    @forelse($lessons as $l)
      <tr>
        <td>{{ $days[$l->weekday] }}</td>
        <td>{{ $l->lesson_no }}</td>
        <td>{{ $l->schoolClass->name }}</td>
        <td>{{ $l->subject->name }}</td>
        <td><a href="{{ route('teacher.lesson', $l) }}">Open</a></td>
      </tr>
    @empty
      <tr><td colspan="5">No lessons assigned.</td></tr>
    @endforelse
  </table>
</div>
@endsection