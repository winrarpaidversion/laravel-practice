<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/accounts.css') }}">
</head>
<body>
    <header>
        <nav aria-label="Разделы">
            <a href="{{ route('users.index') }}" @if ($resource === 'users') aria-current="true" @endif>
                Пользователи
            </a>
            <a href="{{ route('students.index') }}" @if ($resource === 'students') aria-current="true" @endif>
                Студенты
            </a>
        </nav>
    </header>

    <main>
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif

        @error('save')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        @error('delete')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        @yield('content')
    </main>
</body>
</html>
