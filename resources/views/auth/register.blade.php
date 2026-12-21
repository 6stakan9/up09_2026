@extends('layouts.app')
@section('title', 'Регистрация')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">Регистрация</h2>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ФИО *</label>
                        <input type="text" name="fio" value="{{ old('fio') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Логин *</label>
                        <input type="text" name="login" value="{{ old('login') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Телефон *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Пароль *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Повторите пароль *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Тип аккаунта *</label>
                        <select name="role" id="roleSelect" class="form-select" required>
                            <option value="customer" @selected(old('role') === 'customer')>Заказчик</option>
                            <option value="executor" @selected(old('role') === 'executor')>Исполнитель</option>
                        </select>
                    </div>

                    <div id="executorFields" class="col-md-12" style="display: none;">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Название организации</label>
                                <input type="text" name="organization_name" value="{{ old('organization_name') }}" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Город *</label>
                                <input type="text" name="city" value="{{ old('city') }}" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Основная категория *</label>
                                <select name="primary_category_id" class="form-select">
                                    <option value="">— выберите —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(old('primary_category_id') == $cat->id)>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3 form-check">
                        <input type="checkbox" name="rules" value="1" class="form-check-input" id="rules" @checked(old('rules')) required>
                        <label class="form-check-label" for="rules">Согласен с правилами платформы *</label>
                    </div>
                </div>

                <button class="btn btn-primary">Зарегистрироваться</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('roleSelect').addEventListener('change', function () {
            document.getElementById('executorFields').style.display = this.value === 'executor' ? 'block' : 'none';
        });
        if (document.getElementById('roleSelect').value === 'executor') {
            document.getElementById('executorFields').style.display = 'block';
        }
    </script>
@endsection
