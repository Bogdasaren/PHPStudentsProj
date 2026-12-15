<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Пользователи и студенты</title></head>
<body>
<nav><a href="{{ route('users.index') }}">Пользователи</a> | <a href="{{ route('students.index') }}">Студенты</a></nav>
@if (session('status'))
    <p>{{ session('status') }}</p>
@endif
@if ($errors->any())
    <ul>
    @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
    </ul>
@endif
@yield('content')
</body>
</html>