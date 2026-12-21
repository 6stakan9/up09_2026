@extends('layouts.app')
@section('title', 'Услуги')

@section('content')
    <h1 class="mb-4">
        @if(request()->filled('q') || request()->filled('keywords'))
            Результаты поиска
        @else
            Каталог услуг
        @endif
    </h1>

    <form method="GET" action="{{ route('services.index') }}" class="row g-2 mb-4">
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
            <label class="form-label small">Подкатегория</label>
            <select name="subcategory_id" class="form-select">
                <option value="">Все</option>
                @foreach($subcategories as $sub)
                    <option value="{{ $sub->id }}" @selected(request('subcategory_id') == $sub->id)>{{ $sub->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Город</label>
            <input type="text" name="city" value="{{ request('city') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Цена от</label>
            <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Цена до</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" min="0">
        </div>
        @if(request()->filled('q'))
            <input type="hidden" name="q" value="{{ request('q') }}">
        @endif
        @if(request()->filled('keywords'))
            <input type="hidden" name="keywords" value="{{ request('keywords') }}">
        @endif
        <div class="col-12 mt-2">
            <button class="btn btn-primary">Применить фильтры</button>
            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Сбросить</a>
        </div>
    </form>

    @if($services->isEmpty())
        <p class="text-muted">Услуги не найдены.</p>
    @else
        <div class="row">
            @foreach($services as $service)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" style="height: 160px; object-fit: cover;" alt="">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5>{{ $service->name }}</h5>
                            <p class="small text-muted mb-1">{{ $service->category->name }} / {{ $service->subcategory->name }}</p>
                            <p class="mb-2">{{ \Illuminate\Support\Str::limit($service->description, 80) }}</p>
                            <p class="small text-muted mb-1">Исполнитель: {{ $service->executor->fio }}</p>
                            <p class="small text-muted mb-2">Исполнителей: {{ $service->executors_count ?? 0 }}</p>
                            @if($service->min_price)
                                <p class="fw-bold mb-2">от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</p>
                            @endif
                            <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-outline-primary mt-auto">Подробнее</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $services->links() }}
    @endif
@endsection
