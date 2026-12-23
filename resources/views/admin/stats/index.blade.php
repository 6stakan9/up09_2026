@extends('layouts.admin')
@section('title', 'Статистика платформы')

@section('content')
    <style>
        .admin-statistics-page{--p:#151515;--line:rgba(255,255,255,.14);--muted:#858585;--red:#d33b32;color:#f2f2ef;width:100%;max-width:none}
        .admin-statistics-page .stats-heading{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:28px}
        .admin-statistics-page .section-kicker{color:var(--muted);font:9px/1.5 monospace;letter-spacing:.14em;text-transform:uppercase;margin-bottom:8px}
        .admin-statistics-page .stats-title{margin:0;color:#f2f2ef;font-size:clamp(25px,3vw,38px);font-weight:800;letter-spacing:-.065em;line-height:.98}
        .admin-statistics-page .stats-period{min-width:190px;max-width:230px;background:var(--p);color:#f2f2ef;border:1px solid var(--line);border-radius:0;font-size:12px;padding:11px 36px 11px 13px}
        .admin-statistics-page .stats-period:focus{border-color:rgba(211,59,50,.8);box-shadow:0 0 0 2px rgba(211,59,50,.12)}
        .admin-statistics-page .stats-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:44px!important}
        .admin-statistics-page .stat-tile{position:relative;min-width:0;aspect-ratio:1/1;overflow:hidden;color:#f2f2ef;background:var(--p);border:1px solid var(--line);border-radius:0;box-shadow:none;transition:border-color .2s,background .2s,transform .2s}
        .admin-statistics-page .stat-tile:hover{background:#1b1b1b;border-color:rgba(255,255,255,.34);transform:translateY(-3px)}
        .admin-statistics-page .stat-tile:after{content:"";position:absolute;right:12px;bottom:-34px;width:105px;height:105px;border:1px solid rgba(255,255,255,.055);border-radius:50%;box-shadow:0 0 0 15px rgba(255,255,255,.018),0 0 0 30px rgba(255,255,255,.012);pointer-events:none}
        .admin-statistics-page .stat-tile .card-body{display:flex;flex-direction:column;justify-content:space-between;height:100%;padding:clamp(16px,1.6vw,23px)}
        .admin-statistics-page .stat-topline{display:flex;justify-content:space-between;align-items:center;gap:10px;color:var(--muted);font:9px/1.4 monospace;letter-spacing:.12em;text-transform:uppercase}
        .admin-statistics-page .stat-index{color:var(--red)}
        .admin-statistics-page .stat-label{max-width:150px;margin:auto 0 10px;color:#aaa;font-size:12px;line-height:1.45}
        .admin-statistics-page .stat-value{position:relative;z-index:1;margin:0;color:#f4f4f0;font-size:clamp(36px,4vw,58px);font-weight:800;letter-spacing:-.075em;line-height:.9;overflow-wrap:anywhere}
        .admin-statistics-page .stat-sub{position:relative;z-index:1;margin-top:12px;color:#999;font:10px/1.5 monospace}
        .admin-statistics-page .charts-heading{display:flex;justify-content:space-between;align-items:end;gap:16px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--line)}
        .admin-statistics-page .charts-heading h2{margin:0;color:#f2f2ef;font-size:21px;font-weight:800;letter-spacing:-.055em}
        .admin-statistics-page .charts-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;align-items:stretch;width:100%}
        .admin-statistics-page .chart-card{min-width:0;min-height:440px;aspect-ratio:1.45/1;display:flex;flex-direction:column;overflow:hidden;color:#f2f2ef;background:var(--p);border:1px solid var(--line);border-radius:0;box-shadow:none}
        .admin-statistics-page .chart-card .card-header{display:flex;justify-content:space-between;align-items:center;min-height:54px;padding:15px 19px;color:#f2f2ef;background:transparent;border-bottom:1px solid var(--line);font-size:12px;font-weight:700}
        .admin-statistics-page .chart-card .card-header span{color:var(--muted);font:9px monospace;letter-spacing:.12em}
        .admin-statistics-page .chart-card .card-body{display:flex;flex:1;min-height:0;padding:20px}
        .admin-statistics-page .chart-box{position:relative;flex:1;min-width:0;min-height:0;width:100%}
        .admin-statistics-page .chart-box canvas{max-width:100%}
        @media(min-width:1600px){.admin-statistics-page .stats-grid{grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.admin-statistics-page .stat-tile{aspect-ratio:1.18/1}.admin-statistics-page .chart-card{min-height:480px}}
        @media(max-width:1100px){.admin-statistics-page .stats-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.admin-statistics-page .charts-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-statistics-page .chart-card{min-height:380px}}
        @media(max-width:760px){.admin-statistics-page .stats-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.admin-statistics-page .charts-grid{grid-template-columns:1fr}.admin-statistics-page .chart-card{min-height:360px;aspect-ratio:auto}}
        @media(max-width:600px){.admin-statistics-page .stats-heading{align-items:stretch;flex-direction:column}.admin-statistics-page .stats-period{width:100%;max-width:none}.admin-statistics-page .stats-grid{gap:8px}.admin-statistics-page .stat-tile{aspect-ratio:1/1}.admin-statistics-page .stat-tile .card-body{padding:13px}.admin-statistics-page .stat-label{font-size:11px}.admin-statistics-page .stat-value{font-size:clamp(30px,9vw,43px)}.admin-statistics-page .chart-card{min-height:330px}.admin-statistics-page .chart-card .card-body{padding:12px}}
    </style>

    <div class="admin-statistics-page">
        <div class="stats-heading">
            <div>
                <div class="section-kicker">Админ-панель / Аналитика</div>
                <h1 class="stats-title">Статистика платформы</h1>
            </div>
            <form method="GET" class="d-flex gap-2">
                <select name="period" class="form-select stats-period" onchange="this.form.submit()">
                    <option value="all" @selected($period === 'all')>Весь период</option>
                    <option value="month" @selected($period === 'month')>Текущий месяц</option>
                    <option value="3m" @selected($period === '3m')>Последние 3 месяца</option>
                    <option value="6m" @selected($period === '6m')>Последние 6 месяцев</option>
                    <option value="year" @selected($period === 'year')>Текущий год</option>
                </select>
            </form>
        </div>

        <div class="stats-grid">
            @php
                $statTiles = [
                    ['Аудитория', 'Заказчиков', $customersCount, null],
                    ['Аудитория', 'Исполнителей', $executorsCount, 'Модерацию прошли: '.$approvedExecutors],
                    ['Заявки', 'Заявок за период', $ordersTotal, null],
                    ['Качество', 'Средний рейтинг', '★ '.$avgRating, null],
                    ['Заявки', 'Открытых заявок', $ordersOpen, null],
                    ['Заказы', 'Активных заказов', $ordersActive, null],
                    ['Заказы', 'Завершено', $ordersCompleted, null],
                    ['Заказы', 'Отменено', $ordersCancelled, null],
                ];
            @endphp
            @foreach($statTiles as $index => $tile)
                <div class="card stat-tile">
                    <div class="card-body">
                        <div class="stat-topline">
                            <span>{{ $tile[0] }}</span>
                            <span class="stat-index">{{ sprintf('%02d', $index + 1) }} / 08</span>
                        </div>
                        <div>
                            <p class="stat-label">{{ $tile[1] }}</p>
                            <h2 class="stat-value">{{ $tile[2] }}</h2>
                            @if($tile[3])
                                <div class="stat-sub">{{ $tile[3] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="charts-heading">
            <div>
                <div class="section-kicker">Визуальная аналитика</div>
                <h2>Показатели платформы</h2>
            </div>
            <span class="section-kicker mb-0">ДАННЫЕ / {{ now()->format('d.m.Y') }}</span>
        </div>

        <div class="charts-grid">
            <div class="card chart-card">
                <div class="card-header">Заявки по статусам <span>01 / STATUS</span></div>
                <div class="card-body"><div class="chart-box"><canvas id="statusChart"></canvas></div></div>
            </div>
            <div class="card chart-card">
                <div class="card-header">Популярные категории <span>02 / CATEGORIES</span></div>
                <div class="card-body"><div class="chart-box"><canvas id="categoryChart"></canvas></div></div>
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
                        backgroundColor: ['#38bdf8', '#f59e0b', '#10b981', '#a78bfa', '#34d399', '#d33b32'],
                        borderColor: '#151515',
                        borderWidth: 3,
                        hoverOffset: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#929292',
                                boxWidth: 9,
                                boxHeight: 9,
                                padding: 14,
                                font: { size: 10 }
                            }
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
                        backgroundColor: 'rgba(211,59,50,0.82)',
                        hoverBackgroundColor: '#ef5147',
                        borderRadius: 0,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            ticks: { color: '#929292', maxRotation: 0, autoSkip: true, font: { size: 9 } },
                            grid: { display: false },
                            border: { color: 'rgba(255,255,255,.12)' }
                        },
                        y: {
                            ticks: { color: '#929292', precision: 0, font: { size: 9 } },
                            grid: { color: 'rgba(255,255,255,.07)' },
                            border: { display: false },
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
@endsection
