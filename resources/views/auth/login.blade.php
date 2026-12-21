@extends('layouts.app')
@section('title', 'Вход')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h2 class="mb-4">Вход</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Логин</label>
                    <input type="text" name="login" value="{{ old('login') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Войти</button>
            </form>
            <p class="mt-3 text-center">Нет аккаунта? <a href="{{ route('register') }}">Регистрация</a></p>
        </div>
    </div>
@endsection
