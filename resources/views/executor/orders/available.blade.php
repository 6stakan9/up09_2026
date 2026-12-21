@extends('layouts.app')
@section('title', 'Доступные заявки')

@section('content')
    <h1 class="mb-4">Доступные заявки</h1>

    @include('partials.executor-tabs')

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Категория</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" name="city" value="{{ request('city') }}" class="form-control" placeholder="Город">
        </div>
        <div class="col-md-2">
            <input type="number" name="budget_min" value="{{ request('budget_min') }}" class="form-control" placeholder="Бюджет от" min="0">
        </div>
        <div class="col-md-2">
            <input type="number" name="budget_max" value="{{ request('budget_max') }}" class="form-control" placeholder="Бюджет до" min="0">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Фильтр</button>
        </div>
    </form>

    @forelse($orders as $order)
        <div class="card mb-2">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5>{{ $order->title }}</h5>
                    @include('partials.status-badge', ['status' => $order->status])
                </div>
                <p class="small text-muted mb-1">{{ $order->category->name }} / {{ $order->subcategory->name }}</p>
                <p class="small mb-1">{{ $order->city }}, {{ $order->address }}</p>
                <p class="small mb-1">Бюджет: {{ number_format($order->budget_min, 0, ',', ' ') }} – {{ number_format($order->budget_max, 0, ',', ' ') }} ₽</p>
                <a href="{{ route('executor.orders.show_available', $order) }}" class="btn btn-sm btn-outline-primary">Подробнее</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Доступных заявок нет.</p>
    @endforelse

    {{ $orders->links() }}
@endsection
