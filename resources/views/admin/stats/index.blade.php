@extends('layouts.admin')
@section('title', 'Статистика платформы')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="mb-0">Статистика платформы</h1>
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

    <div class="md-grid md-grid-4 mb-4">
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Заказчиков</p>
                <h2 class="mb-0">{{ $customersCount }}</h2>
            </div></div>
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Исполнителей</p>
                <h2 class="mb-0">{{ $executorsCount }}</h2>
                <div class="small text-muted">прошли модерацию: {{ $approvedExecutors }}</div>
            </div></div>
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Заявок за период</p>
                <h2 class="mb-0">{{ $ordersTotal }}</h2>
            </div></div>
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Средний рейтинг</p>
                <h2 class="mb-0">★ {{ $avgRating }}</h2>
            </div></div>
    </div>

    <div class="md-grid md-grid-4 mb-4">
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Открытых заявок</p>
                <h2 class="mb-0">{{ $ordersOpen }}</h2>
            </div></div>
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Активных заказов</p>
                <h2 class="mb-0">{{ $ordersActive }}</h2>
            </div></div>
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Завершено</p>
                <h2 class="mb-0">{{ $ordersCompleted }}</h2>
            </div></div>
        <div class="card"><div class="card-body">
                <p class="text-muted mb-1 small">Отменено</p>
                <h2 class="mb-0">{{ $ordersCancelled }}</h2>
            </div></div>
    </div>

    <div class="md-grid md-grid-2 mb-4">
        <div class="card">
            <div class="card-header">Заявки по статусам</div>
            <div class="card-body">
                <canvas id="statusChart" height="220"></canvas>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Популярные категории</div>
            <div class="card-body">
                <canvas id="categoryChart" height="220"></canvas>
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
                    plugins: { legend: { labels: { color: '#cbd5e1' } } }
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
                        backgroundColor: 'rgba(52, 211, 153, 0.6)',
                        borderRadius: 8
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
                    }
                }
            });
        }
    </script>
@endsection
