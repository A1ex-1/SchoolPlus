@extends('layout')
@section('content')
@php $days = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri']; @endphp

<div class="card">
  <h2>Timetable: class {{ $student->schoolClass->name }}</h2>
  <table>
    <tr>
      <th>#</th>
      @foreach($days as $d)<th>{{ $d }}</th>@endforeach
    </tr>
    @forelse($grid as $no => $row)
      <tr>
        <td>{{ $no }}</td>
        @foreach($days as $num => $d)
          @php $l = $row[$num] ?? null; @endphp
          <td>
            @if($l)
              {{ $l->subject->name }}<br><small>{{ $l->teacher->fullName() }}</small>
            @endif
          </td>
        @endforeach
      </tr>
    @empty
      <tr><td colspan="6">No lessons scheduled for this class.</td></tr>
    @endforelse
  </table>
</div>
@endsection