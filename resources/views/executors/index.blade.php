@extends('layouts.app')
@section('title', 'Исполнители')

@section('content')
    <h1 class="mb-4">Исполнители</h1>

    <form method="GET" action="{{ route('executors.index') }}" class="row g-2 mb-4">
        <div class="col-md-3">
            <label class="form-label small">Категория</label>
            <select name="category_id" class="form-select">
                <option value="">Все</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Город</label>
            <input type="text" name="city" value="{{ request('city') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Рейтинг от</label>
            <input type="number" name="min_rating" step="0.1" min="0" max="5" value="{{ request('min_rating') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Цена от</label>
            <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Цена до</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" min="0">
        </div>
        <div class="col-12 mt-2">
            <button class="btn btn-primary">Фильтр</button>
            <a href="{{ route('executors.index') }}" class="btn btn-outline-secondary">Сбросить</a>
        </div>
    </form>

    @if($executors->isEmpty())
        <p class="text-muted">Исполнители не найдены.</p>
    @else
        <div class="row">
            @foreach($executors as $executor)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <h5>{{ $executor->fio }}</h5>
                            <p class="text-muted small mb-1">{{ $executor->city }}</p>
                            @if($executor->organization_name)
                                <p class="small mb-1">{{ $executor->organization_name }}</p>
                            @endif
                            <p class="mb-2">{{ \Illuminate\Support\Str::limit($executor->description, 100) }}</p>

                            <p class="small mb-1">
                                Рейтинг: <span class="badge bg-success">{{ $executor->averageRating() }}</span>
                            </p>
                            <p class="small mb-2">Выполнено заказов: {{ $executor->completedOrdersCount() }}</p>

                            @php
                                $minPrice = $executor->services->pluck('min_price')->filter()->min();
                            @endphp
                            @if($minPrice)
                                <p class="small text-muted mb-2">Услуги от {{ number_format($minPrice, 0, ',', ' ') }} ₽</p>
                            @endif

                            <a href="{{ route('executors.show', $executor) }}" class="btn btn-sm btn-outline-primary mt-auto">Профиль</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
