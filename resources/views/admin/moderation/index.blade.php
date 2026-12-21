@extends('layouts.admin')
@section('title', 'Модерация исполнителей')

@section('content')
    <h1 class="mb-4">Модерация исполнителей</h1>

    @php
        $renderExecutor = function ($ex, $actions) {
            echo '<div class="card mb-3"><div class="card-body d-flex gap-3 align-items-start">';
            if ($ex->avatar) {
                echo '<img src="' . asset('storage/' . $ex->avatar) . '" style="width:64px;height:64px;object-fit:cover;border-radius:12px;">';
            } else {
                echo '<div class="md-avatar">' . mb_substr($ex->fio, 0, 1) . '</div>';
            }
            echo '<div class="flex-grow-1">';
            echo '<h5 class="mb-1">' . e($ex->fio) . ' <small class="text-muted">' . e($ex->organization_name) . '</small></h5>';
            echo '<p class="small text-muted mb-1">' . e($ex->city) . ' · ' . e($ex->phone) . ' · ' . e($ex->email) . '</p>';
            echo '<p class="small mb-2">' . e($ex->description) . '</p>';
            if ($ex->moderation_comment) {
                echo '<p class="small text-danger">Причина: ' . e($ex->moderation_comment) . '</p>';
            }
            echo $actions;
            echo '</div></div></div>';
        };
    @endphp

    <h3>На модерации ({{ $pending->count() }})</h3>
    @forelse($pending as $ex)
        @php
            ob_start();
            echo '<form method="POST" action="' . route('admin.moderation.approve', $ex) . '" class="d-inline">';
            echo csrf_field();
            echo '<button class="btn btn-success btn-sm">Одобрить</button></form> ';
            echo '<form method="POST" action="' . route('admin.moderation.reject', $ex) . '" class="d-inline-flex gap-2 mt-2">';
            echo csrf_field();
            echo '<input type="text" name="comment" placeholder="Причина отказа" class="form-control form-control-sm" style="max-width:260px;" required>';
            echo '<button class="btn btn-danger btn-sm">Отклонить</button></form>';
            $actions = ob_get_clean();
            $renderExecutor($ex, $actions);
        @endphp
    @empty
        <p class="text-muted">Нет заявок на модерацию.</p>
    @endforelse

    <h3 class="mt-4">Одобренные ({{ $approved->count() }})</h3>
    @forelse($approved as $ex)
        @php
            ob_start();
            echo '<form method="POST" action="' . route('admin.moderation.suspend', $ex) . '" class="d-inline">';
            echo csrf_field();
            echo '<button class="btn btn-outline-warning btn-sm" onclick="return confirm(\'Приостановить деятельность?\')">Приостановить</button></form>';
            $actions = ob_get_clean();
            $renderExecutor($ex, $actions);
        @endphp
    @empty
        <p class="text-muted">Одобренных исполнителей нет.</p>
    @endforelse

    <h3 class="mt-4">Отклонённые ({{ $rejected->count() }})</h3>
    @forelse($rejected as $ex)
        @php
            ob_start();
            echo '<form method="POST" action="' . route('admin.moderation.approve', $ex) . '" class="d-inline">';
            echo csrf_field();
            echo '<button class="btn btn-success btn-sm">Одобрить всё равно</button></form>';
            $actions = ob_get_clean();
            $renderExecutor($ex, $actions);
        @endphp
    @empty
        <p class="text-muted">Отклонённых нет.</p>
    @endforelse

    <h3 class="mt-4">Приостановленные ({{ $suspended->count() }})</h3>
    @forelse($suspended as $ex)
        @php
            ob_start();
            echo '<form method="POST" action="' . route('admin.moderation.resume', $ex) . '" class="d-inline">';
            echo csrf_field();
            echo '<button class="btn btn-success btn-sm">Возобновить</button></form>';
            $actions = ob_get_clean();
            $renderExecutor($ex, $actions);
        @endphp
    @empty
        <p class="text-muted">Приостановленных нет.</p>
    @endforelse
@endsection
