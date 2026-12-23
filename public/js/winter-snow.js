(() => {
    'use strict';

    if (window.masterdomWinterSnowLoaded) return;
    window.masterdomWinterSnowLoaded = true;

    const canvas = document.createElement('canvas');
    canvas.id = 'winter-snow-canvas';
    canvas.setAttribute('aria-hidden', 'true');

    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');

    if (!ctx) return;

    const CELL = 4;

    let width = window.innerWidth;
    let height = window.innerHeight;
    let pixelRatio = 1;

    let columns = 0;
    let snow = new Float32Array(0);
    let flakes = [];

    let lastFrame = 0;
    let running = false;
    let smoothTimer = 0;

    const isMobile = window.innerWidth <= 768;

    const random = (min, max) =>
        Math.random() * (max - min) + min;

    const clamp = (value, min, max) =>
        Math.max(min, Math.min(max, value));

    // ==========================================
    // КУРСОР ДЛЯ РАСЧИСТКИ СНЕГА
    // ==========================================

    const pointer = {
        x: -1000,
        y: -1000,
        active: false,
        pressed: false
    };

    window.addEventListener('pointermove', event => {
        if (event.pointerType === 'touch') return;

        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
    });

    window.addEventListener('pointerdown', event => {
        if (event.pointerType === 'touch') return;

        pointer.pressed = true;
    });

    window.addEventListener('pointerup', () => {
        pointer.pressed = false;
    });

    window.addEventListener('pointerleave', () => {
        pointer.active = false;
        pointer.pressed = false;
    });

    window.addEventListener('blur', () => {
        pointer.active = false;
        pointer.pressed = false;
    });

    // ==========================================
    // СНЕЖИНКИ
    // ==========================================

    function createFlake(initial = false) {
        return {
            x: random(0, width),
            y: initial ? random(0, height) : random(-40, -5),

            radius: random(0.7, 2.3),
            speed: random(24, 66),

            drift: random(-10, 10),
            phase: random(0, Math.PI * 2),
            sway: random(0.5, 1.7),

            alpha: random(0.3, 0.85)
        };
    }

    function createFlakes() {
        const amount = Math.min(
            isMobile ? 55 : 145,
            Math.max(30, Math.round(width / 13))
        );

        flakes = Array.from(
            { length: amount },
            () => createFlake(true)
        );
    }

    // ==========================================
    // НАЧАЛЬНЫЕ СУГРОБЫ
    // ==========================================

    function seedSnowdrifts() {
        const moundCount = Math.max(
            5,
            Math.round(width / 260)
        );

        for (let i = 0; i < moundCount; i++) {
            const center = random(0, columns);
            const radius = random(3, 11);
            const peak = random(2, 6);

            for (
                let j = Math.max(0, Math.floor(center - radius * 2));
                j < Math.min(columns, Math.ceil(center + radius * 2));
                j++
            ) {
                const distance = (j - center) / radius;

                snow[j] += peak * Math.exp(
                    -distance * distance * 1.5
                );
            }
        }
    }

    // ==========================================
    // РАЗМЕРЫ CANVAS
    // ==========================================

    function resizeCanvas() {
        const oldSnow = snow;
        const oldColumns = columns;

        width = window.innerWidth;
        height = window.innerHeight;

        pixelRatio = Math.min(
            window.devicePixelRatio || 1,
            1.5
        );

        canvas.width = Math.round(width * pixelRatio);
        canvas.height = Math.round(height * pixelRatio);

        ctx.setTransform(
            pixelRatio,
            0,
            0,
            pixelRatio,
            0,
            0
        );

        columns = Math.ceil(width / CELL) + 1;
        snow = new Float32Array(columns);

        if (oldColumns > 0) {
            for (let i = 0; i < columns; i++) {
                const oldIndex =
                    (i / (columns - 1)) * (oldColumns - 1);

                const left = Math.floor(oldIndex);
                const right = Math.min(
                    oldColumns - 1,
                    left + 1
                );

                const fraction = oldIndex - left;

                snow[i] =
                    oldSnow[left] * (1 - fraction) +
                    oldSnow[right] * fraction;
            }
        } else {
            seedSnowdrifts();
        }

        createFlakes();
        drawScene();
    }

    // ==========================================
    // НАКОПЛЕНИЕ СНЕГА
    // ==========================================

    function getSnowHeight(x) {
        const index = clamp(
            Math.floor(x / CELL),
            0,
            columns - 1
        );

        return snow[index];
    }

    function depositSnow(x, amount) {
        const center = Math.floor(x / CELL);

        const radius = Math.floor(random(2, 5));
        const mass = amount * random(0.8, 1.5);

        for (
            let i = Math.max(0, center - radius);
            i <= Math.min(columns - 1, center + radius);
            i++
        ) {
            const distance = (i - center) / radius;

            const influence = Math.exp(
                -distance * distance * 1.8
            );

            const existingSnow = 1 + snow[i] / 65 * 0.35;

            snow[i] = Math.min(
                isMobile ? 45 : 75,
                snow[i] + mass * influence * existingSnow
            );
        }
    }

    // ==========================================
    // РАСЧИСТКА СНЕГА КУРСОРОМ
    // ==========================================

    function clearSnowWithCursor() {
        if (!pointer.active) return;

        // Радиус действия курсора.
        const brushRadius = pointer.pressed ? 55 : 38;

        // Скорость расчистки.
        const clearingSpeed = pointer.pressed ? 5 : 2.5;

        const center = Math.floor(pointer.x / CELL);
        const radius = Math.ceil(brushRadius / CELL);

        for (
            let i = Math.max(0, center - radius);
            i <= Math.min(columns - 1, center + radius);
            i++
        ) {
            const snowHeight = snow[i];

            if (snowHeight <= 0.1) continue;

            const x = i * CELL;
            const distanceX = Math.abs(x - pointer.x);

            if (distanceX > brushRadius) continue;

            // Высота поверхности сугроба в этой точке.
            const surfaceY = height - snowHeight;

            // Курсор должен находиться рядом со снегом
            // или непосредственно внутри сугроба.
            const touchingSnow =
                pointer.y >= surfaceY - 25 &&
                pointer.y <= height + 10;

            if (!touchingSnow) continue;

            // Чем ближе к центру курсора, тем сильнее очистка.
            const strength = 1 - distanceX / brushRadius;

            const removal =
                clearingSpeed * Math.pow(strength, 1.5);

            snow[i] = Math.max(
                0,
                snow[i] - removal
            );
        }
    }

    // ==========================================
    // СГЛАЖИВАНИЕ СУГРОБОВ
    // ==========================================

    function smoothSnow() {
        const next = new Float32Array(columns);

        for (let i = 0; i < columns; i++) {
            const left = snow[Math.max(0, i - 1)];
            const right = snow[Math.min(columns - 1, i + 1)];

            next[i] =
                snow[i] * 0.78 +
                left * 0.11 +
                right * 0.11;
        }

        snow = next;
    }

    // ==========================================
    // ОТРИСОВКА СУГРОБОВ
    // ==========================================

    function drawSnowdrift() {
        ctx.save();

        const gradient = ctx.createLinearGradient(
            0,
            height - 90,
            0,
            height
        );

        gradient.addColorStop(0, '#ffffff');
        gradient.addColorStop(0.35, '#f4f8fc');
        gradient.addColorStop(1, '#dce7f2');

        ctx.beginPath();

        ctx.moveTo(0, height);
        ctx.lineTo(0, height - snow[0]);

        for (let i = 1; i < columns; i++) {
            const prevX = (i - 1) * CELL;
            const currentX = Math.min(width, i * CELL);

            const prevY = height - snow[i - 1];
            const currentY = height - snow[i];

            ctx.quadraticCurveTo(
                prevX,
                prevY,
                (prevX + currentX) / 2,
                (prevY + currentY) / 2
            );
        }

        ctx.lineTo(width, height - snow[columns - 1]);
        ctx.lineTo(width, height);

        ctx.closePath();

        ctx.fillStyle = gradient;

        ctx.shadowColor = 'rgba(125, 155, 190, 0.2)';
        ctx.shadowBlur = 12;
        ctx.shadowOffsetY = -2;

        ctx.fill();

        ctx.shadowBlur = 0;
        ctx.shadowOffsetY = 0;

        ctx.beginPath();
        ctx.moveTo(0, height - snow[0]);

        for (let i = 1; i < columns; i++) {
            const prevX = (i - 1) * CELL;
            const currentX = Math.min(width, i * CELL);

            const prevY = height - snow[i - 1];
            const currentY = height - snow[i];

            ctx.quadraticCurveTo(
                prevX,
                prevY,
                (prevX + currentX) / 2,
                (prevY + currentY) / 2
            );
        }

        ctx.strokeStyle = 'rgba(255, 255, 255, 0.95)';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        ctx.restore();
    }

    // ==========================================
    // ДВИЖЕНИЕ СНЕЖИНОК
    // ==========================================

    function updateFlakes(delta) {
        for (const flake of flakes) {
            flake.phase += delta * flake.sway;

            flake.x += (
                flake.drift +
                Math.sin(flake.phase) * 9
            ) * delta;

            flake.y += flake.speed * delta;

            const snowHeight = getSnowHeight(flake.x);
            const ground = height - snowHeight;

            if (flake.y + flake.radius >= ground) {
                depositSnow(flake.x, random(0.8, 1.7));

                Object.assign(
                    flake,
                    createFlake(false)
                );

                continue;
            }

            ctx.beginPath();

            ctx.arc(
                flake.x,
                flake.y,
                flake.radius,
                0,
                Math.PI * 2
            );

            ctx.fillStyle =
                `rgba(245, 249, 255, ${flake.alpha})`;

            ctx.fill();
        }
    }

    // ==========================================
    // ОБЩАЯ ОТРИСОВКА
    // ==========================================

    function drawScene() {
        ctx.clearRect(0, 0, width, height);
        drawSnowdrift();
    }

    function animate(timestamp) {
        if (!running || document.hidden) return;

        const delta = lastFrame
            ? Math.min((timestamp - lastFrame) / 1000, 0.05)
            : 0;

        lastFrame = timestamp;

        ctx.clearRect(0, 0, width, height);

        // Расчищаем снег под курсором.
        clearSnowWithCursor();

        // Рисуем сугробы и падающие снежинки.
        drawSnowdrift();
        updateFlakes(delta);

        smoothTimer += delta;

        if (smoothTimer >= 0.3) {
            smoothSnow();
            smoothTimer = 0;
        }

        requestAnimationFrame(animate);
    }

    // ==========================================
    // ЗАПУСК
    // ==========================================

    function startAnimation() {
        if (running) return;

        running = true;
        lastFrame = 0;

        requestAnimationFrame(animate);
    }

    function stopAnimation() {
        running = false;
        lastFrame = 0;
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopAnimation();
        } else {
            startAnimation();
        }
    });

    window.addEventListener('resize', resizeCanvas, {
        passive: true
    });

    resizeCanvas();
    startAnimation();

})();
