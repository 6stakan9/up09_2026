@extends('layouts.admin')
@section('title', 'Редактировать подкатегорию')

@section('content')
    <h1>Редактировать подкатегорию</h1>
    <form method="POST" action="{{ route('admin.subcategories.update', $subcategory) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Категория *</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $subcategory->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Название *</label>
            <input type="text" name="name" value="{{ old('name', $subcategory->name) }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-outline-secondary">Назад</a>
    </form>
@endsection
