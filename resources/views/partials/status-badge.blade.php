@php
    $map = [
        // Заказы
        'open' => ['Открыта', 'bg-primary'],
        'choosing' => ['Выбор исполнителя', 'bg-info text-dark'],
        'in_progress' => ['В работе', 'bg-warning text-dark'],
        'on_review' => ['На проверке', 'bg-secondary'],
        'completed' => ['Завершена', 'bg-success'],
        'cancelled' => ['Отменена', 'bg-danger'],

        // Этапы
        'planned' => ['Запланирован', 'bg-secondary'],
        'done' => ['Выполнен', 'bg-success'],
        'rework' => ['На доработке', 'bg-danger'],

        // Предложения
        'pending' => ['Ожидает рассмотрения', 'bg-warning text-dark'],
        'accepted' => ['Принято', 'bg-success'],
        'rejected' => ['Отклонено', 'bg-danger'],
        'withdrawn' => ['Отозвано', 'bg-secondary'],

        // Обращения
        'closed' => ['Закрыто', 'bg-success'],

        // Модерация
        'none' => ['Не отправлен', 'bg-secondary'],
        'approved' => ['Одобрен', 'bg-success'],
    ];

    $label = $map[$status][0] ?? $status;
    $class = $map[$status][1] ?? 'bg-secondary';
@endphp
<span class="badge {{ $class }}">{{ $label }}</span>
