@extends('layouts.admin')
@section('title', 'Дашборд')

@section('content')
    <h1 class="mb-4">Статистика платформы</h1>

    <div class="row">
        <div class="col-md-3 mb-3"><div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Пользователи</p>
                    <h2 class="mb-0">{{ $stats['users'] }}</h2>
                </div></div></div>
        <div class="col-md-3 mb-3"><div class="card"><div class="card-body">
                    <p class="text-muted mb-1">На модерации</p>
                    <h2 class="mb-0">{{ $stats['executors_pending'] }}</h2>
                </div></div></div>
        <div class="col-md-3 mb-3"><div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Всего заказов</p>
                    <h2 class="mb-0">{{ $stats['orders_total'] }}</h2>
                </div></div></div>
        <div class="col-md-3 mb-3"><div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Завершено</p>
                    <h2 class="mb-0">{{ $stats['orders_completed'] }}</h2>
                </div></div></div>
        <div class="col-md-3 mb-3"><div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Открытых обращений</p>
                    <h2 class="mb-0">{{ $stats['appeals_open'] }}</h2>
                </div></div></div>
        <div class="col-md-3 mb-3"><div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Отзывов всего</p>
                    <h2 class="mb-0">{{ $stats['reviews_total'] }}</h2>
                </div></div></div>
    </div>
@endsection
