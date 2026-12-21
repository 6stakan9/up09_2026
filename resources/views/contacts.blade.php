@extends('layouts.app')
@section('title', 'Контакты')

@section('content')
    <h1 class="mb-4">Контакты</h1>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card">
                <div class="card-body">
                    <p><strong>Адрес:</strong> г. Москва, ул. Примерная, д. 1</p>
                    <p><strong>Телефон:</strong> +7 (999) 123-45-67</p>
                    <p><strong>Email:</strong> info@masterdom.local</p>
                    <p class="mb-0"><strong>Режим работы:</strong> пн–пт, 9:00–18:00</p>
                </div>
            </div>
            <div class="mt-3">
                <iframe
                    src="https://www.openstreetmap.org/export/embed.html?bbox=37.6173%2C55.7558%2C37.6473%2C55.7658&layer=mapnik"
                    style="width:100%; height:300px; border:0;"
                    loading="lazy">
                </iframe>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header">Форма обратной связи</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('contacts.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Имя *</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->fio ?? '') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Тема обращения *</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Текст сообщения *</label>
                            <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                        </div>
                        <button class="btn btn-primary">Отправить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
