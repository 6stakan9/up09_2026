@extends('layouts.app')
@section('title', 'Мои услуги')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="section-kicker">Кабинет исполнителя</div>
            <h1 class="mb-0">Мои услуги</h1>
        </div>
        <a href="{{ route('executor.services.create') }}" class="btn btn-primary">Добавить услугу</a>
    </div>

    @include('partials.executor-tabs')

    @if($services->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <p class="text-muted mb-3">У вас пока нет добавленных услуг.</p>
                <a href="{{ route('executor.services.create') }}" class="btn btn-outline-primary">Добавить первую услугу</a>
            </div>
        </div>
    @else
        <div class="md-grid md-grid-3">
            @foreach($services as $service)
                <div class="card h-100 service-card">
                    <div class="card-body d-flex flex-column">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 class="rounded-3 mb-3 w-100"
                                 style="height: 140px; object-fit: cover; border: 1px solid rgba(255,255,255,.12);"
                                 alt="">
                        @endif

                        <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                            <h5 class="mb-0">{{ $service->name }}</h5>
                        </div>

                        <div class="md-tag mb-3 align-self-start">
                            {{ $service->category->name }} / {{ $service->subcategory->name }}
                        </div>

                        <p class="small text-muted mb-3">
                            {{ \Illuminate\Support\Str::limit($service->description, 95) }}
                        </p>

                        <div class="mt-auto">
                            @if($service->min_price)
                                <div class="mono fw-bold mb-3" style="color:#6EE7B7; font-size: 1.05rem;">
                                    от {{ number_format($service->min_price, 0, ',', ' ') }} ₽
                                    <span class="text-dim small fw-normal">/ {{ $service->unit }}</span>
                                </div>
                            @endif

                            <div class="d-flex gap-2">
                                <a href="{{ route('executor.services.edit', $service) }}"
                                   class="btn btn-outline-secondary btn-sm flex-grow-1">Редактировать</a>
                                <form method="POST"
                                      action="{{ route('executor.services.destroy', $service) }}"
                                      class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Удалить услугу?')">Удалить</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
