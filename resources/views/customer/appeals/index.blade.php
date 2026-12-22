@extends('layouts.app')
@section('title', 'Мои обращения')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="section-kicker">Кабинет заказчика</div>
            <h1 class="mb-0">Мои обращения</h1>
        </div>
        <a href="{{ route('customer.appeals.create') }}" class="btn btn-primary">Создать обращение</a>
    </div>

    @include('partials.customer-tabs')

    @forelse($appeals as $appeal)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>{{ $appeal->subject }}</span>
                @include('partials.status-badge', ['status' => $appeal->status])
            </div>
            <div class="card-body">
                <p class="mb-1">{{ \Illuminate\Support\Str::limit($appeal->message, 150) }}</p>
                <small class="text-muted">{{ $appeal->created_at->format('d.m.Y H:i') }}</small>

                @if($appeal->messages->isNotEmpty() || $appeal->admin_reply)
                    <a href="{{ route('customer.appeals.show', $appeal) }}" class="btn btn-sm btn-outline-primary mt-2">Открыть переписку</a>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">Обращений нет.</p>
    @endforelse

    {{ $appeals->links() }}
@endsection
