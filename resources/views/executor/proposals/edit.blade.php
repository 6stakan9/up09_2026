@extends('layouts.app')
@section('title', 'Редактировать предложение')

@section('content')
    <h1 class="mb-4">Редактировать предложение</h1>
    @include('partials.executor-tabs')

    <form method="POST" action="{{ route('executor.proposals.update', $proposal) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Цена *</label>
            <input type="number" name="price" value="{{ old('price', $proposal->price) }}" class="form-control" step="0.01" min="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Сроки *</label>
            <input type="text" name="deadline" value="{{ old('deadline', $proposal->deadline) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Описание работ *</label>
            <textarea name="description" rows="3" class="form-control" required>{{ old('description', $proposal->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Комментарий</label>
            <textarea name="comment" rows="2" class="form-control">{{ old('comment', $proposal->comment) }}</textarea>
        </div>
        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('executor.orders.show_available', $proposal->order_id) }}" class="btn btn-outline-secondary">Назад</a>
    </form>
@endsection
