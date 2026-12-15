@extends('layout')
@section('content')
<h1>{{ $record->name }}</h1>
<p>Email: {{ $record->email }}</p>
<a href="{{ route('users.edit', $record) }}">Редактировать</a>
<form method="post" action="{{ route('users.destroy', $record) }}">
    @csrf
    @method('DELETE')
    <button>Удалить</button>
</form>
@endsection