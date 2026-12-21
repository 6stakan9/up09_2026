@extends('layouts.app')
@section('title', 'Кабинет заказчика')

@section('content')
    <h1 class="mb-4">Кабинет заказчика</h1>
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><a class="nav-link active" href="{{ route('customer.dashboard') }}">Дашборд</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('customer.orders.index') }}">Мои заявки</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('customer.orders.create') }}">Создать заявку</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('customer.profile.edit') }}">Профиль</a></li>
    </ul>
    @include('partials.customer-tabs')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Всего заявок</p>
                    <h2 class="mb-0">{{ $stats['total'] }}</h2>
                </div></div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Открытых</p>
                    <h2 class="mb-0">{{ $stats['open'] }}</h2>
                </div></div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">В работе</p>
                    <h2 class="mb-0">{{ $stats['in_progress'] }}</h2>
                </div></div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Завершено</p>
                    <h2 class="mb-0">{{ $stats['completed'] }}</h2>
                </div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Последние заявки</h3>
        <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">Создать заявку</a>
    </div>

    @if($orders->isEmpty())
        <p class="text-muted">Заявок пока нет.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Бюджет</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->title }}</td>
                        <td>{{ $order->category->name }}</td>
                        <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at->format('d.m.Y') }}</td>
                        <td>{{ number_format($order->budget_min, 0, ',', ' ') }} – {{ number_format($order->budget_max, 0, ',', ' ') }} ₽</td>
                        <td>
                            <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
