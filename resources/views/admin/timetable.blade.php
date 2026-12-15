@extends('layout')
@section('content')
@php $days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday']; @endphp

<div class="card">
  <h2>Timetable</h2>
  <p><a href="{{ route('admin.dashboard') }}">&larr; Back</a></p>
  @if(session('status'))<p style="color:green">{{ session('status') }}</p>@endif
  @if($errors->any())<ul class="error">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif

  <form method="GET" action="{{ route('admin.timetable') }}">
    <select name="class_id" onchange="this.form.submit()" style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select a class</option>
      @foreach($classes as $c)
        <option value="{{ $c->id }}" @selected($class && $class->id == $c->id)>{{ $c->school_name }} - {{ $c->name }}</option>
      @endforeach
    </select>
  </form>
</div>

@if($class)
<div class="card">
  <h3>Add lesson</h3>
  <form method="POST" action="{{ route('admin.lessons.store') }}">
    @csrf
    <input type="hidden" name="class_id" value="{{ $class->id }}">
    <select name="weekday" required style="padding:8px;width:100%;margin-bottom:10px;">
      @foreach($days as $n => $d)<option value="{{ $n }}">{{ $d }}</option>@endforeach
    </select>
    <input type="number" name="lesson_no" min="1" max="10" placeholder="Lesson number (1-10)" required>
    <select name="subject_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Subject</option>
      @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
    </select>
    <select name="teacher_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Teacher</option>
      @foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->last_name }} {{ $t->first_name }}</option>@endforeach
    </select>
    <button>Add lesson</button>
  </form>
</div>

<div class="card">
  <h3>Lessons for class {{ $class->name }}</h3>
  <table>
    <tr><th>Day</th><th>#</th><th>Subject</th><th>Teacher</th><th></th></tr>
    @forelse($lessons as $l)
      <tr>
        <td>{{ $days[$l->weekday] }}</td><td>{{ $l->lesson_no }}</td>
        <td>{{ $l->subject }}</td><td>{{ $l->first_name }} {{ $l->last_name }}</td>
        <td>
          <form method="POST" action="{{ route('admin.lessons.destroy', $l->id) }}">
            @csrf @method('DELETE')
            <button>Remove</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5">No lessons yet.</td></tr>
    @endforelse
  </table>
</div>
@endif
@endsection