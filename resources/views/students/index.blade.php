@extends('layout')
@section('content')
<h1>Студенты</h1>
<a href="{{ route('students.create') }}">Добавить студента</a>
<ul>
@forelse ($records as $record)
    <li><a href="{{ route('students.show', $record) }}">{{ $record->name }}</a> — {{ $record->email }}</li>
@empty
    <li>Записей пока нет.</li>
@endforelse
</ul>
{{ $records->links() }}
@endsection