@extends('layouts.app')
@section('title', 'Создать заявку')

@section('content')
    <h1 class="mb-4">Создать заявку</h1>
    @include('partials.customer-tabs')
    <form method="POST" action="{{ route('customer.orders.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Название *</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Категория *</label>
                <select name="category_id" id="categorySelect" class="form-select" required>
                    <option value="">— выберите —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Подкатегория *</label>
                <select name="subcategory_id" id="subcategorySelect" class="form-select" required>
                    <option value="">— выберите —</option>
                    @foreach($subcategories as $sub)
                        <option value="{{ $sub->id }}" data-category="{{ $sub->category_id }}" @selected(old('subcategory_id') == $sub->id)>{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Город *</label>
                <input type="text" name="city" value="{{ old('city') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Адрес выполнения работ *</label>
                <input type="text" name="address" value="{{ old('address') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Желаемая дата начала *</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Предполагаемая дата завершения *</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Бюджет от *</label>
                <input type="number" name="budget_min" value="{{ old('budget_min') }}" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Бюджет до *</label>
                <input type="number" name="budget_max" value="{{ old('budget_max') }}" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Подробное описание работ *</label>
                <textarea name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Фотографии</label>
                <input type="file" name="photos[]" multiple class="form-control">
            </div>
        </div>

        <button class="btn btn-primary">Создать заявку</button>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary">Назад</a>
    </form>

    <script>
        const subcategories = @json($subcategories);
        function filterSubcategories() {
            const catId = document.getElementById('categorySelect').value;
            const subSelect = document.getElementById('subcategorySelect');
            const current = subSelect.value;
            subSelect.innerHTML = '<option value="">— выберите —</option>';
            subcategories
                .filter(s => String(s.category_id) === String(catId))
                .forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.name;
                    if (String(s.id) === String(current)) opt.selected = true;
                    subSelect.appendChild(opt);
                });
        }
        document.getElementById('categorySelect').addEventListener('change', filterSubcategories);
        filterSubcategories();
    </script>
@endsection
