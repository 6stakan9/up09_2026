@extends('layouts.app')
@section('title', 'Редактировать услугу')

@section('content')
    <h1 class="mb-4">Редактировать услугу</h1>
    @include('partials.executor-tabs')


    <form method="POST" action="{{ route('executor.services.update', $service) }}" enctype="multipart/form-data" class="row">
        @csrf
        @method('PUT')
        <div class="col-md-6 mb-3">
            <label class="form-label">Название *</label>
            <input type="text" name="name" value="{{ old('name', $service->name) }}" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Категория *</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $service->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Подкатегория *</label>
            <select name="subcategory_id" class="form-select" required>
                @foreach($subcategories as $sub)
                    <option value="{{ $sub->id }}" @selected(old('subcategory_id', $service->subcategory_id) == $sub->id)>{{ $sub->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Мин. стоимость</label>
            <input type="number" name="min_price" value="{{ old('min_price', $service->min_price) }}" class="form-control" min="0" step="0.01">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Единица измерения *</label>
            <input type="text" name="unit" value="{{ old('unit', $service->unit) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Фото</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Описание *</label>
            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $service->description) }}</textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Сохранить</button>
            <a href="{{ route('executor.services.index') }}" class="btn btn-outline-secondary">Назад</a>
        </div>
    </form>
@endsection
