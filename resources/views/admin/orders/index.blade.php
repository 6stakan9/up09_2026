@extends('layouts.admin')
@section('title', 'Заказы')

@section('content')
    <h1 class="mb-4">Все заявки</h1>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Все статусы</option>
                @php
                    $statuses = [
                        'open' => 'Открыта',
                        'choosing' => 'Выбор исполнителя',
                        'in_progress' => 'В работе',
                        'on_review' => 'На проверке',
                        'completed' => 'Завершена',
                        'cancelled' => 'Отменена',
                    ];
                @endphp
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="customer_id" class="form-select">
                <option value="">Все заказчики</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" @selected(request('customer_id') == $c->id)>{{ $c->fio }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" name="city" value="{{ request('city') }}" class="form-control" placeholder="Город">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Фильтр</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Заказчик</th>
                        <th>Категория</th>
                        <th>Бюджет</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>
                                {{ $order->title }}
                                @if($order->is_blocked)
                                    <span class="badge bg-danger ms-1">Заблокирована</span>
                                @endif
                            </td>
                            <td>{{ $order->customer->fio ?? $order->customer->name }}</td>
                            <td>{{ $order->category?->name }} / {{ $order->subcategory?->name }}</td>
                            <td>{{ number_format($order->budget_min, 0, ',', ' ') }} – {{ number_format($order->budget_max, 0, ',', ' ') }} ₽</td>
                            <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                            <td>{{ $order->created_at->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-muted p-3">Заказов нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $orders->links() }}
@endsection
