@extends('layouts.admin')
@section('title', 'Обращение #' . $appeal->id)

@section('content')
    <a href="{{ route('admin.appeals.index') }}" class="btn btn-link mb-3">← К списку обращений</a>

    <h1 class="mb-1">{{ $appeal->subject }}</h1>
    <p class="text-muted">
        От: {{ $appeal->user->fio ?? $appeal->user->name }} ({{ $appeal->user->email }}) · Статус:
        @include('partials.status-badge', ['status' => $appeal->status])
    </p>

    <div class="card mb-3">
        <div class="card-header">Переписка</div>
        <div class="card-body">
            <div class="mb-3 p-3 rounded" style="background: rgba(255,255,255,.04);">
                <strong>{{ $appeal->user->fio ?? $appeal->user->name }}</strong>
                <div class="small text-muted mb-1">{{ $appeal->created_at->format('d.m.Y H:i') }}</div>
                {!! nl2br(e($appeal->message)) !!}
            </div>

            @foreach($appeal->messages as $msg)
                <div class="mb-3 p-3 rounded {{ $msg->user_id === auth()->id() ? 'ms-5' : 'me-5' }}"
                     style="background: {{ $msg->user_id === auth()->id() ? 'rgba(16,185,129,.1)' : 'rgba(255,255,255,.04)' }};">
                    <strong>{{ $msg->user->fio ?? $msg->user->name }}</strong>
                    <div class="small text-muted mb-1">{{ $msg->created_at->format('d.m.Y H:i') }}</div>
                    {!! nl2br(e($msg->message)) !!}
                </div>
            @endforeach
        </div>
    </div>

    @if($appeal->order)
        <div class="card mb-3">
            <div class="card-header">Связанный заказ</div>
            <div class="card-body">
                <a href="{{ route('admin.orders.show', $appeal->order) }}">Заказ #{{ $appeal->order->id }} — {{ $appeal->order->title }}</a>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">Ответ администратора</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.appeals.reply', $appeal) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Сообщение *</label>
                    <textarea name="message" rows="4" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Статус обращения *</label>
                    <select name="status" class="form-select" required>
                        <option value="new" @selected($appeal->status === 'new')>Новое</option>
                        <option value="in_progress" @selected($appeal->status === 'in_progress' || $appeal->status === 'open')>В обработке</option>
                        <option value="waiting_user" @selected($appeal->status === 'waiting_user')>Ожидает ответа пользователя</option>
                        <option value="resolved" @selected($appeal->status === 'resolved')>Решено</option>
                        <option value="closed" @selected($appeal->status === 'closed')>Закрыто</option>
                    </select>
                </div>
                <button class="btn btn-primary">Отправить ответ</button>
            </form>
        </div>
    </div>
@endsection
