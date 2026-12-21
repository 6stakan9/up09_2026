@extends('layouts.app')
@section('title', $executor->fio)

@section('content')
    <a href="{{ route('executors.index') }}" class="btn btn-link mb-3">← К списку исполнителей</a>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($executor->avatar)
                        <img src="{{ asset('storage/' . $executor->avatar) }}" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;" alt="">
                    @else
                        <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px; font-size: 2rem;">
                            {{ mb_substr($executor->fio, 0, 1) }}
                        </div>
                    @endif
                    <h4>{{ $executor->fio }}</h4>
                    @if($executor->organization_name)
                        <p class="text-muted mb-1">{{ $executor->organization_name }}</p>
                    @endif
                    <p class="text-muted mb-2">{{ $executor->city }}</p>
                    <p class="mb-2">Рейтинг: <span class="badge bg-success">{{ $executor->averageRating() }}</span></p>
                    <p class="small text-muted">Выполнено заказов: {{ $executor->completedOrdersCount() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">О деятельности</div>
                <div class="card-body">
                    <p class="mb-0">{!! nl2br(e($executor->description ?: 'Описание пока не заполнено.')) !!}</p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Контакты</div>
                <div class="card-body">
                    <p class="mb-1">Телефон: {{ $executor->phone }}</p>
                    <p class="mb-0">Email: {{ $executor->email }}</p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Услуги</div>
                <ul class="list-group list-group-flush">
                    @forelse($executor->services as $service)
                        <li class="list-group-item">
                            <a href="{{ route('services.show', $service) }}" class="fw-bold">{{ $service->name }}</a>
                            <div class="small text-muted">{{ $service->category->name }} / {{ $service->subcategory->name }}</div>
                            @if($service->min_price)
                                <div class="small">от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</div>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Услуги не добавлены.</li>
                    @endforelse
                </ul>
            </div>

            <div class="card mb-3">
                <div class="card-header">Портфолио</div>
                <div class="card-body">
                    @if($executor->portfolio->isEmpty())
                        <p class="text-muted mb-0">Портфолио пусто.</p>
                    @else
                        <div class="row">
                            @foreach($executor->portfolio as $item)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded" alt="">
                                    @if($item->caption)
                                        <p class="small text-muted mb-0">{{ $item->caption }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Отзывы заказчиков</div>
                <ul class="list-group list-group-flush">
                    @forelse($executor->reviewsReceived->where('is_hidden', false) as $review)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $review->customer->fio }}</strong>
                                <span class="badge bg-success">{{ $review->rating }}</span>
                            </div>
                            <p class="mb-1 mt-1">{{ $review->comment }}</p>
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Отзывов пока нет.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
