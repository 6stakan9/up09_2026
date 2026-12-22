
<nav class="navbar-md">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">

        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-dot">М</span>
            <span class="brand-text">мастер<span>дом</span></span>
        </a>

        <ul class="nav md-nav-main align-items-center gap-1 my-0">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                   href="{{ route('home') }}">Главная</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                   href="{{ route('services.index') }}">Услуги</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('executors.*') ? 'active' : '' }}"
                   href="{{ route('executors.index') }}">Мастера</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('how') ? 'active' : '' }}"
                   href="{{ route('how') }}">О сервисе</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}"
                   href="{{ route('contacts') }}">Контакты</a>
            </li>
        </ul>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            @auth
                @php
                    $user = auth()->user();
                    $dashboardUrl = $user->isAdmin()
                        ? route('admin.dashboard')
                        : ($user->isCustomer()
                            ? route('customer.dashboard')
                            : route('executor.dashboard'));

                    $unreadCount = \App\Models\Notification::where('user_id', $user->id)
                        ->where('is_read', false)
                        ->count();
                @endphp

                <a class="btn btn-light-md btn-sm position-relative"
                   href="{{ route('notifications.index') }}">
                    Уведомления
                    <span id="notif-badge"
                          class="position-absolute top-0 start-100 translate-middle badge bg-danger {{ $unreadCount > 0 ? '' : 'd-none' }}">
                        {{ $unreadCount }}
                    </span>
                </a>

                <a class="btn btn-light-md btn-sm" href="{{ $dashboardUrl }}">
                    {{ $user->fio ?? $user->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">Выйти</button>
                </form>
            @else
                <a class="btn btn-light-md btn-sm" href="{{ route('login') }}">
                    Войти
                </a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">
                    Создать заявку ↗
                </a>
            @endauth
        </div>
    </div>
</nav>

@auth
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const badge = document.getElementById('notif-badge');
            if (!badge) return;

            async function refreshUnread() {
                try {
                    const response = await fetch(
                        '{{ route('notifications.unread_count') }}',
                        { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
                    );

                    if (!response.ok) return;

                    const data = await response.json();
                    const count = data.count ?? 0;

                    badge.textContent = count;
                    badge.classList.toggle('d-none', count === 0);
                } catch (error) {}
            }

            setInterval(refreshUnread, 15000);
        });
    </script>
@endauth
