@extends('layouts.app')
@section('title', 'Уведомления')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Уведомления</h1>
        <form method="POST" action="{{ route('notifications.read_all') }}">
            @csrf
            <button class="btn btn-outline-secondary btn-sm">Отметить все прочитанными</button>
        </form>
    </div>

    @forelse($notifications as $n)
        <div class="card mb-2 {{ $n->is_read ? '' : 'border-primary' }}">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="mb-1 {{ $n->is_read ? 'text-muted' : 'fw-bold' }}">{{ $n->message }}</p>
                    <small class="text-muted">{{ $n->created_at->format('d.m.Y H:i') }}</small>
                </div>
                @if(!$n->is_read)
                    <form method="POST" action="{{ route('notifications.read', $n) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary">Прочитано</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">Уведомлений нет.</p>
    @endforelse

    {{ $notifications->links() }}
@endsection
