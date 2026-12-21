@extends('layouts.app')
@section('title', 'Редактировать заявку')

@section('content')
    <h1 class="mb-4">Редактировать заявку</h1>
    @include('partials.customer-tabs')
    <form method="POST" action="{{ route('customer.orders.update', $order) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Название *</label>
                <input type="text" name="title" value="{{ old('title', $order->title) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Категория *</label>
                <select name="category_id" id="categorySelect" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $order->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Подкатегория *</label>
                <select name="subcategory_id" id="subcategorySelect" class="form-select" required>
                    @foreach($subcategories as $sub)
                        <option value="{{ $sub->id }}" data-category="{{ $sub->category_id }}" @selected(old('subcategory_id', $order->subcategory_id) == $sub->id)>{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Город *</label>
                <input type="text" name="city" value="{{ old('city', $order->city) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Адрес *</label>
                <input type="text" name="address" value="{{ old('address', $order->address) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Дата начала *</label>
                <input type="date" name="start_date" value="{{ old('start_date', $order->start_date?->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Дата завершения *</label>
                <input type="date" name="end_date" value="{{ old('end_date', $order->end_date?->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Бюджет от *</label>
                <input type="number" name="budget_min" value="{{ old('budget_min', $order->budget_min) }}" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Бюджет до *</label>
                <input type="number" name="budget_max" value="{{ old('budget_max', $order->budget_max) }}" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Описание *</label>
                <textarea name="description" rows="4" class="form-control" required>{{ old('description', $order->description) }}</textarea>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Добавить фотографии</label>
                <input type="file" name="photos[]" multiple class="form-control">
                @if($order->photos)
                    <div class="mt-2 d-flex gap-2 flex-wrap">
                        @foreach($order->photos as $photo)
                            <img src="{{ asset('storage/' . $photo) }}" style="width: 100px; height: 100px; object-fit: cover;" class="rounded" alt="">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-outline-secondary">Отмена</a>
    </form>
@endsection
