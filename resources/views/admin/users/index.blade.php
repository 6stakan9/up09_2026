@extends('layouts.admin')
@section('title', 'Пользователи')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Пользователи</h1>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="role" class="form-select">
                <option value="">Все роли</option>
                <option value="customer" @selected(request('role')==='customer')>Заказчики</option>
                <option value="executor" @selected(request('role')==='executor')>Исполнители</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="blocked" class="form-select">
                <option value="">Статус</option>
                <option value="1" @selected(request('blocked')==='1')>Заблокированные</option>
                <option value="0" @selected(request('blocked')==='0')>Активные</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="ФИО / логин / email">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Фильтр</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Сброс</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>ФИО</th>
                        <th>Логин</th>
                        <th>Роль</th>
                        <th>Email</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>{{ $u->fio }}</td>
                            <td>{{ $u->login }}</td>
                            <td>{{ $u->role === 'customer' ? 'Заказчик' : 'Исполнитель' }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @if($u->is_blocked)
                                    <span class="badge bg-danger">Заблокирован</span>
                                @else
                                    <span class="badge bg-success">Активен</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-secondary">Изменить</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted p-3">Пользователей нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $users->links() }}
@endsection
