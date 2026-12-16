@extends('accounts.layout')

@section('title', $account ? 'Редактирование записи' : 'Новая учётная запись')

@section('content')
    @php
        $name = old('name', $account?->name);
        $email = old('email', $account?->email);
    @endphp

    <p><a href="{{ route($resource.'.index') }}">К списку</a></p>
    <h1>@yield('title')</h1>

    <form class="account-form" method="POST"
        action="{{ $account ? route($resource.'.update', $account) : route($resource.'.store') }}">
        @csrf
        @if ($account)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Имя</label>
            <input id="name" name="name" value="{{ is_string($name) ? $name : '' }}"
                autocomplete="name" maxlength="255" required
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p class="error" id="name-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">Эл. почта</label>
            <input id="email" name="email" type="email" value="{{ is_string($email) ? $email : '' }}"
                autocomplete="email" maxlength="255" required
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">{{ $account ? 'Новый пароль' : 'Пароль' }}</label>
            <p class="hint" id="password-hint">
                Минимум 8 символов. @if ($account) Оставьте пустым, чтобы сохранить текущий пароль. @endif
            </p>
            <input id="password" name="password" type="password" autocomplete="new-password"
                minlength="8" maxlength="72" @unless ($account) required @endunless
                aria-describedby="password-hint @error('password') password-error @enderror"
                @error('password') aria-invalid="true" @enderror>
            @error('password')
                <p class="error" id="password-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Подтверждение пароля</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                autocomplete="new-password" minlength="8" maxlength="72" @unless ($account) required @endunless>
        </div>

        <button type="submit">Сохранить</button>
    </form>
@endsection
