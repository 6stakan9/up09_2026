
@extends('layouts.app')
@section('title', 'Главная')

@section('content')

    {{-- 00 / HERO --}}
    <section class="editorial-hero">
        <div class="editorial-hero-top">
            <span>МД / ПЛАТФОРМА УСЛУГ</span>
            <span>НАЙДИТЕ СВОЕГО МАСТЕРА — 2026</span>
        </div>

        <div class="editorial-hero-layout">
            <div class="editorial-hero-content">
                <div class="section-kicker">Ремонт. Строительство. Мастерство.</div>

                <h1>
                    ПРОСТРАНСТВО<br>
                    ДЛЯ <span>НОВЫХ</span><br>
                    РЕШЕНИЙ<span class="red-dot">.</span>
                </h1>

                <p class="editorial-lead">
                    Находите специалистов, сравнивайте предложения
                    и воплощайте идеи в реальность.
                    Всё для вашего пространства — в одном месте.
                </p>

                <a href="{{ route('services.index') }}" class="editorial-link">
                    <span>НАЙТИ МАСТЕРА</span>
                    <span class="editorial-arrow">↗</span>
                </a>
            </div>

            <div class="editorial-hero-image">
                <img
                    src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85"
                    alt="Современный интерьер"
                >
                <div class="image-index">01 — 04 / INTERIOR</div>
                <div class="image-caption">
                    <span>ПРОСТРАНСТВО</span>
                    <span>КОТОРОЕ ВДОХНОВЛЯЕТ</span>
                </div>
                <div class="hero-image-marker">МД<span>↗</span></div>
            </div>
        </div>

        <div class="editorial-hero-bottom">
            <span>НАДЁЖНЫЕ СПЕЦИАЛИСТЫ</span>
            <span class="hero-bottom-line"></span>
            <span>ОТ ИДЕИ ДО РЕЗУЛЬТАТА</span>
            <span>↓ ЛИСТАЙТЕ</span>
        </div>
    </section>

    {{-- 01 / SEARCH --}}
    <section class="editorial-search-section">
        <div class="editorial-section-label">
            <span>01 / ПОИСК</span>
            <span>ЧТО ВАМ НУЖНО СДЕЛАТЬ?</span>
        </div>

        <form method="GET" action="{{ route('search') }}" class="editorial-search">
            <div class="search-field">
                <label>УСЛУГА ИЛИ ЗАДАЧА</label>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Например, ремонт ванной..."
                >
            </div>

            <div class="search-field">
                <label>КАТЕГОРИЯ</label>
                <select name="category_id">
                    <option value="">Все категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="search-field">
                <label>ВАШ ГОРОД</label>
                <input
                    type="text"
                    name="city"
                    value="{{ request('city') }}"
                    placeholder="Город"
                >
            </div>

            <button type="submit" class="editorial-search-button">
                НАЙТИ <span>↗</span>
            </button>
        </form>
    </section>

    {{-- 02 / INTRO --}}
    <section class="editorial-intro">
        <div class="editorial-section-label">
            <span>02 / О ПЛАТФОРМЕ</span>
            <span>МЫ УПРОЩАЕМ СЛОЖНОЕ</span>
        </div>

        <div class="editorial-intro-layout">
            <h2>
                ХОРОШИЙ<br>
                РЕМОНТ<br>
                НАЧИНАЕТСЯ<br>
                <span>С ВЫБОРА.</span>
            </h2>

            <div class="editorial-intro-text">
                <div class="intro-number">МД — 2026</div>
                <p>
                    МастерДом объединяет заказчиков и специалистов
                    в сфере ремонта, строительства и бытовых услуг.
                </p>
                <p>
                    Мы помогаем находить исполнителей, сравнивать
                    предложения, следить за ходом работ и получать
                    понятный результат.
                </p>
                <a href="{{ route('how') }}" class="editorial-text-link">
                    КАК ЭТО РАБОТАЕТ <span>↗</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 03 / BENEFITS --}}
    <section class="editorial-benefits">
        <div class="editorial-section-label">
            <span>03 / ПРИНЦИПЫ</span>
            <span>ПОЧЕМУ МАСТЕРДОМ</span>
        </div>

        <div class="editorial-benefit-grid">
            <article class="editorial-benefit">
                <span class="benefit-number">01</span>
                <div class="benefit-symbol">↗</div>
                <h3>ПРОВЕРЕННЫЕ<br>ИСПОЛНИТЕЛИ</h3>
                <p>Профили специалистов, информация об опыте и отзывы заказчиков.</p>
            </article>

            <article class="editorial-benefit">
                <span class="benefit-number">02</span>
                <div class="benefit-symbol">≋</div>
                <h3>ПОНЯТНЫЕ<br>ПРЕДЛОЖЕНИЯ</h3>
                <p>Сравнивайте стоимость и условия работы перед выбором мастера.</p>
            </article>

            <article class="editorial-benefit">
                <span class="benefit-number">03</span>
                <div class="benefit-symbol">□</div>
                <h3>КОНТРОЛЬ<br>РАБОТ</h3>
                <p>Следите за этапами выполнения заказа и подтверждайте результат.</p>
            </article>

            <article class="editorial-benefit">
                <span class="benefit-number">04</span>
                <div class="benefit-symbol">＋</div>
                <h3>ПОДДЕРЖКА<br>НА КАЖДОМ ЭТАПЕ</h3>
                <p>Платформа помогает организовать взаимодействие заказчика и мастера.</p>
            </article>
        </div>
    </section>

    {{-- 04 / HOW IT WORKS --}}
    <section class="editorial-process">
        <div class="editorial-section-label">
            <span>04 / ПРОЦЕСС</span>
            <span>ВСЁ ПРОСТО И ПОНЯТНО</span>
        </div>

        <div class="editorial-heading-row">
            <h2>ОТ ЗАДАЧИ<br><span>К РЕЗУЛЬТАТУ.</span></h2>
            <p>
                Четыре понятных шага, которые помогают организовать
                работу и найти подходящего специалиста.
            </p>
        </div>

        <div class="process-line">
            <span class="process-line-progress"></span>
        </div>

        <div class="editorial-process-grid">
            <article class="process-step">
                <div class="process-step-top">
                    <span>ШАГ 01</span>
                    <span>↗</span>
                </div>
                <h3>ОПИШИТЕ<br>ЗАДАЧУ</h3>
                <p>Расскажите, что необходимо сделать, и укажите детали заказа.</p>
                <span class="process-step-number">01</span>
            </article>

            <article class="process-step">
                <div class="process-step-top">
                    <span>ШАГ 02</span>
                    <span>↗</span>
                </div>
                <h3>ПОЛУЧИТЕ<br>ПРЕДЛОЖЕНИЯ</h3>
                <p>Изучите отклики и предложения заинтересованных исполнителей.</p>
                <span class="process-step-number">02</span>
            </article>

            <article class="process-step">
                <div class="process-step-top">
                    <span>ШАГ 03</span>
                    <span>↗</span>
                </div>
                <h3>ВЫБЕРИТЕ<br>МАСТЕРА</h3>
                <p>Сравните профили, оценки и условия, а затем выберите специалиста.</p>
                <span class="process-step-number">03</span>
            </article>

            <article class="process-step">
                <div class="process-step-top">
                    <span>ШАГ 04</span>
                    <span>↗</span>
                </div>
                <h3>ПОЛУЧИТЕ<br>РЕЗУЛЬТАТ</h3>
                <p>Следите за этапами выполнения заказа и завершите работу.</p>
                <span class="process-step-number">04</span>
            </article>
        </div>
    </section>

    {{-- 05 / SERVICES --}}
    <section class="editorial-services">
        <div class="editorial-section-label">
            <span>05 / НАПРАВЛЕНИЯ</span>
            <a href="{{ route('services.index') }}">ВСЕ УСЛУГИ ↗</a>
        </div>

        <div class="editorial-heading-row">
            <h2>ЧТО НУЖНО<br><span>СДЕЛАТЬ?</span></h2>
            <p>Выберите направление и найдите специалиста для своей задачи.</p>
        </div>

        <div class="editorial-service-list">
            @forelse($popularCategories as $index => $cat)
                <a href="{{ route('services.index', ['category_id' => $cat->id]) }}" class="editorial-service-row">
                    <span class="service-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="service-name">{{ $cat->name }}</span>
                    <span class="service-count">{{ $cat->completed_count }} ЗАКАЗОВ</span>
                    <span class="service-arrow">↗</span>
                </a>
            @empty
                <div class="editorial-empty">Пока нет доступных категорий.</div>
            @endforelse
        </div>
    </section>

    {{-- 06 / IMAGE BREAK --}}
    <section class="editorial-image-break">
        <img
            src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1800&q=85"
            alt="Детали современного интерьера"
        >
        <div class="image-break-overlay">
            <span>МЕСТО ДЛЯ ВАШИХ ИДЕЙ</span>
            <h2>СОЗДАВАЙТЕ<br>СВОЁ.</h2>
            <a href="{{ route('register') }}">РАЗМЕСТИТЬ ЗАЯВКУ ↗</a>
        </div>
        <span class="image-break-index">МД / 06</span>
    </section>

    {{-- 07 / EXECUTORS --}}
    <section class="editorial-executors">
        <div class="editorial-section-label">
            <span>07 / СПЕЦИАЛИСТЫ</span>
            <a href="{{ route('executors.index') }}">ВСЕ ИСПОЛНИТЕЛИ ↗</a>
        </div>

        <div class="editorial-heading-row">
            <h2>ЛЮДИ,<br><span>КОТОРЫЕ УМЕЮТ.</span></h2>
            <p>Специалисты, готовые взяться за вашу задачу.</p>
        </div>

        <div class="editorial-executor-grid">
            @forelse($popularExecutors as $index => $ex)
                <article class="editorial-executor">
                    <div class="executor-topline">
                        <span>СПЕЦИАЛИСТ / {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>★ {{ $ex->averageRating() }}</span>
                    </div>

                    <div class="executor-avatar">
                        {{ mb_substr($ex->fio, 0, 1) }}
                    </div>

                    <h3>{{ $ex->fio }}</h3>
                    <div class="executor-city">{{ $ex->city }}</div>

                    <p>
                        {{ \Illuminate\Support\Str::limit($ex->description ?: 'Специалист платформы МастерДом', 110) }}
                    </p>

                    <div class="executor-bottom">
                        <span>{{ $ex->completedOrdersCount() }} ЗАКАЗОВ</span>
                        <a href="{{ route('executors.show', $ex) }}">ПРОФИЛЬ ↗</a>
                    </div>
                </article>
            @empty
                <div class="editorial-empty">Исполнителей пока нет.</div>
            @endforelse

            <a href="{{ route('executors.index') }}" class="editorial-executor-feature">
                <div class="executor-feature-content">
                    <div class="executor-feature-label">
                        <span>МАСТЕРА / КАТАЛОГ</span>
                        <span>04 — ∞</span>
                    </div>

                    <div class="executor-feature-main">
                        <span class="executor-feature-kicker">ИЩЕМ СВОИХ ЛЮДЕЙ</span>
                        <h3>ВАШ МАСТЕР<br>УЖЕ ЗДЕСЬ<span>.</span></h3>
                        <p>
                            Откройте каталог специалистов, изучите профили
                            и найдите человека для своего проекта.
                        </p>
                        <span class="executor-feature-link">
                            ВСЕ ИСПОЛНИТЕЛИ <b>↗</b>
                        </span>
                    </div>

                    <span class="executor-feature-index">МД / 07</span>
                </div>
            </a>
        </div>
    </section>

    {{-- 08 / FOR WHOM --}}
    <section class="editorial-audience">
        <div class="editorial-section-label">
            <span>08 / СООБЩЕСТВО</span>
            <span>ОДНА ПЛАТФОРМА — ДВЕ СТОРОНЫ</span>
        </div>

        <div class="audience-grid">
            <article class="audience-card audience-customer">
                <div class="audience-card-top">
                    <span>ДЛЯ ЗАКАЗЧИКОВ</span>
                    <span>01 / 02</span>
                </div>

                <div class="audience-card-content">
                    <span class="audience-symbol">⌂</span>
                    <h3>ЕСТЬ<br>ЗАДАЧА?</h3>
                    <p>
                        Опишите, что нужно сделать, найдите специалиста
                        и выберите подходящее предложение.
                    </p>
                    <a href="{{ route('register') }}">
                        СОЗДАТЬ ЗАЯВКУ <span>↗</span>
                    </a>
                </div>
            </article>

            <article class="audience-card audience-executor">
                <div class="audience-card-top">
                    <span>ДЛЯ МАСТЕРОВ</span>
                    <span>02 / 02</span>
                </div>

                <div class="audience-card-content">
                    <span class="audience-symbol">✳</span>
                    <h3>ГОТОВЫ<br>К РАБОТЕ?</h3>
                    <p>
                        Покажите свои навыки, находите новые заказы
                        и развивайте профессиональный профиль.
                    </p>
                    <a href="{{ route('register') }}">
                        СТАТЬ ИСПОЛНИТЕЛЕМ <span>↗</span>
                    </a>
                </div>
            </article>
        </div>
    </section>

    {{-- 09 / ORDERS --}}
    <section class="editorial-orders">
        <div class="editorial-section-label">
            <span>09 / АКТИВНОСТЬ</span>
            <span>ПОСЛЕДНИЕ ЗАДАЧИ</span>
        </div>

        <div class="editorial-heading-row">
            <h2>ОТКРЫТЫЕ<br><span>ЗАЯВКИ.</span></h2>
            <a href="{{ route('register') }}" class="editorial-text-link">
                ЕСТЬ ЗАДАЧА? СОЗДАЙТЕ ЗАЯВКУ ↗
            </a>
        </div>

        <div class="editorial-order-list">
            @forelse($latestOrders as $index => $order)
                <article class="editorial-order">
                    <span class="order-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>

                    <div class="order-main">
                        <span class="order-category">{{ $order->category->name }}</span>
                        <h3>{{ $order->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($order->description, 120) }}</p>
                    </div>

                    <div class="order-price">
                        {{ number_format($order->budget_min, 0, ',', ' ') }}–{{ number_format($order->budget_max, 0, ',', ' ') }} ₽
                    </div>

                    <div class="order-date">
                        {{ $order->created_at->diffForHumans() }}
                    </div>
                </article>
            @empty
                <div class="editorial-empty">Сейчас открытых заявок нет.</div>
            @endforelse
        </div>
    </section>

    {{-- 10 / FINAL CTA --}}
    <section class="editorial-final">
        <span>ВАШ СЛЕДУЮЩИЙ ПРОЕКТ НАЧИНАЕТСЯ ЗДЕСЬ</span>
        <h2>ЕСТЬ ИДЕЯ?<br><span>ДАВАЙТЕ НАЧНЁМ.</span></h2>
        <a href="{{ route('register') }}">СОЗДАТЬ ЗАЯВКУ <span>↗</span></a>
        <div class="final-watermark">МД</div>
    </section>

@endsection
