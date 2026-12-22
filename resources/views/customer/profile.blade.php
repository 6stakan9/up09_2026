@extends('layouts.app')
@section('title', 'Профиль')

@section('content')
    <h1 class="mb-4">Личные данные</h1>
    @include('partials.customer-tabs')
    <form method="POST" action="{{ route('customer.profile.update') }}" class="row">
        @csrf
        @method('PUT')
        <div class="col-md-6 mb-3">
            <label class="form-label">ФИО *</label>
            <input type="text" name="fio" value="{{ old('fio', auth()->user()->fio) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Телефон *</label>
            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Новый пароль</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Повторите пароль</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Сохранить</button>
        </div>
    </form>
@endsection
