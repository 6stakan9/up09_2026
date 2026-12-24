<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админка — @yield('title', 'МастерДом')</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/masterdom.css') }}">
</head>
<body class="admin-page d-flex flex-column min-vh-100">

<div class="d-flex flex-grow-1">
    <aside class="admin-sidebar p-3" style="width: 240px;">
        <h5 class="mb-4">МастерДом Admin</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Дашборд</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Категории</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.subcategories.index') }}">Подкатегории</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.moderation.index') }}">Модерация исполнителей</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Пользователи</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Заказы</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.appeals.index') }}">Обращения</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.reviews.index') }}">Отзывы</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.stats.index') }}">Статистика</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100">Выйти</button>
        </form>
    </aside>

    <main class="admin-main p-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script type="module" src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
