@extends('layouts.admin')
@section('title', 'Статистика платформы')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <div class="section-kicker">Админ-панель</div>
            <h1 class="mb-0">Статистика платформы</h1>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="period" class="form-select" onchange="this.form.submit()">
                <option value="all" @selected($period==='all')>Весь период</option>
                <option value="month" @selected($period==='month')>Текущий месяц</option>
                <option value="3m" @selected($period==='3m')>Последние 3 месяца</option>
                <option value="6m" @selected($period==='6m')>Последние 6 месяцев</option>
                <option value="year" @selected($period==='year')>Текущий год</option>
            </select>
        </form>
    </div>

    <div class="stats-grid mb-4">
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Заказчиков</p>
                <h2 class="stat-value">{{ $customersCount }}</h2>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Исполнителей</p>
                <h2 class="stat-value">{{ $executorsCount }}</h2>
                <div class="stat-sub">прошли модерацию: {{ $approvedExecutors }}</div>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Заявок за период</p>
                <h2 class="stat-value">{{ $ordersTotal }}</h2>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Средний рейтинг</p>
                <h2 class="stat-value">★ {{ $avgRating }}</h2>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Открытых заявок</p>
                <h2 class="stat-value">{{ $ordersOpen }}</h2>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Активных заказов</p>
                <h2 class="stat-value">{{ $ordersActive }}</h2>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Завершено</p>
                <h2 class="stat-value">{{ $ordersCompleted }}</h2>
            </div>
        </div>
        <div class="card stat-tile">
            <div class="card-body">
                <p class="stat-label">Отменено</p>
                <h2 class="stat-value">{{ $ordersCancelled }}</h2>
            </div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="card chart-card">
            <div class="card-header">Заявки по статусам</div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="card chart-card">
            <div class="card-header">Популярные категории</div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($statusLabels),
                    datasets: [{
                        data: @json($statusData),
                        backgroundColor: ['#38bdf8', '#f59e0b', '#10b981', '#a78bfa', '#34d399', '#f43f5e'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#929292', boxWidth: 10, padding: 12 }
                        }
                    }
                }
            });
        }

        const catCtx = document.getElementById('categoryChart');
        if (catCtx) {
            new Chart(catCtx, {
                type: 'bar',
                data: {
                    labels: @json($catLabels),
                    datasets: [{
                        label: 'Заявок',
                        data: @json($catData),
                        backgroundColor: 'rgba(211,59,50,0.75)',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            ticks: { color: '#929292', maxRotation: 0, autoSkip: true },
                            grid: { display: false }
                        },
                        y: {
                            ticks: { color: '#929292' },
                            grid: { color: 'rgba(255,255,255,0.06)' },
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
@endsection
