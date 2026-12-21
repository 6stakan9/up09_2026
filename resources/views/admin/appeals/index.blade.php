@extends('layouts.admin')
@section('title', 'Обращения')

@section('content')
    <h1 class="mb-4">Обращения и жалобы</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Все статусы</option>
                @php
                    $map = [
                        'new' => 'Новое',
                        'in_progress' => 'В обработке',
                        'waiting_user' => 'Ожидает ответа пользователя',
                        'resolved' => 'Решено',
                        'closed' => 'Закрыто',
                    ];
                @endphp
                @foreach($map as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Фильтр</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Тема</th>
                        <th>Пользователь</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($appeals as $appeal)
                        <tr>
                            <td>{{ $appeal->id }}</td>
                            <td>{{ $appeal->subject }}</td>
                            <td>{{ $appeal->user->fio ?? $appeal->user->name }}</td>
                            <td>
                                @include('partials.status-badge', ['status' => $appeal->status])
                            </td>
                            <td>{{ $appeal->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.appeals.show', $appeal) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted p-3">Обращений нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $appeals->links() }}
@endsection
