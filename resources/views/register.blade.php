@extends('layout')
@section('content')
<div class="card" style="max-width:420px;margin:40px auto;">
  <h2>Create student account</h2>
  <form method="POST" action="/register">
    @csrf
    <input type="text" name="first_name" placeholder="First name" value="{{ old('first_name') }}" required>
    <input type="text" name="last_name" placeholder="Last name" value="{{ old('last_name') }}" required>
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Password (min 8 characters)" required>
    <input type="password" name="password_confirmation" placeholder="Repeat password" required>

    <select name="class_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select your school and class</option>
      @foreach($classes as $c)
        <option value="{{ $c->id }}" @selected(old('class_id') == $c->id)>
          {{ $c->school_name }} - {{ $c->class_name }}
        </option>
      @endforeach
    </select>

    @if($errors->any())
      <ul class="error">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    @endif

    <button>Register</button>
  </form>
  <p>Already have an account? <a href="{{ route('login') }}">Log in</a></p>
</div>
@endsection