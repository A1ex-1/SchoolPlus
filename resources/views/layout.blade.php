<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="/css/style.css">
  <title>SchoolPlus</title>
</head>
<body>
<header>
  <strong>SchoolPlus</strong>
  @auth
    <form method="POST" action="{{ route('logout') }}">@csrf
      <span>{{ auth()->user()->email }} ({{ auth()->user()->roleName() }})</span>
      <button>Log out</button>
    </form>
  @endauth
</header>
<main>@yield('content')</main>
</body>
</html>