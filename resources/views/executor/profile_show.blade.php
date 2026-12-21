@extends('layouts.app')
@section('title', 'Мой профиль')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="section-kicker">Кабинет исполнителя</div>
            <h1 class="mb-0">Мой профиль</h1>
        </div>
        <a href="{{ route('executor.profile.edit') }}" class="btn btn-primary">Редактировать профиль</a>
    </div>

    @include('partials.executor-tabs')

    @if(auth()->user()->moderation_status !== 'approved')
        <div class="alert alert-warning mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <strong>Статус модерации:</strong>
                @if(auth()->user()->moderation_status === 'pending')
                    <span class="badge bg-warning ms-1">На проверке</span>
                @elseif(auth()->user()->moderation_status === 'rejected')
                    <span class="badge bg-danger ms-1">Отклонён</span>
                @else
                    <span class="badge bg-secondary ms-1">Не отправлен</span>
                @endif
                @if(auth()->user()->moderation_comment)
                    <div class="small mt-1">Причина: {{ auth()->user()->moderation_comment }}</div>
                @endif
            </div>
            @if(auth()->user()->moderation_status !== 'pending')
                <form method="POST" action="{{ route('executor.profile.submit') }}" class="m-0">
                    @csrf
                    <button class="btn btn-success btn-sm">Отправить на модерацию</button>
                </form>
            @endif
        </div>
    @endif

    {{-- Верхняя карточка: СТРОГО аватар слева, текст справа --}}
    <div class="card mb-4">
        <div class="card-body md-profile-header">
            {{-- Аватар слева --}}
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}"
                     class="md-profile-avatar"
                     alt="">
            @else
                <div class="md-profile-avatar">
                    {{ mb_substr($user->fio, 0, 1) }}
                </div>
            @endif

            {{-- Всё текстовое справа --}}
            <div class="md-profile-info">
                <div class="md-profile-title-row">
                    <h3>{{ $user->fio }}</h3>
                    @if($user->moderation_status === 'approved')
                        <span class="md-profile-badge">Проверен</span>
                    @elseif($user->moderation_status === 'pending')
                        <span class="md-profile-badge" style="border-color:rgba(245,158,11,.4);background:rgba(245,158,11,.16);color:#FCD34D;">На модерации</span>
                    @elseif($user->moderation_status === 'rejected')
                        <span class="md-profile-badge" style="border-color:rgba(244,63,94,.4);background:rgba(244,63,94,.16);color:#FDA4AF;">Отклонён</span>
                    @endif
                </div>

                <div class="md-profile-meta">
                    {{ $user->city ?: 'Город не указан' }}
                    @if($user->organization_name)
                        · {{ $user->organization_name }}
                    @endif
                    · ★ {{ $user->averageRating() }} · Заказов: {{ $user->completedOrdersCount() }}
                </div>

                <p class="mb-0 small text-muted" style="max-width: 680px;">
                    {{ $user->description ?: 'Описание деятельности пока не заполнено.' }}
                </p>

                <div class="md-profile-contacts">
                    <span>Телефон: {{ $user->phone }}</span>
                    <span>Email: {{ $user->email }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="md-grid md-grid-2">
        {{-- О деятельности --}}
        <div class="card">
            <div class="card-header">О деятельности</div>
            <div class="card-body">
                <p class="mb-0">{!! nl2br(e($user->description ?: 'Описание пока не заполнено.')) !!}</p>
            </div>
        </div>

        {{-- Услуги --}}
        <div class="card">
            <div class="card-header">Мои услуги</div>
            <div class="card-body">
                @forelse($user->services as $service)
                    <div class="d-flex justify-content-between align-items-start py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                         style="border-color: rgba(255,255,255,.08) !important;">
                        <div>
                            <strong>{{ $service->name }}</strong>
                            <div class="small text-muted">{{ $service->category->name }} / {{ $service->subcategory->name }}</div>
                        </div>
                        @if($service->min_price)
                            <div class="mono small text-nowrap" style="color:#6EE7B7;">
                                от {{ number_format($service->min_price, 0, ',', ' ') }} ₽
                                <div class="text-dim">{{ $service->unit }}</div>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Услуг пока нет. Добавьте их в разделе «Услуги».</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Портфолио --}}
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Портфолио</span>
            <span class="text-dim small">{{ $user->portfolio->count() }} фото</span>
        </div>
        <div class="card-body">
            @if($user->portfolio->isEmpty())
                <p class="text-muted mb-0">Портфолио пусто. Добавьте фото в разделе «Редактировать профиль».</p>
            @else
                <div class="md-grid md-grid-3">
                    @foreach($user->portfolio as $item)
                        <div>
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 class="img-fluid rounded-3 w-100"
                                 style="height: 190px; object-fit: cover; border: 1px solid rgba(255,255,255,.12);"
                                 alt="">
                            @if($item->caption)
                                <p class="small text-muted mb-0 mt-2">{{ $item->caption }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
