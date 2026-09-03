/**
 * T2 Network & Studios — Interacciones de frontend
 * Solo mejoras de experiencia: sin dependencias externas.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Navbar dinámica al hacer scroll ---------- */
    var header = document.getElementById('site-header');
    var lastToggle = false;

    function updateHeaderState() {
        var scrolled = window.scrollY > 12;
        if (scrolled !== lastToggle) {
            header.classList.toggle('is-scrolled', scrolled);
            lastToggle = scrolled;
        }
    }

    if (header) {
        updateHeaderState();
        window.addEventListener('scroll', updateHeaderState, { passive: true });
    }

    /* ---------- Menú móvil ---------- */
    var navToggle = document.getElementById('nav-toggle');
    var mainNav = document.getElementById('main-nav');
    var menuIcon = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>';
    var closeIcon = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>';

    function closeMenu() {
        if (!mainNav || !navToggle) return;
        mainNav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Abrir menú');
        navToggle.innerHTML = menuIcon;
        document.body.style.overflow = '';
    }

    function openMenu() {
        if (!mainNav || !navToggle) return;
        mainNav.classList.add('is-open');
        navToggle.setAttribute('aria-expanded', 'true');
        navToggle.setAttribute('aria-label', 'Cerrar menú');
        navToggle.innerHTML = closeIcon;
        document.body.style.overflow = 'hidden';
    }

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.contains('is-open');
            if (isOpen) { closeMenu(); } else { openMenu(); }
        });

        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) closeMenu();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeMenu();
        });
    }

    /* ---------- Smooth scrolling con offset del header ---------- */
    var navAnchors = document.querySelectorAll('a[href^="#"]');
    navAnchors.forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var id = anchor.getAttribute('href');
            if (!id || id.length < 2) return;
            var target = document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            history.pushState(null, '', id);
        });
    });

    /* ---------- Resaltado del enlace activo en la navegación ---------- */
    var navLinks = Array.prototype.slice.call(document.querySelectorAll('.main-nav a[href^="#"]'));
    var navSections = navLinks
        .map(function (link) { return document.querySelector(link.getAttribute('href')); })
        .filter(Boolean);

    function updateActiveLink() {
        var scrollPos = window.scrollY + (header ? header.offsetHeight : 0) + 24;
        var currentId = null;

        navSections.forEach(function (section) {
            if (section.offsetTop <= scrollPos) {
                currentId = '#' + section.id;
            }
        });

        navLinks.forEach(function (link) {
            link.classList.toggle('is-active', link.getAttribute('href') === currentId);
        });
    }

    if (navSections.length) {
        updateActiveLink();
        window.addEventListener('scroll', updateActiveLink, { passive: true });
    }

    /* ---------- Animaciones al aparecer las secciones (Intersection Observer) ---------- */
    var revealEls = document.querySelectorAll('[data-reveal]');

    revealEls.forEach(function (el) {
        var delay = el.getAttribute('data-reveal-delay');
        if (delay) el.style.setProperty('--rd', delay);
    });

    if ('IntersectionObserver' in window && !reduceMotion) {
        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -8% 0px' }
        );

        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        // Sin soporte para IntersectionObserver o con "reduce motion": mostrar todo directamente.
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ---------- Botón volver arriba ---------- */
    var backToTop = document.getElementById('back-to-top');

    if (backToTop) {
        function toggleBackToTop() {
            backToTop.classList.toggle('is-visible', window.scrollY > 560);
        }

        toggleBackToTop();
        window.addEventListener('scroll', toggleBackToTop, { passive: true });

        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }
})();
