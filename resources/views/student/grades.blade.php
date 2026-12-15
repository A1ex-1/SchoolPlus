@extends('layout')
@section('content')
<div class="card"><h2>My grades</h2></div>

@forelse($grades as $subject => $list)
  <div class="card">
    <h3>{{ $subject }} (average {{ round($list->avg('grade'), 2) }})</h3>
    <table>
      <tr><th>Date</th><th>Grade</th><th>Teacher</th></tr>
      @foreach($list as $g)
        <tr>
          <td>{{ $g->graded_on->format('d.m.Y') }}</td>
          <td>{{ $g->grade }}</td>
          <td>{{ $g->teacher->fullName() }}</td>
        </tr>
      @endforeach
    </table>
  </div>
@empty
  <div class="card">No grades yet.</div>
@endforelse
@endsection