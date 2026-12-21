@extends('layouts.admin')
@section('title', 'Пользователь ' . $user->fio)

@section('content')
    <a href="{{ route('admin.users.index') }}" class="btn btn-link mb-3">← К списку пользователей</a>

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="mb-1">{{ $user->fio }}</h1>
            <p class="text-muted mb-0">{{ $user->role === 'customer' ? 'Заказчик' : 'Исполнитель' }} · {{ $user->login }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-secondary">Редактировать</a>
            @if($user->is_blocked)
                <form method="POST" action="{{ route('admin.users.unblock', $user) }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-success">Разблокировать</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.users.block', $user) }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-danger" onclick="return confirm('Заблокировать пользователя?')">Заблокировать</button>
                </form>
            @endif
        </div>
    </div>

    <div class="md-grid md-grid-2 mb-4">
        <div class="card">
            <div class="card-header">Данные пользователя</div>
            <div class="card-body">
                <p class="mb-1"><strong>Телефон:</strong> {{ $user->phone }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                @if($user->city)
                    <p class="mb-1"><strong>Город:</strong> {{ $user->city }}</p>
                @endif
                @if($user->organization_name)
                    <p class="mb-1"><strong>Организация:</strong> {{ $user->organization_name }}</p>
                @endif
                @if($user->role === 'executor')
                    <p class="mb-1"><strong>Модерация:</strong> {{ $user->moderation_status }}</p>
                    @if($user->moderation_comment)
                        <p class="mb-1 text-danger"><strong>Причина:</strong> {{ $user->moderation_comment }}</p>
                    @endif
                @endif
                <p class="mb-0"><strong>Заблокирован:</strong> {{ $user->is_blocked ? 'Да' : 'Нет' }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Активные заказы / заявки</div>
            <div class="card-body">
                @forelse($activeOrders as $order)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: rgba(255,255,255,.08)!important;">
                        <div>
                            <strong>{{ $order->title }}</strong>
                            <div class="small text-muted">{{ $order->category?->name }} · {{ $order->status }}</div>
                        </div>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                    </div>
                @empty
                    <p class="text-muted mb-0">Активных заказов нет.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
