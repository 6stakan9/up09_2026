@extends('layouts.app')
@section('title', 'Новое обращение')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="section-kicker">Кабинет заказчика</div>
            <h1 class="mb-0">Новое обращение</h1>
        </div>
    </div>

    @include('partials.customer-tabs')

    <form method="POST" action="{{ route('customer.appeals.store') }}" class="card">
        @csrf
        <div class="card-body">
            @if($order)
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="alert alert-secondary mb-3">
                    Обращение по заказу: <strong>#{{ $order->id }} — {{ $order->title }}</strong>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Тема *</label>
                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Сообщение *</label>
                <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
            </div>

            <button class="btn btn-primary">Отправить</button>
            <a href="{{ route('customer.appeals.index') }}" class="btn btn-outline-secondary">Назад</a>
        </div>
    </form>
@endsection
