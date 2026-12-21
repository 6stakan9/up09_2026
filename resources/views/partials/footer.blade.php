<footer class="md-footer mt-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="brand d-flex align-items-center gap-2">
                    <span style="width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#FFC933,#C88E00);color:#0B0C0F;font-weight:900;display:inline-flex;align-items:center;justify-content:center;">М</span>
                    мастер<span>дом</span>
                </div>
                <p class="small mb-0 mt-2">Drive with confidence. Платформа проверенных мастеров.</p>
            </div>
            <div class="d-flex gap-4">
                <a href="{{ route('how') }}">О сервисе</a>
                <a href="{{ route('contacts') }}">Поддержка</a>
                <a href="{{ route('executors.index') }}">Мастера</a>
            </div>
        </div>
        <hr class="my-3">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; {{ date('Y') }} МАСТЕРДОМ</span>
            <span>LARAVEL · BOOTSTRAP 6</span>
        </div>
    </div>
</footer>
