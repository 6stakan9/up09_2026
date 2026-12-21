@extends('layouts.admin')
@section('title', 'Категории')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Категории</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Добавить</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Подкатегорий</th>
                        <th>Услуг</th>
                        <th>Заказов</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($categories as $c)
                        <tr>
                            <td style="width:60px;">
                                @if($c->image)
                                    <img src="{{ asset('storage/' . $c->image) }}" style="width:44px;height:44px;object-fit:cover;border-radius:8px;" alt="">
                                @else
                                    <span class="md-tag">нет</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $c->name }}</strong>
                                @if($c->description)
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($c->description, 80) }}</div>
                                @endif
                            </td>
                            <td>{{ $c->subcategories_count }}</td>
                            <td>{{ $c->services_count }}</td>
                            <td>{{ $c->orders_count }}</td>
                            <td>
                                @if($c->is_active)
                                    <span class="badge bg-success">Активна</span>
                                @else
                                    <span class="badge bg-secondary">Неактивна</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Изменить</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить или деактивировать категорию?')">
                                        {{ ($c->subcategories_count + $c->services_count + $c->orders_count) > 0 ? 'Деактивировать' : 'Удалить' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted p-3">Категорий нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
