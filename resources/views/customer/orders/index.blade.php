@extends('layouts.app')
@section('title', 'Мои заявки')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Мои заявки</h1>
        <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">Создать заявку</a>
    </div>
    @include('partials.customer-tabs')
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Все статусы</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-primary">Фильтр</button>
        </div>
    </form>

    @if($orders->isEmpty())
        <p class="text-muted">Заявок пока нет.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Дата</th>
                    <th>Бюджет</th>
                    <th>Предложений</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->title }}</td>
                        <td>{{ $order->category->name }}</td>
                        <td>{{ $order->created_at->format('d.m.Y') }}</td>
                        <td>{{ number_format($order->budget_min, 0, ',', ' ') }} – {{ number_format($order->budget_max, 0, ',', ' ') }} ₽</td>
                        <td>{{ $order->proposals_count }}</td>
                        @include('partials.status-badge', ['status' => $order->status])
                        <td>
                            <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                            @if(in_array($order->status, ['open', 'choosing']))
                                <a href="{{ route('customer.orders.edit', $order) }}" class="btn btn-sm btn-outline-secondary">Редактировать</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    @endif
@endsection
