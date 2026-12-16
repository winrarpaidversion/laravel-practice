@extends('accounts.layout')

@section('title', 'Учётная запись')

@section('content')
    <p><a href="{{ route($resource.'.index') }}">К списку</a></p>
    <h1>{{ $account->name }}</h1>

    <dl>
        <dt>Эл. почта</dt>
        <dd>{{ $account->email }}</dd>
        <dt>Роль</dt>
        <dd>{{ $account->role === 'student' ? 'Студент' : 'Пользователь' }}</dd>
    </dl>

    <div class="actions">
        <a class="button" href="{{ route($resource.'.edit', $account) }}">Редактировать</a>
        <form method="POST" action="{{ route($resource.'.destroy', $account) }}">
            @csrf
            @method('DELETE')
            <button class="danger" type="submit">Удалить</button>
        </form>
    </div>
@endsection
