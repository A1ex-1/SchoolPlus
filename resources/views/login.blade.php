@extends('layout')
@section('content')
<div class="card" style="max-width:380px;margin:60px auto;">
  <h2>Log in</h2>
  <form method="POST" action="/login">
    @csrf
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Password" required>
    @error('email')<p class="error">{{ $message }}</p>@enderror
    <button>Log in</button>
    <p>No account? <a href="{{ route('register') }}">Create one</a></p>
  </form>
</div>
@endsection