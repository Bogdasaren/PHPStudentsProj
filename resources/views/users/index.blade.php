@extends('layout')
@section('content')
<h1>Пользователи</h1>
<a href="{{ route('users.create') }}">Добавить пользователя</a>
<ul>
@forelse ($records as $record)
    <li><a href="{{ route('users.show', $record) }}">{{ $record->name }}</a> — {{ $record->email }}</li>
@empty
    <li>Записей пока нет.</li>
@endforelse
</ul>
{{ $records->links() }}
@endsection