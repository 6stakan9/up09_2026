<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('executor.dashboard') ? 'active' : '' }}"
           href="{{ route('executor.dashboard') }}">Дашборд</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('executor.profile.*') ? 'active' : '' }}"
           href="{{ route('executor.profile.show') }}">Профиль</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('executor.services.*') ? 'active' : '' }}"
           href="{{ route('executor.services.index') }}">Услуги</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('executor.orders.available', 'executor.orders.show_available') ? 'active' : '' }}"
           href="{{ route('executor.orders.available') }}">Доступные заявки</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('executor.orders.my', 'executor.orders.show_my') ? 'active' : '' }}"
           href="{{ route('executor.orders.my') }}">Мои заказы</a>
    </li>
</ul>
