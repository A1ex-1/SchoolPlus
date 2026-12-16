@extends('layout')
@section('content')
<div class="card">
  <h2>Admin dashboard</h2>
  @if(session('status'))<p style="color:green">{{ session('status') }}</p>@endif
  @if($errors->any())
    <ul class="error">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  @endif
</div>

<div class="card">
  <h3>Schools</h3>
  <table>
    <tr><th>ID</th><th>Name</th><th>Classes</th></tr>
    @foreach($schools as $s)
      <tr><td>{{ $s->id }}</td><td>{{ $s->name }}</td><td>{{ $s->class_count }}</td></tr>
    @endforeach
  </table>
  <br>
  <form method="POST" action="{{ route('admin.schools.store') }}">
    @csrf
    <input type="text" name="name" placeholder="New school name" required>
    <button>Add school</button>
  </form>
</div>

<div class="card">
  <p>
    <a href="{{ route('admin.classes') }}" class="a">Classes</a> ·
    <a href="{{ route('admin.subjects') }}" class="a">Subjects</a> ·
    <a href="{{ route('admin.teachers.create') }}" class="a">Create teacher</a> ·
    <a href="{{ route('admin.students') }}" class="a">Create student</a> ·
    <a href="{{ route('admin.timetable') }}" class="a">Timetable</a>
  </p>
</div>
@endsection