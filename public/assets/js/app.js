/* Comportamientos mínimos: menús, confirmaciones y visor de imágenes. Sin dependencias. */
(function () {
    'use strict';

    // Botones que abren/cierran un menú (menú público y barra lateral del panel)
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.querySelector(btn.getAttribute('data-toggle'));
            if (!target) { return; }
            var open = target.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    // Confirmación antes de acciones destructivas
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!window.confirm(form.getAttribute('data-confirm'))) { ev.preventDefault(); }
        });
    });

    // Visor simple de imágenes de la galería
    document.querySelectorAll('a[data-lightbox]').forEach(function (link) {
        link.addEventListener('click', function (ev) {
            ev.preventDefault();
            var overlay = document.createElement('div');
            overlay.className = 'lightbox';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-label', 'Imagen ampliada');
            var img = document.createElement('img');
            img.src = link.href;
            img.alt = link.querySelector('img') ? link.querySelector('img').alt : '';
            overlay.appendChild(img);
            function close() {
                overlay.remove();
                document.removeEventListener('keydown', onKey);
            }
            function onKey(e) { if (e.key === 'Escape') { close(); } }
            overlay.addEventListener('click', close);
            document.addEventListener('keydown', onKey);
            document.body.appendChild(overlay);
        });
    });

    // Sombra del encabezado al desplazarse
    var header = document.getElementById('site-header');
    if (header) {
        var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 8); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Cierra el menú móvil al elegir una opción
    document.querySelectorAll('.main-nav a').forEach(function (a) {
        a.addEventListener('click', function () {
            var nav = document.getElementById('menu-principal');
            var btn = document.querySelector('.nav-toggle');
            if (nav) { nav.classList.remove('open'); }
            if (btn) { btn.setAttribute('aria-expanded', 'false'); }
        });
    });

    // Aparición suave al hacer scroll (si falla o no hay soporte, todo queda visible)
    var items = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el, i) {
            el.classList.add('will-reveal');
            el.style.transitionDelay = (i % 4) * 70 + 'ms';
            io.observe(el);
        });
    }
})();

// Visor de galería: teclado, flechas, deslizar y cierre con clic fuera
(function () {
    var links = [].slice.call(document.querySelectorAll('[data-gallery] a'));
    if (!links.length) { return; }
    var lb = document.createElement('div');
    lb.className = 'lb'; lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true'); lb.setAttribute('aria-label', 'Visor de fotografías');
    lb.innerHTML = '<span class="lb-num"></span><button type="button" class="lb-close" aria-label="Cerrar">&times;</button>' +
        '<button type="button" class="lb-prev" aria-label="Anterior">&#8249;</button><img class="lb-img" alt="">' +
        '<button type="button" class="lb-next" aria-label="Siguiente">&#8250;</button><p class="lb-cap"></p>';
    document.body.appendChild(lb);
    var img = lb.querySelector('.lb-img'), cap = lb.querySelector('.lb-cap'), num = lb.querySelector('.lb-num');
    var cur = 0, last = null, x0 = null;
    function show(i) {
        cur = (i + links.length) % links.length;
        var a = links[cur];
        img.src = a.href; img.alt = a.querySelector('img').alt;
        cap.textContent = a.getAttribute('data-caption') || '';
        num.textContent = (cur + 1) + ' / ' + links.length;
    }
    function open(i) { last = document.activeElement; show(i); lb.classList.add('open'); document.body.style.overflow = 'hidden'; lb.querySelector('.lb-close').focus(); }
    function close() { lb.classList.remove('open'); document.body.style.overflow = ''; if (last) { last.focus(); } }
    links.forEach(function (a, i) { a.addEventListener('click', function (e) { e.preventDefault(); open(i); }); });
    lb.querySelector('.lb-close').addEventListener('click', close);
    lb.querySelector('.lb-prev').addEventListener('click', function () { show(cur - 1); });
    lb.querySelector('.lb-next').addEventListener('click', function () { show(cur + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) { close(); } });
    document.addEventListener('keydown', function (e) {
        if (!lb.classList.contains('open')) { return; }
        if (e.key === 'Escape') { close(); } else if (e.key === 'ArrowLeft') { show(cur - 1); } else if (e.key === 'ArrowRight') { show(cur + 1); }
    });
    lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
        if (x0 === null) { return; }
        var dx = e.changedTouches[0].clientX - x0; x0 = null;
        if (Math.abs(dx) > 50) { show(cur + (dx < 0 ? 1 : -1)); }
    });
})();
