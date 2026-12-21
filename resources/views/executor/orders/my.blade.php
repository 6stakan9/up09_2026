@extends('layouts.app')
@section('title', 'Мои заказы')

@section('content')
    <h1 class="mb-4">Мои заказы</h1>

    @include('partials.executor-tabs')

    @forelse($orders as $order)
        <div class="card mb-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>{{ $order->title }}</h5>
                    <p class="small text-muted mb-1">{{ $order->category->name }} / {{ $order->subcategory->name }}</p>
                    <p class="small mb-0">Заказчик: {{ $order->customer->fio }}</p>
                </div>
                <a href="{{ route('executor.orders.show_my', $order) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Заказов пока нет.</p>
    @endforelse

    {{ $orders->links() }}
@endsection
