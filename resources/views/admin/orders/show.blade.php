@extends('layouts.admin')
@section('title', 'Заказ #' . $order->id)

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-link mb-3">← К списку заказов</a>

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="mb-1">{{ $order->title }}</h1>
            <p class="text-muted mb-0">
                {{ $order->category?->name }} / {{ $order->subcategory?->name }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @include('partials.status-badge', ['status' => $order->status])
            @if($order->is_blocked)
                <span class="badge bg-danger">Заблокирована</span>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card">
                <div class="card-header">Описание</div>
                <div class="card-body">
                    <p>{!! nl2br(e($order->description)) !!}</p>
                    <p class="mb-1"><strong>Заказчик:</strong> {{ $order->customer->fio ?? $order->customer->name }}</p>
                    <p class="mb-1"><strong>Город:</strong> {{ $order->city }}</p>
                    <p class="mb-1"><strong>Адрес:</strong> {{ $order->address }}</p>
                    <p class="mb-1"><strong>Даты:</strong> {{ $order->start_date?->format('d.m.Y') }} — {{ $order->end_date?->format('d.m.Y') }}</p>
                    <p class="mb-0"><strong>Бюджет:</strong> {{ number_format($order->budget_min, 0, ',', ' ') }} – {{ number_format($order->budget_max, 0, ',', ' ') }} ₽</p>
                </div>
            </div>

            @if($order->photos)
                <div class="card mt-3">
                    <div class="card-header">Фотографии</div>
                    <div class="card-body d-flex flex-wrap gap-2">
                        @foreach($order->photos as $photo)
                            <img src="{{ asset('storage/' . $photo) }}"
                                 style="width: 140px; height: 140px; object-fit: cover;"
                                 class="rounded" alt="">
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card mt-3">
                <div class="card-header">История статусов</div>
                <ul class="list-group list-group-flush">
                    @forelse($order->history as $h)
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>{{ $h->status }}</strong> — {{ $h->comment }}</span>
                            <small class="text-muted">{{ $h->created_at->format('d.m.Y H:i') }}</small>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">История пуста.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-md-5">
            {{-- Статус --}}
            <div class="card mb-3">
                <div class="card-header">Статус заказа</div>
                <div class="card-body">
                    @include('partials.status-badge', ['status' => $order->status])
                </div>
            </div>

            {{-- Блокировка заявки --}}
            <div class="card mb-3">
                <div class="card-header">Блокировка заявки</div>
                <div class="card-body">
                    @if($order->is_blocked)
                        <p class="text-danger mb-2">
                            Заявка заблокирована.
                            @if($order->block_reason)
                                <br><small>Причина: {{ $order->block_reason }}</small>
                            @endif
                        </p>
                        <form method="POST" action="{{ route('admin.orders.unblock', $order) }}">
                            @csrf
                            <button class="btn btn-outline-success btn-sm">Разблокировать</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.orders.block', $order) }}" class="d-flex gap-2 flex-wrap">
                            @csrf
                            <input type="text" name="reason" class="form-control form-control-sm"
                                   placeholder="Причина блокировки" style="max-width: 320px;" required>
                            <button class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Заблокировать заявку?')">Заблокировать</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Предложения --}}
            <div class="card mb-3">
                <div class="card-header">Предложения</div>
                <ul class="list-group list-group-flush">
                    @forelse($order->proposals as $p)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $p->executor->fio }}</strong>
                                @include('partials.status-badge', ['status' => $p->status])
                            </div>
                            <div class="small">Цена: {{ number_format($p->price, 0, ',', ' ') }} ₽</div>
                            <div class="small">Сроки: {{ $p->deadline }}</div>
                            <div class="small text-muted">{{ $p->description }}</div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Предложений нет.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Этапы --}}
            <div class="card mb-3">
                <div class="card-header">Этапы</div>
                <ul class="list-group list-group-flush">
                    @forelse($order->stages as $s)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $s->name }}</strong>
                                @include('partials.status-badge', ['status' => $s->status])
                            </div>
                            <div class="small">План: {{ $s->planned_end?->format('d.m.Y') }}</div>
                            <div class="small">Цена: {{ number_format($s->price, 0, ',', ' ') }} ₽</div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Этапов нет.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Отзыв --}}
            @if($order->review)
                <div class="card">
                    <div class="card-header">Отзыв</div>
                    <div class="card-body">
                        <p class="mb-1">Оценка: <strong>{{ $order->review->rating }}</strong></p>
                        <p class="mb-1">{{ $order->review->comment }}</p>
                        <small class="text-muted">{{ $order->review->created_at->format('d.m.Y H:i') }}</small>
                        @if($order->review->is_hidden)
                            <div class="mt-2">
                                <span class="badge bg-danger">Скрыт</span>
                                @if($order->review->hide_reason)
                                    <div class="small text-muted mt-1">Причина: {{ $order->review->hide_reason }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
