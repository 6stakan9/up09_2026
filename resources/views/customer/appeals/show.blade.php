@extends('layouts.app')
@section('title', $appeal->subject)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="section-kicker">Кабинет заказчика</div>
            <h1 class="mb-0">{{ $appeal->subject }}</h1>
        </div>
        <a href="{{ route('customer.appeals.index') }}" class="btn btn-outline-secondary btn-sm">← К обращениям</a>
    </div>

    @include('partials.customer-tabs')

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Переписка</span>
            @include('partials.status-badge', ['status' => $appeal->status])
        </div>
        <div class="card-body">
            <div class="mb-3 p-3 rounded me-5" style="background: rgba(255,255,255,.04);">
                <strong>Вы</strong>
                <div class="small text-muted mb-1">{{ $appeal->created_at->format('d.m.Y H:i') }}</div>
                {!! nl2br(e($appeal->message)) !!}
            </div>

            @foreach($appeal->messages as $msg)
                <div class="mb-3 p-3 rounded {{ $msg->user_id === auth()->id() ? 'ms-5' : 'me-5' }}"
                     style="background: {{ $msg->user_id === auth()->id() ? 'rgba(255,90,31,.12)' : 'rgba(255,255,255,.04)' }};">
                    <strong>{{ $msg->user_id === auth()->id() ? 'Вы' : ($msg->user->fio ?? 'Администратор') }}</strong>
                    <div class="small text-muted mb-1">{{ $msg->created_at->format('d.m.Y H:i') }}</div>
                    {!! nl2br(e($msg->message)) !!}
                </div>
            @endforeach
        </div>
    </div>

    @if(!in_array($appeal->status, ['closed', 'resolved']))
        <div class="card">
            <div class="card-header">Ответить</div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.appeals.message', $appeal) }}">
                    @csrf
                    <div class="mb-2">
                        <textarea name="message" rows="3" class="form-control" required></textarea>
                    </div>
                    <button class="btn btn-primary">Отправить</button>
                </form>
            </div>
        </div>
    @endif
@endsection
