@extends('layouts.app')
@section('title', 'Регистрация')

@section('content')
    <div class="auth-page auth-page-register">
        <div class="auth-layout auth-layout-register">
            <section class="auth-form-panel auth-register-panel">
                <div class="auth-eyebrow">
                    <span>АККАУНТ / 02</span>
                    <span>СТАРТ НА ПЛАТФОРМЕ</span>
                </div>

                <div class="auth-form-heading">
                    <span class="auth-kicker">ДАВАЙТЕ ЗНАКОМИТЬСЯ</span>
                    <h1>СОЗДАЙТЕ<br>АККАУНТ<span>.</span></h1>
                    <p>Заполните основные данные. Тип аккаунта можно выбрать прямо здесь.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="auth-form">
                    @csrf

                    <div class="auth-register-grid">
                        <div class="auth-field">
                            <label for="fio">ФИО <span>*</span></label>
                            <input id="fio" type="text" name="fio" value="{{ old('fio') }}"
                                   class="form-control" autocomplete="name"
                                   placeholder="Иванов Иван Иванович" required>
                        </div>

                        <div class="auth-field">
                            <label for="login">ЛОГИН <span>*</span></label>
                            <input id="login" type="text" name="login" value="{{ old('login') }}"
                                   class="form-control" autocomplete="username"
                                   placeholder="Придумайте логин" required>
                        </div>

                        <div class="auth-field">
                            <label for="phone">ТЕЛЕФОН <span>*</span></label>
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control"
                                autocomplete="tel"
                                inputmode="numeric"
                                placeholder="8 (___) ___-__-__"
                                maxlength="18"
                                required
                            >
                            <input type="hidden" name="phone_digits" id="phone_digits" value="{{ old('phone') }}">
                        </div>

                        <div class="auth-field">
                            <label for="email">EMAIL <span>*</span></label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   class="form-control" autocomplete="email"
                                   placeholder="name@example.com" required>
                        </div>

                        <div class="auth-field">
                            <label for="city">ГОРОД <span>*</span></label>
                            <input id="city" type="text" name="city" value="{{ old('city') }}"
                                   class="form-control" autocomplete="address-level2"
                                   placeholder="Ваш город" required>
                        </div>

                        <div class="auth-field">
                            <label for="register-password">ПАРОЛЬ <span>*</span></label>
                            <input id="register-password" type="password" name="password"
                                   class="form-control" autocomplete="new-password"
                                   placeholder="Создайте пароль" required>
                        </div>

                        <div class="auth-field">
                            <label for="password-confirmation">ПОВТОРИТЕ ПАРОЛЬ <span>*</span></label>
                            <input id="password-confirmation" type="password" name="password_confirmation"
                                   class="form-control" autocomplete="new-password"
                                   placeholder="Введите пароль ещё раз" required>
                        </div>

                        <div class="auth-field auth-field-wide auth-role-field">
                            <label for="roleSelect">ТИП АККАУНТА <span>*</span></label>
                            <select name="role" id="roleSelect" class="form-select" required>
                                <option value="customer" @selected(old('role', 'customer') === 'customer')>Заказчик — ищу специалиста</option>
                                <option value="executor" @selected(old('role') === 'executor')>Исполнитель — предлагаю услуги</option>
                            </select>
                        </div>

                        <div id="executorFields" class="auth-executor-fields auth-field-wide" hidden>
                            <div class="auth-extra-heading">
                                <span>ДАННЫЕ ИСПОЛНИТЕЛЯ</span>
                                <span>ДОПОЛНИТЕЛЬНО</span>
                            </div>

                            <div class="auth-register-grid auth-register-grid-extra">
                                <div class="auth-field auth-field-wide">
                                    <label for="organization_name">НАЗВАНИЕ ОРГАНИЗАЦИИ</label>
                                    <input id="organization_name" type="text" name="organization_name"
                                           value="{{ old('organization_name') }}"
                                           class="form-control" placeholder="Название, если есть">
                                </div>

                                <div class="auth-field auth-field-wide">
                                    <label for="primary_category_id">ОСНОВНАЯ КАТЕГОРИЯ <span>*</span></label>
                                    <select name="primary_category_id" id="primary_category_id" class="form-select">
                                        <option value="">Выберите направление</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" @selected(old('primary_category_id') == $cat->id)>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="auth-rules auth-field-wide">
                            <label class="auth-check-label" for="rules">
                                <input type="checkbox" name="rules" value="1" id="rules"
                                       @checked(old('rules')) required>
                                <span>Согласен с правилами платформы <b>*</b></span>
                            </label>
                        </div>
                    </div>

                    <div class="auth-register-actions">
                        <button type="submit" class="auth-submit">
                            <span>СОЗДАТЬ АККАУНТ</span>
                            <span class="auth-submit-arrow">↗</span>
                        </button>
                        <div class="auth-switch">
                            <span>Уже зарегистрированы?</span>
                            <a href="{{ route('login') }}">Войти <span>↗</span></a>
                        </div>
                    </div>
                </form>

                <div class="auth-panel-index">MD / CREATE ACCOUNT</div>
            </section>

            <aside class="auth-aside auth-aside-register">
                <div class="auth-aside-topline">
                    <span>МД / 02</span>
                    <span>НАЧНИТЕ СЕГОДНЯ</span>
                </div>

                <div class="auth-aside-copy">
                    <span class="auth-aside-kicker">ВАШЕ МЕСТО НА ПЛАТФОРМЕ</span>
                    <h2>ИДЕИ<br>СТАНОВЯТСЯ<br><span>РЕЗУЛЬТАТОМ.</span></h2>
                    <p>Заказывайте услуги или находите новых клиентов. МастерДом помогает обеим сторонам встретиться.</p>
                </div>

                <div class="auth-aside-bottom">
                    <span>ОДНА ПЛАТФОРМА — ДВЕ СТОРОНЫ</span>
                    <span>↗</span>
                </div>
            </aside>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleSelect = document.getElementById('roleSelect');
            const executorFields = document.getElementById('executorFields');

            if (!roleSelect || !executorFields) return;

            function updateExecutorFields() {
                const isExecutor = roleSelect.value === 'executor';
                executorFields.hidden = !isExecutor;
                executorFields.setAttribute('aria-hidden', String(!isExecutor));

                const catSelect = document.getElementById('primary_category_id');
                if (catSelect) catSelect.required = isExecutor;
            }

            roleSelect.addEventListener('change', updateExecutorFields);
            updateExecutorFields();
        });

        document.addEventListener('DOMContentLoaded', function () {
            const phoneInput = document.getElementById('phone');
            const phoneDigits = document.getElementById('phone_digits');

            if (!phoneInput) return;

            function formatPhone(value) {
                let digits = value.replace(/\D/g, '');

                // нормализуем первую цифру: 7 или 8 -> 8
                if (digits.startsWith('7')) {
                    digits = '8' + digits.slice(1);
                }

                // если пользователь стёр всё — пусто
                if (!digits) return '';

                // максимум 11 цифр (8 + 10 цифр номера)
                digits = digits.slice(0, 11);

                // если первая цифра не 8 и не 7 — подставляем 8 спереди
                if (!digits.startsWith('8') && !digits.startsWith('7')) {
                    digits = '8' + digits;
                    digits = digits.slice(0, 11);
                }

                let result = '+7';
                if (digits.startsWith('8')) {
                    result = '8';
                    digits = digits.slice(1);
                }

                const p1 = digits.slice(0, 3);
                const p2 = digits.slice(3, 6);
                const p3 = digits.slice(6, 8);
                const p4 = digits.slice(8, 10);

                let out = result;
                if (p1) out += ' (' + p1;
                if (p1.length === 3) out += ')';
                if (p2) out += ' ' + p2;
                if (p3) out += '-' + p3;
                if (p4) out += '-' + p4;

                return out;
            }

            function syncDigits() {
                if (!phoneDigits) return;
                phoneDigits.value = phoneInput.value.replace(/\D/g, '');
            }

            phoneInput.addEventListener('input', function () {
                const formatted = formatPhone(phoneInput.value);
                phoneInput.value = formatted;
                syncDigits();
            });

            phoneInput.addEventListener('focus', function () {
                if (!phoneInput.value) {
                    phoneInput.value = '8 (';
                    syncDigits();
                }
            });

            // при загрузке, если old('phone') уже есть — отформатируем
            if (phoneInput.value) {
                phoneInput.value = formatPhone(phoneInput.value);
            }
            syncDigits();
        });
    </script>
@endsection
