@extends('layout')
@section('content')
<div class="card">
  <h2>My absences ({{ $absences->count() }})</h2>
  <table>
    <tr><th>Date</th><th>Subject</th><th>Lesson</th><th>Reason</th></tr>
    @forelse($absences as $a)
      <tr>
        <td>{{ $a->absence_date->format('d.m.Y') }}</td>
        <td>{{ $a->lesson->subject->name }}</td>
        <td>{{ $a->lesson->lesson_no }}</td>
        <td>{{ ucfirst($a->reason) }}</td>
      </tr>
    @empty
      <tr><td colspan="4">No absences. 🎉</td></tr>
    @endforelse
  </table>
</div>
@endsection