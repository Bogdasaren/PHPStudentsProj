@extends('layout')
@section('content')
<h1>{{ $record ? 'Редактирование' : 'Создание' }} студента</h1>
<form method="post" action="{{ $record ? route('students.update', $record) : route('students.store') }}">
    @csrf
    @if ($record)
        @method('PUT')
    @endif
    <p><label>Имя <input name="first_name" type="text" value="{{ old('first_name', $profile->first_name ?? '') }}" required></label></p>
    <p><label>Фамилия <input name="last_name" type="text" value="{{ old('last_name', $profile->last_name ?? '') }}" required></label></p>
    <p><label>Телефон <input name="phone" type="tel" value="{{ old('phone', $profile->phone ?? '') }}"></label></p>
    <p><label>Дата рождения <input name="birth_date" type="date" value="{{ old('birth_date', ($profile->birth_date ?? null)?->format('Y-m-d')) }}"></label></p>
    <p><label>Email <input name="email" type="email" value="{{ old('email', $record->email ?? '') }}" required></label></p>
    <p><label>Пароль <input type="password" name="password" @required(!$record)></label></p>
    <p><label>Группа <select name="group_id" required>
        <option value="">Выберите группу</option>
        @foreach ($groups as $group)
            <option value="{{ $group->id }}" @selected(old('group_id', $profile->group_id ?? null) == $group->id)>{{ $group->name }}</option>
        @endforeach
    </select></label></p>
    <input type="hidden" name="is_active" value="0">
    <p><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $profile->is_active ?? true))> Активен</label></p>
    <button>Сохранить</button>
</form>
@endsection