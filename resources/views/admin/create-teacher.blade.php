@extends('layout')
@section('content')
<div class="card" style="max-width:420px;margin:40px auto;">
  <h2>Create teacher account</h2>
  <form method="POST" action="/admin/teachers">
    @csrf
    <input type="text" name="first_name" placeholder="First name" value="{{ old('first_name') }}" required>
    <input type="text" name="last_name" placeholder="Last name" value="{{ old('last_name') }}" required>
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Temporary password (min 8)" required>

    <select name="school_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select school</option>
      @foreach($schools as $s)
        <option value="{{ $s->id }}" @selected(old('school_id') == $s->id)>{{ $s->name }}</option>
      @endforeach
    </select>

    @if($errors->any())
      <ul class="error">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    @endif

    <button>Create teacher</button>
  </form>
</div>
@endsection