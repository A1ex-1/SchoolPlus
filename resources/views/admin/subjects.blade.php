@extends('layout')
@section('content')
<div class="card" style="max-width:520px;">
  <h2>Subjects</h2>
  <p><a href="{{ route('admin.dashboard') }}">&larr; Back</a></p>
  @if(session('status'))<p style="color:green">{{ session('status') }}</p>@endif
  @if($errors->any())<ul class="error">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif

  <form method="POST" action="{{ route('admin.subjects.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Subject name" value="{{ old('name') }}" required>
    <select name="school_id" required style="padding:8px;width:100%;margin-bottom:10px;">
      <option value="">Select school</option>
      @foreach($schools as $s)
        <option value="{{ $s->id }}" @selected(old('school_id') == $s->id)>{{ $s->name }}</option>
      @endforeach
    </select>
    <button>Add subject</button>
  </form>
</div>

<div class="card">
  <table>
    <tr><th>School</th><th>Subject</th></tr>
    @foreach($subjects as $s)
      <tr><td>{{ $s->school_name }}</td><td>{{ $s->name }}</td></tr>
    @endforeach
  </table>
</div>
@endsection