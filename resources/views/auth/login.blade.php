@extends('layouts.app')
@section('title', 'Вход')

@section('content')
    <div class="auth-page auth-page-login">
        <div class="auth-layout auth-layout-login">
            <section class="auth-form-panel">
                <div class="auth-eyebrow">
                    <span>АККАУНТ / 01</span>
                    <span>МАСТЕРДОМ</span>
                </div>

                <div class="auth-form-heading">
                    <span class="auth-kicker">РАДЫ ВАС ВИДЕТЬ</span>
                    <h1>С ВОЗВРАЩЕНИЕМ<span>.</span></h1>
                    <p>Войдите в аккаунт, чтобы продолжить работу с заказами и специалистами.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf

                    <div class="auth-field">
                        <label for="login">ЛОГИН</label>
                        <input
                            id="login"
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            class="form-control"
                            autocomplete="username"
                            placeholder="Введите ваш логин"
                            required
                            autofocus
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">ПАРОЛЬ</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            autocomplete="current-password"
                            placeholder="Введите пароль"
                            required
                        >
                    </div>

                    <button type="submit" class="auth-submit">
                        <span>ВОЙТИ В АККАУНТ</span>
                        <span class="auth-submit-arrow">↗</span>
                    </button>
                </form>

                <div class="auth-switch">
                    <span>Впервые на платформе?</span>
                    <a href="{{ route('register') }}">Создать аккаунт <span>↗</span></a>
                </div>

                <div class="auth-panel-index">MD / ACCOUNT ACCESS</div>
            </section>

            <aside class="auth-aside auth-aside-login">
                <div class="auth-aside-topline">
                    <span>МД / 01</span>
                    <span>ВАШ ПРОЕКТ ПРОДОЛЖАЕТСЯ</span>
                </div>

                <div class="auth-aside-copy">
                    <span class="auth-aside-kicker">ОДИН АККАУНТ — ВСЕ ВОЗМОЖНОСТИ</span>
                    <h2>ВАШИ<br>ПЛАНЫ.<br><span>НАШ СЕРВИС.</span></h2>
                    <p>Управляйте заявками, общайтесь с исполнителями и следите за ходом работ в одном месте.</p>
                </div>

                <div class="auth-aside-bottom">
                    <span>НАЙТИ. ДОГОВОРИТЬСЯ. СДЕЛАТЬ.</span>
                    <span>↗</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
