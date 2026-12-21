@extends('layouts.admin')
@section('title', 'Редактировать пользователя')

@section('content')
    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-link mb-3">← Назад к пользователю</a>

    <h1 class="mb-3">Редактировать пользователя</h1>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="row">
        @csrf
        @method('PUT')
        <div class="col-md-6 mb-3">
            <label class="form-label">ФИО *</label>
            <input type="text" name="fio" value="{{ old('fio', $user->fio) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Телефон *</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Город</label>
            <input type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Организация</label>
            <input type="text" name="organization_name" value="{{ old('organization_name', $user->organization_name) }}" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Новый пароль (необязательно)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $user->description) }}</textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Сохранить</button>
        </div>
    </form>
@endsection
