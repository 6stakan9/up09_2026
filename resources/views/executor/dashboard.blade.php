@extends('layouts.app')
@section('title', 'Кабинет исполнителя')

@section('content')
    <h1 class="mb-4">Кабинет исполнителя</h1>
    @include('partials.executor-tabs')

    @if(auth()->user()->moderation_status !== 'approved')
        <div class="alert alert-warning">
            Статус модерации: <strong>{{ auth()->user()->moderation_status }}</strong>.
            @if(auth()->user()->moderation_status === 'rejected')
                <br>Причина: {{ auth()->user()->moderation_comment }}
            @endif
            <a href="{{ route('executor.profile.edit') }}" class="alert-link">Перейти в профиль</a>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Доступных заявок</p>
                    <h2 class="mb-0">{{ $availableCount }}</h2>
                </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Моих предложений</p>
                    <h2 class="mb-0">{{ $proposalsCount }}</h2>
                </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card"><div class="card-body">
                    <p class="text-muted mb-1">Мои заказы</p>
                    <h2 class="mb-0">{{ $myOrders->count() }}</h2>
                </div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <h3 class="mb-0">Последние мои заказы</h3>
        <a href="{{ route('executor.orders.my') }}" class="btn btn-outline-primary">Все мои заказы</a>
    </div>

    @forelse($myOrders as $order)
        <div class="card mb-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">{{ $order->title }}</h5>
                    <p class="text-muted small mb-0">{{ $order->category->name }} / {{ $order->subcategory->name }}</p>
                </div>
                <a href="{{ route('executor.orders.show_my', $order) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Заказов пока нет.</p>
    @endforelse
@endsection
