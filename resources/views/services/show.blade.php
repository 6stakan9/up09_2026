@extends('layouts.app')
@section('title', $service->name)

@section('content')
    <a href="{{ route('services.index') }}" class="btn btn-link mb-3">← Назад в каталог</a>

    <h1 class="mb-2">{{ $service->name }}</h1>
    <p class="text-muted">{{ $service->category->name }} / {{ $service->subcategory->name }}</p>

    <div class="row">
        <div class="col-md-7">
            @if($service->image)
                <img src="{{ asset('storage/' . $service->image) }}" class="img-fluid rounded mb-3" alt="">
            @endif
            <h4>Описание</h4>
            <p>{!! nl2br(e($service->description)) !!}</p>

            @if($service->min_price)
                <p class="fw-bold">Примерная стоимость: от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</p>
            @endif
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-header">Исполнители, предоставляющие услугу</div>
                <ul class="list-group list-group-flush">
                    @forelse($executors as $executor)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('executors.show', $executor) }}" class="fw-bold">{{ $executor->fio }}</a>
                                <div class="small text-muted">{{ $executor->city }}</div>
                            </div>
                            <span class="badge bg-success">{{ $executor->averageRating() }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Исполнителей пока нет.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
