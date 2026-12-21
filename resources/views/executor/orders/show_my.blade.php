@extends('layouts.app')
@section('title', $order->title)

@section('content')
    <a href="{{ route('executor.orders.my') }}" class="btn btn-link mb-3">← К моим заказам</a>
    @include('partials.executor-tabs')

    <h1 class="mb-1">{{ $order->title }}</h1>
    <p class="text-muted">{{ $order->category->name }} / {{ $order->subcategory->name }}</p>

    <div class="card mb-3">
        <div class="card-body">
            <p>{!! nl2br(e($order->description)) !!}</p>
            <p class="mb-1"><strong>Заказчик:</strong> {{ $order->customer->fio }}</p>
            <p class="mb-1"><strong>Город:</strong> {{ $order->city }}</p>
            <p class="mb-1"><strong>Адрес:</strong> {{ $order->address }}</p>
            <p class="mb-0"><strong>Цена принятого предложения:</strong> {{ number_format($proposal->price, 0, ',', ' ') }} ₽</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Этапы выполнения</div>
        <div class="card-body">
            @forelse($order->stages as $stage)
                <div class="border rounded p-2 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>{{ $stage->name }}</strong>
                        @include('partials.status-badge', ['status' => $stage->status])
                    </div>

                    <p class="mb-1 small">{{ $stage->description }}</p>
                    <p class="small text-muted mb-1">
                        План: {{ $stage->planned_end?->format('d.m.Y') }}
                        @if($stage->actual_end) / Факт: {{ $stage->actual_end->format('d.m.Y') }} @endif
                        / Цена: {{ number_format($stage->price, 0, ',', ' ') }} ₽
                    </p>

                    @if($stage->rework_reason)
                        <p class="small text-danger mb-2">Причина доработки: {{ $stage->rework_reason }}</p>
                    @endif

                    {{-- Фото результата --}}
                    @if($stage->photos)
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @foreach($stage->photos as $photo)
                                <img src="{{ asset('storage/' . $photo) }}"
                                     style="width: 80px; height: 80px; object-fit: cover;"
                                     class="rounded" alt="">
                            @endforeach
                        </div>
                    @endif

                    @if(in_array($stage->status, ['planned', 'in_progress', 'rework']))
                        <form method="POST" action="{{ route('executor.stages.start', $stage) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary">В работу</button>
                        </form>
                        <form method="POST" action="{{ route('executor.stages.submit', $stage) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">На проверку</button>
                        </form>

                        {{-- Редактирование этапа --}}
                        <button class="btn btn-sm btn-outline-secondary" type="button"
                                data-bs-toggle="collapse" data-bs-target="#editStage{{ $stage->id }}">
                            Редактировать
                        </button>

                        <div class="collapse mt-2" id="editStage{{ $stage->id }}">
                            <form method="POST" action="{{ route('executor.stages.update', $stage) }}"
                                  enctype="multipart/form-data" class="row g-2">
                                @csrf
                                @method('PUT')
                                <div class="col-md-4">
                                    <input type="text" name="name" value="{{ $stage->name }}"
                                           class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="date" name="planned_end"
                                           value="{{ $stage->planned_end?->format('Y-m-d') }}"
                                           class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="price" value="{{ $stage->price }}"
                                           class="form-control form-control-sm" step="0.01" min="0" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="file" name="photos[]" multiple class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <textarea name="description" class="form-control form-control-sm"
                                              rows="2">{{ $stage->description }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-sm btn-primary">Сохранить этап</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-muted">Этапов пока нет. Создайте минимум один этап.</p>
            @endforelse
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Добавить этап</div>
        <div class="card-body">
            <form method="POST" action="{{ route('executor.stages.store', $order) }}"
                  enctype="multipart/form-data" class="row">
                @csrf
                <div class="col-md-4 mb-2">
                    <input type="text" name="name" class="form-control"
                           placeholder="Название этапа" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="date" name="planned_end" class="form-control" required>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="number" name="price" class="form-control"
                           placeholder="Цена" step="0.01" min="0" required>
                </div>
                <div class="col-md-3 mb-2">
                    <button class="btn btn-primary w-100">Создать этап</button>
                </div>
                <div class="col-12 mb-2">
                    <textarea name="description" class="form-control"
                              placeholder="Описание этапа"></textarea>
                </div>
                <div class="col-12">
                    <input type="file" name="photos[]" multiple class="form-control">
                </div>
            </form>
        </div>
    </div>

    @if($order->status === 'in_progress')
        <form method="POST" action="{{ route('executor.orders.submit', $order) }}" class="mb-3">
            @csrf
            <button class="btn btn-success">Отправить заказ на итоговую проверку</button>
        </form>
    @endif
@endsection
