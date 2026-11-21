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
