@extends('layout')
@section('content')
<h1>{{ $profile->full_name }}</h1>
<p>Email: {{ $record->email }}</p>
<p>Группа: {{ $profile->group->name }}</p>
<p>Телефон: {{ $profile->phone }}</p>
<p>Дата рождения: {{ $profile->birth_date?->format('d.m.Y') }}</p>
<p>Активен: {{ $profile->is_active ? 'Да' : 'Нет' }}</p>
<a href="{{ route('students.edit', $record) }}">Редактировать</a>
<form method="post" action="{{ route('students.destroy', $record) }}">
    @csrf
    @method('DELETE')
    <button>Удалить</button>
</form>
@endsection