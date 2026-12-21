@extends('layouts.admin')
@section('title', 'Отзывы')

@section('content')
    <h1 class="mb-4">Управление отзывами</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="rating" class="form-select">
                <option value="">Оценка</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-3">
            <select name="executor_id" class="form-select">
                <option value="">Все исполнители</option>
                @foreach($executors as $ex)
                    <option value="{{ $ex->id }}" @selected(request('executor_id') == $ex->id)>{{ $ex->fio }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="hidden" class="form-select">
                <option value="">Все статусы</option>
                <option value="1" @selected(request('hidden')==='1')>Скрытые</option>
                <option value="0" @selected(request('hidden')==='0')>Опубликованные</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Фильтр</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заказ</th>
                        <th>Заказчик</th>
                        <th>Исполнитель</th>
                        <th>Оценка</th>
                        <th>Комментарий</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>#{{ $review->order_id }}</td>
                            <td>{{ $review->customer->fio ?? $review->customer->name }}</td>
                            <td>{{ $review->executor->fio ?? $review->executor->name }}</td>
                            <td>{{ $review->rating }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($review->comment, 80) }}</td>
                            <td>
                                @if($review->is_hidden)
                                    <span class="badge bg-danger">Скрыт</span>
                                    @if($review->hide_reason)
                                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($review->hide_reason, 60) }}</div>
                                    @endif
                                @else
                                    <span class="badge bg-success">Опубликован</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}" class="d-flex gap-2">
                                    @csrf
                                    @if($review->is_hidden)
                                        <button class="btn btn-sm btn-outline-success">Показать</button>
                                    @else
                                        <input type="text" name="reason" class="form-control form-control-sm" placeholder="Причина скрытия" style="max-width:180px;" required>
                                        <button class="btn btn-sm btn-outline-danger">Скрыть</button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-muted p-3">Отзывов нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $reviews->links() }}
@endsection
