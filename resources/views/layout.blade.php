<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Учёт студентов</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="{{ route('students.index') }}"><span class="brand-mark">У</span> Учёт студентов</a>
        <nav aria-label="Главная навигация">
            <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Студенты</a>
            <a class="{{ request()->routeIs('groups.*') ? 'active' : '' }}" href="{{ route('groups.index') }}">Группы</a>
        </nav>
    </div>
</header>
<main class="container">
    @if (session('status')) <div class="notice success" role="status">{{ session('status') }}</div> @endif
    @if ($errors->any())
        <div class="notice error" role="alert">
            <strong>Проверьте данные:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
<footer class="container footer">Учебный проект на Laravel · Группы и студенты</footer>
</body>
</html>
