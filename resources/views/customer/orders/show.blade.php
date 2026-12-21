@extends('layouts.app')
@section('title', $order->title)

@section('content')
    <a href="{{ route('customer.orders.index') }}" class="btn btn-link mb-3">← К списку заявок</a>

    @include('partials.customer-tabs')

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="mb-1">{{ $order->title }}</h1>
            <p class="text-muted mb-0">{{ $order->category->name }} / {{ $order->subcategory->name }}</p>
        </div>
        @include('partials.status-badge', ['status' => $order->status])
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card">
                <div class="card-header">Описание заявки</div>
                <div class="card-body">
                    <p>{!! nl2br(e($order->description)) !!}</p>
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
                            <img src="{{ asset('storage/' . $photo) }}" style="width: 140px; height: 140px; object-fit: cover;" class="rounded" alt="">
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card mt-3">
                <div class="card-header">История статусов</div>
                <ul class="list-group list-group-flush">
                    @foreach($order->history as $h)
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>{{ $h->status }}</strong> — {{ $h->comment }}</span>
                            <small class="text-muted">{{ $h->created_at->format('d.m.Y H:i') }}</small>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-md-5">
            {{-- Действия по статусу --}}
            @if(in_array($order->status, ['open', 'choosing']))
                <div class="card mb-3">
                    <div class="card-header">Действия</div>
                    <div class="card-body">
                        <a href="{{ route('customer.orders.edit', $order) }}" class="btn btn-outline-secondary">Редактировать</a>
                        <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-danger" onclick="return confirm('Отменить заявку?')">Отменить</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Отмена в работе через обращение (п. 6.5) --}}
            @if($order->status === 'in_progress')
                <div class="card mb-3">
                    <div class="card-header">Отмена заказа</div>
                    <div class="card-body">
                        <p class="small text-muted">Заказ уже в работе. Чтобы отменить его, создайте обращение с указанием причины.</p>
                        <form method="POST" action="{{ route('customer.orders.cancel_appeal', $order) }}">
                            @csrf
                            <div class="mb-2">
                                <textarea name="reason" class="form-control" rows="2" placeholder="Причина отмены" required></textarea>
                            </div>
                            <button class="btn btn-outline-danger">Запросить отмену через обращение</button>
                        </form>
                    </div>
                </div>
            @endif

            @if($order->status === 'on_review')
                <div class="card mb-3">
                    <div class="card-header">Заказ на проверке</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('customer.orders.confirm', $order) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-success">Подтвердить завершение</button>
                        </form>
                        <form method="POST" action="{{ route('customer.orders.rework', $order) }}" class="mt-2">
                            @csrf
                            <label class="form-label">Причина доработки</label>
                            <textarea name="reason" class="form-control mb-2" required></textarea>
                            <button class="btn btn-warning">Отправить на доработку</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Этапы --}}
            <div class="card mb-3">
                <div class="card-header">Этапы выполнения</div>
                <div class="card-body">
                    @forelse($order->stages as $stage)
                        <div class="border rounded p-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $stage->name }}</strong>
                                <span class="badge bg-secondary">{{ $stage->status }}</span>
                            </div>
                            <p class="mb-1 small">{{ $stage->description }}</p>
                            <p class="small text-muted mb-1">
                                Планируемая дата: {{ $stage->planned_end?->format('d.m.Y') }}
                                @if($stage->actual_end) / Факт: {{ $stage->actual_end->format('d.m.Y') }} @endif
                            </p>
                            <p class="small mb-1">Цена: {{ number_format($stage->price, 0, ',', ' ') }} ₽</p>
                            @if($stage->photos)
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @foreach($stage->photos as $photo)
                                        <img src="{{ asset('storage/' . $photo) }}" style="width: 80px; height: 80px; object-fit: cover;" class="rounded" alt="">
                                    @endforeach
                                </div>
                            @endif

                            @if($stage->status === 'on_review')
                                <form method="POST" action="{{ route('customer.stages.approve', [$order, $stage]) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Подтвердить</button>
                                </form>
                                <form method="POST" action="{{ route('customer.stages.rework', [$order, $stage]) }}" class="mt-2">
                                    @csrf
                                    <input type="text" name="reason" class="form-control form-control-sm mb-1" placeholder="Причина доработки" required>
                                    <button class="btn btn-sm btn-warning">На доработку</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">Этапы ещё не созданы исполнителем.</p>
                    @endforelse
                </div>
            </div>

            {{-- Предложения --}}
            <div class="card mb-3">
                <div class="card-header">Предложения исполнителей</div>
                <div class="card-body">
                    @forelse($order->proposals as $proposal)
                        <div class="border rounded p-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $proposal->executor->fio }}</strong>
                                <span class="badge bg-secondary">{{ $proposal->status }}</span>
                            </div>
                            <p class="mb-1">Цена: <strong>{{ number_format($proposal->price, 0, ',', ' ') }} ₽</strong></p>
                            <p class="mb-1">Сроки: {{ $proposal->deadline }}</p>
                            <p class="mb-1 small">{{ $proposal->description }}</p>
                            @if($proposal->comment)
                                <p class="mb-1 small text-muted">{{ $proposal->comment }}</p>
                            @endif
                            <p class="small text-muted">Отправлено: {{ $proposal->created_at->format('d.m.Y H:i') }}</p>

                            @if($proposal->status === 'pending' && in_array($order->status, ['open', 'choosing']))
                                <form method="POST" action="{{ route('customer.proposals.accept', [$order, $proposal]) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Принять предложение?')">Принять</button>
                                </form>
                                <form method="POST" action="{{ route('customer.proposals.reject', [$order, $proposal]) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Отклонить</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">Предложений пока нет.</p>
                    @endforelse
                </div>
            </div>

            {{-- Отзыв --}}
            @if($order->status === 'completed' && !$order->review)
                <div class="card mb-3">
                    <div class="card-header">Оставить отзыв</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('customer.reviews.store', $order) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Оценка (1–5)</label>
                                <select name="rating" class="form-select" required>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Комментарий</label>
                                <textarea name="comment" class="form-control" rows="3" required></textarea>
                            </div>
                            <button class="btn btn-primary">Отправить отзыв</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
