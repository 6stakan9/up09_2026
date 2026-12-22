<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"
           href="{{ route('customer.dashboard') }}">Дашборд</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.orders.index', 'customer.orders.show', 'customer.orders.edit') ? 'active' : '' }}"
           href="{{ route('customer.orders.index') }}">Мои заявки</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.orders.create') ? 'active' : '' }}"
           href="{{ route('customer.orders.create') }}">Создать заявку</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.appeals.*') ? 'active' : '' }}"
           href="{{ route('customer.appeals.index') }}">Обращения</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}"
           href="{{ route('customer.profile.edit') }}">Профиль</a>
    </li>
</ul>
