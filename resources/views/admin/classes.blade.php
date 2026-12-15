@extends('layout')
@section('content')
<div class="card">
  <h2>Classes</h2>
  <p><a href="{{ route('admin.dashboard') }}">&larr; Back</a></p>
  @if(session('status'))<p style="color:green">{{ session('status') }}</p>@endif
  @if($errors->any())
    <ul class="error">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  @endif

  <form method="POST" action="{{ route('admin.classes.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Class name, e.g. 7.A" value="{{ old('name') }}" required>
    <select name="school_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select school</option>
      @foreach($schools as $s)
        <option value="{{ $s->id }}" @selected(old('school_id') == $s->id)>{{ $s->name }}</option>
      @endforeach
    </select>
    <button>Add class</button>
  </form>
</div>

<div class="card">
  <table>
    <tr><th>School</th><th>Class</th></tr>
    @foreach($classes as $c)
      <tr><td>{{ $c->school_name }}</td><td>{{ $c->name }}</td></tr>
    @endforeach
  </table>
</div>
@endsection