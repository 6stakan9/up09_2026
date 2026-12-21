@extends('layouts.admin')
@section('title', 'Подкатегории')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Подкатегории</h1>
        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">Добавить</a>
    </div>

    <table class="table table-striped">
        <thead><tr><th>Название</th><th>Категория</th><th></th></tr></thead>
        <tbody>
        @foreach($subcategories as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->category->name }}</td>
                <td>
                    <a href="{{ route('admin.subcategories.edit', $s) }}" class="btn btn-sm btn-outline-secondary">Изменить</a>
                    <form method="POST" action="{{ route('admin.subcategories.destroy', $s) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
