@extends('layouts.admin')
@section('title', 'Новая подкатегория')

@section('content')
    <h1>Новая подкатегория</h1>
    <form method="POST" action="{{ route('admin.subcategories.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Категория *</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Название *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-outline-secondary">Назад</a>
    </form>
@endsection
