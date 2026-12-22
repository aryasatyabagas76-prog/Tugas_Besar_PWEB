/*
 * Slider hero: berganti otomatis, berhenti saat kursor di atasnya,
 * titik navigasi bisa diklik, dan bisa digeser di HP.
 */
(function () {
    'use strict';

    const INTERVAL = 6000;

    document.querySelectorAll('[data-slider]').forEach(function (root) {
        const slides = root.querySelectorAll('.slide');
        const dots = root.querySelectorAll('.hero-dot');
        if (slides.length < 2) return;

        let aktif = 0;
        let timer = null;
        let x0 = null;

        function tampil(n) {
            aktif = (n + slides.length) % slides.length;
            slides.forEach((s, k) => s.classList.toggle('aktif', k === aktif));
            dots.forEach((d, k) => d.classList.toggle('aktif', k === aktif));
        }

        function mulai() {
            stop();
            timer = setInterval(() => tampil(aktif + 1), INTERVAL);
        }

        function stop() {
            clearInterval(timer);
        }

        dots.forEach((d, k) => d.addEventListener('click', function () {
            tampil(k);
            mulai();
        }));

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', mulai);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', mulai);

        root.addEventListener('touchstart', function (e) {
            x0 = e.touches[0].clientX;
        }, { passive: true });

        root.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 40) {
                tampil(dx < 0 ? aktif + 1 : aktif - 1);
                mulai();
            }
            x0 = null;
        }, { passive: true });

        mulai();
    });
})();