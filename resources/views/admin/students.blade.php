@extends('layout')
@section('content')
<div class="card" style="max-width:520px;">
  <h2>Create student</h2>
  <p><a href="{{ route('admin.dashboard') }}">&larr; Back</a></p>
  @if(session('status'))<p style="color:green">{{ session('status') }}</p>@endif
  @if($errors->any())<ul class="error">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif

  <form method="POST" action="{{ route('admin.students.store') }}">
    @csrf
    <input type="text" name="first_name" placeholder="First name" value="{{ old('first_name') }}" required>
    <input type="text" name="last_name" placeholder="Last name" value="{{ old('last_name') }}" required>
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Temporary password (min 8)" required>
    <select name="class_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select school and class</option>
      @foreach($classes as $c)
        <option value="{{ $c->id }}" @selected(old('class_id') == $c->id)>{{ $c->school_name }} - {{ $c->name }}</option>
      @endforeach
    </select>
    <button>Create student</button>
  </form>
</div>

<div class="card">
  <h3>Latest students</h3>
  <table>
    <tr><th>Name</th><th>Class</th><th>School</th></tr>
    @foreach($latest as $s)
      <tr><td>{{ $s->first_name }} {{ $s->last_name }}</td><td>{{ $s->class_name }}</td><td>{{ $s->school_name }}</td></tr>
    @endforeach
  </table>
</div>
@endsection