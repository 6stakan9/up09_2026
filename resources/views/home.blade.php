@extends('layouts.app')
@section('title', 'Главная')

@section('content')
    <section class="md-hero">
        <div class="section-kicker">Платформа проверенных мастеров</div>
        <h1 class="mb-3">ПРЕМИАЛЬНЫЙ РЕМОНТ<br>И <span>ПРОВЕРЕННЫЕ МАСТЕРА</span></h1>
        <p class="md-hero-lead">
            Платформа для заказа строительных, ремонтных и бытовых услуг.
            Сравнивайте предложения, контролируйте этапы и выбирайте лучших.
        </p>

        <form method="GET" action="{{ route('search') }}" class="md-search-deck">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Что нужно сделать?">
            <select name="category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <input type="text" name="city" value="{{ request('city') }}" class="form-control" placeholder="Ваш город">
            <button type="submit" class="btn btn-primary">Найти мастера →</button>
        </form>
    </section>

    {{-- Мостовые карточки (половина внутри хиро, половина снаружи) --}}
    <div class="md-bridge">
        <div class="md-bridge-item">
            <h5>Опыт и надёжность</h5>
            <p>Проверенные мастера с отзывами и реальными кейсами.</p>
        </div>
        <div class="md-bridge-item is-gold">
            <h5>Поддержка 24/7</h5>
            <p>Контроль этапов и помощь на каждом шаге заказа.</p>
        </div>
        <div class="md-bridge-item">
            <h5>Бесплатная консультация</h5>
            <p>Поможем выбрать исполнителя и составить смету.</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="section-kicker">Почему МастерДом</div>
            <h2 class="mb-0">ПОЧЕМУ ВЫБИРАЮТ НАС</h2>
        </div>
    </div>

    <div class="md-grid md-grid-4 mb-5">
        <div class="md-service-tile">
            <div class="tile-icon">✓</div>
            <h5>Модерация мастеров</h5>
            <p class="small text-muted mb-0">Каждый исполнитель проходит проверку перед допуском к заявкам.</p>
        </div>
        <div class="md-service-tile">
            <div class="tile-icon">★</div>
            <h5>Прозрачный рейтинг</h5>
            <p class="small text-muted mb-0">Отзывы и оценки помогают выбрать надёжного специалиста.</p>
        </div>
        <div class="md-service-tile">
            <div class="tile-icon">₽</div>
            <h5>Сравнение смет</h5>
            <p class="small text-muted mb-0">Получайте несколько предложений и выбирайте выгодное.</p>
        </div>
        <div class="md-service-tile">
            <div class="tile-icon">⚙</div>
            <h5>Этапы и контроль</h5>
            <p class="small text-muted mb-0">Работа разбита на этапы, заказчик подтверждает выполнение.</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="section-kicker">Направления</div>
            <h2 class="mb-0">ПОПУЛЯРНЫЕ УСЛУГИ</h2>
        </div>
        <a href="{{ route('services.index') }}" class="mono small">Все категории →</a>
    </div>

    <div class="md-grid md-grid-4 mb-5">
        @forelse($popularCategories as $cat)
            <a href="{{ route('services.index', ['category_id' => $cat->id]) }}" class="md-service-tile text-reset text-decoration-none">
                <div class="tile-icon">⚡</div>
                <h5 class="mb-1">{{ $cat->name }}</h5>
                <p class="small text-muted mb-0">Завершённых заказов: <span class="mono">{{ $cat->completed_count }}</span></p>
            </a>
        @empty
            <div class="p-3 text-muted">Пока нет данных.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="section-kicker">Нам доверяют</div>
            <h2 class="mb-0">ПОПУЛЯРНЫЕ ИСПОЛНИТЕЛИ</h2>
        </div>
        <a href="{{ route('executors.index') }}" class="mono small">Все исполнители →</a>
    </div>

    <div class="md-grid md-grid-3 mb-5">
        @forelse($popularExecutors as $ex)
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="md-avatar">{{ mb_substr($ex->fio, 0, 1) }}</div>
                        <div>
                            <h5 class="mb-0">{{ $ex->fio }}</h5>
                            <div class="small text-muted">{{ $ex->city }}</div>
                        </div>
                    </div>
                    <div class="mb-3 d-flex align-items-center gap-2">
                        <span class="badge bg-warning">★ {{ $ex->averageRating() }}</span>
                        <span class="md-tag">{{ $ex->completedOrdersCount() }} заказов</span>
                    </div>
                    <p class="small text-muted mb-3">
                        {{ \Illuminate\Support\Str::limit($ex->description ?: 'Специалист платформы МастерДом', 95) }}
                    </p>
                    <a href="{{ route('executors.show', $ex) }}" class="btn btn-outline-primary btn-sm mt-auto align-self-start">Профиль →</a>
                </div>
            </div>
        @empty
            <div class="p-3 text-muted">Исполнителей пока нет.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="section-kicker">Свежие задачи</div>
            <h2 class="mb-0">ОТКРЫТЫЕ ЗАЯВКИ</h2>
        </div>
        <a href="{{ route('register') }}" class="mono small">Разместить заявку →</a>
    </div>

    <div class="md-grid md-grid-3">
        @forelse($latestOrders as $order)
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="md-tag">{{ $order->category->name }}</span>
                        <span class="badge bg-success">Открыта</span>
                    </div>
                    <h5 class="mb-2">{{ $order->title }}</h5>
                    <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($order->description, 95) }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center small">
                    <span class="mono fw-bold" style="color:var(--flame-bright);">
                        {{ number_format($order->budget_min, 0, ',', ' ') }}–{{ number_format($order->budget_max, 0, ',', ' ') }} ₽
                    </span>
                        <span class="text-dim">{{ $order->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-3 text-muted">Открытых заявок пока нет.</div>
        @endforelse
    </div>
@endsection
