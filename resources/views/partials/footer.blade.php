
<footer class="md-footer">
    <div class="container">

        <div class="footer-main">
            <div class="footer-brand-block">
                <a href="{{ route('home') }}" class="brand">
                    <span class="footer-brand-mark">М</span>
                    мастер<span>дом</span>
                </a>

                <p>
                    Платформа, которая соединяет<br>
                    людей и профессионалов.
                </p>
            </div>

            <div class="footer-column">
                <span class="footer-heading">НАВИГАЦИЯ</span>
                <a href="{{ route('home') }}">Главная</a>
                <a href="{{ route('services.index') }}">Услуги</a>
                <a href="{{ route('executors.index') }}">Исполнители</a>
            </div>

            <div class="footer-column">
                <span class="footer-heading">ИНФОРМАЦИЯ</span>
                <a href="{{ route('how') }}">О сервисе</a>
                <a href="{{ route('contacts') }}">Контакты</a>
            </div>

            <div class="footer-number">
                МД<span>.</span>
                <small>ВАШ ПРОЕКТ НАЧИНАЕТСЯ ЗДЕСЬ</small>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} МАСТЕРДОМ</span>
            <span>ПЛАТФОРМА УСЛУГ</span>
            <a href="{{ route('home') }}">ВВЕРХ ↑</a>
        </div>
    </div>
</footer>
