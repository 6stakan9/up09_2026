@extends('layouts.admin')
@section('title', 'Редактировать категорию')

@section('content')
    <h1 class="mb-3">Редактировать категорию</h1>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Изображение</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" style="width:80px;height:80px;object-fit:cover;" class="rounded mt-2" alt="">
            @endif
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked($category->is_active)>
            <label class="form-check-label" for="isActive">Активна</label>
        </div>
        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Назад</a>
    </form>
@endsection
