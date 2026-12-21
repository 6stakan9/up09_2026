@extends('layouts.app')
@section('title', 'Профиль исполнителя')

@section('content')
    <h1 class="mb-4">Профиль исполнителя</h1>
    @include('partials.executor-tabs')


    <form method="POST" action="{{ route('executor.profile.update') }}" enctype="multipart/form-data" class="row">
        @csrf
        @method('PUT')
        <div class="col-md-6 mb-3">
            <label class="form-label">ФИО *</label>
            <input type="text" name="fio" value="{{ old('fio', $user->fio) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Название организации</label>
            <input type="text" name="organization_name" value="{{ old('organization_name', $user->organization_name) }}" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Город *</label>
            <input type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control" required>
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
            <label class="form-label">Фото профиля</label>
            <input type="file" name="avatar" class="form-control">
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Описание деятельности</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $user->description) }}</textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Сохранить</button>
        </div>
    </form>

    <div class="mt-4">
        <h4>Портфолио</h4>
        <form method="POST" action="{{ route('executor.portfolio.add') }}" enctype="multipart/form-data" class="row mb-3">
            @csrf
            <div class="col-md-4">
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="caption" class="form-control" placeholder="Подпись">
            </div>
            <div class="col-md-4">
                <button class="btn btn-outline-primary">Добавить фото</button>
            </div>
        </form>

        <div class="row">
            @forelse($user->portfolio as $item)
                <div class="col-md-3 mb-3">
                    <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded mb-2" alt="">
                    @if($item->caption)
                        <p class="small text-muted">{{ $item->caption }}</p>
                    @endif
                    <form method="POST" action="{{ route('executor.portfolio.delete', $item) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </div>
            @empty
                <p class="text-muted">Портфолио пусто.</p>
            @endforelse
        </div>
    </div>

    @if(auth()->user()->moderation_status !== 'pending' && auth()->user()->moderation_status !== 'approved')
        <form method="POST" action="{{ route('executor.profile.submit') }}" class="mt-4">
            @csrf
            <button class="btn btn-success">Отправить профиль на модерацию</button>
        </form>
    @endif
@endsection
