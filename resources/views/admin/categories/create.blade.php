@extends('layouts.admin')
@section('title', 'Новая категория')

@section('content')
    <h1 class="mb-3">Новая категория</h1>
    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Изображение (JPG/PNG/WEBP до 5 МБ)</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" checked>
            <label class="form-check-label" for="isActive">Активна</label>
        </div>
        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Назад</a>
    </form>
@endsection
