@extends('layouts.app')
@section('title', $order->title)

@section('content')
    <a href="{{ route('executor.orders.available') }}" class="btn btn-link mb-3">← Назад к заявкам</a>

    @include('partials.executor-tabs')

    <h1 class="mb-1">{{ $order->title }}</h1>
    <p class="text-muted">{{ $order->category->name }} / {{ $order->subcategory->name }}</p>

    <div class="card mb-3">
        <div class="card-body">
            <p>{!! nl2br(e($order->description)) !!}</p>
            <p class="mb-1"><strong>Город:</strong> {{ $order->city }}</p>
            <p class="mb-1"><strong>Адрес:</strong> {{ $order->address }}</p>
            <p class="mb-1"><strong>Даты:</strong> {{ $order->start_date?->format('d.m.Y') }} — {{ $order->end_date?->format('d.m.Y') }}</p>
            <p class="mb-0"><strong>Бюджет:</strong> {{ number_format($order->budget_min, 0, ',', ' ') }} – {{ number_format($order->budget_max, 0, ',', ' ') }} ₽</p>
        </div>
    </div>

    @php
        $myProposal = $order->proposals->where('executor_id', auth()->id())->first();
    @endphp

    @if($myProposal)
        <div class="card">
            <div class="card-header">Ваше предложение</div>
            <div class="card-body">
                <p>Цена: {{ number_format($myProposal->price, 0, ',', ' ') }} ₽</p>
                <p>Сроки: {{ $myProposal->deadline }}</p>
                <p>{{ $myProposal->description }}</p>
                <p class="small text-muted">Статус: {{ $myProposal->status }}</p>
                @if($myProposal->status === 'pending')
                    <a href="{{ route('executor.proposals.edit', $myProposal) }}" class="btn btn-outline-secondary">Редактировать</a>
                    <form method="POST" action="{{ route('executor.proposals.withdraw', $myProposal) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-danger">Отозвать</button>
                    </form>
                @endif
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-header">Отправить предложение</div>
            <div class="card-body">
                <form method="POST" action="{{ route('executor.proposals.store', $order) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Цена *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Сроки *</label>
                        <input type="text" name="deadline" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Описание работ *</label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Комментарий</label>
                        <textarea name="comment" rows="2" class="form-control"></textarea>
                    </div>
                    <button class="btn btn-primary">Отправить</button>
                </form>
            </div>
        </div>
    @endif
@endsection
