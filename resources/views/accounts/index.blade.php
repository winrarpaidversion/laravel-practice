@extends('accounts.layout')

@section('title', $resource === 'students' ? 'Студенты' : 'Пользователи')

@section('content')
    <div class="heading">
        <h1>@yield('title')</h1>
        <a class="button" href="{{ route($resource.'.create') }}">
            {{ $resource === 'students' ? 'Добавить студента' : 'Добавить пользователя' }}
        </a>
    </div>

    @if ($accounts->isEmpty())
        <p>На этой странице нет записей.</p>
    @else
        <div class="table-scroll" tabindex="0" role="region" aria-label="Список учётных записей">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Имя</th>
                        <th scope="col">Эл. почта</th>
                        @if ($resource === 'users')
                            <th scope="col">Роль</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($accounts as $account)
                        <tr>
                            <th scope="row"><a href="{{ route($resource.'.show', $account) }}">{{ $account->name }}</a></th>
                            <td>{{ $account->email }}</td>
                            @if ($resource === 'users')
                                <td>{{ $account->role === 'student' ? 'Студент' : 'Пользователь' }}</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($accounts->hasPages() || ! $accounts->onFirstPage())
        <nav class="pagination" aria-label="Страницы списка">
            @unless ($accounts->onFirstPage())
                <a href="{{ $accounts->previousPageUrl() }}">Назад</a>
            @endunless
            <span>Страница {{ $accounts->currentPage() }}</span>
            @if ($accounts->hasMorePages())
                <a href="{{ $accounts->nextPageUrl() }}">Далее</a>
            @endif
        </nav>
    @endif
@endsection
