@extends('layout')
@section('content')
<h1>{{ $record ? 'Редактирование' : 'Создание' }} пользователя</h1>
<form method="post" action="{{ $record ? route('users.update', $record) : route('users.store') }}">
    @csrf
    @if ($record)
        @method('PUT')
    @endif
    <p><label>Имя <input name="name" type="text" value="{{ old('name', $record->name ?? '') }}" required></label></p>
    <p><label>Email <input name="email" type="email" value="{{ old('email', $record->email ?? '') }}" required></label></p>
    <p><label>Пароль <input type="password" name="password" @required(!$record)></label></p>
    <button>Сохранить</button>
</form>
@endsection