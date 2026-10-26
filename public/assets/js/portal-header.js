(function () {
    var header = document.querySelector('[data-biro-header]');
    if (!header) return;

    var themeButton = document.querySelector('[data-theme-toggle]');
    function syncThemeControl() {
        if (!themeButton) return;
        var dark = document.documentElement.classList.contains('dark');
        var label = dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
        themeButton.setAttribute('aria-pressed', String(dark));
        themeButton.setAttribute('aria-label', label);
        themeButton.setAttribute('title', label);
    }
    syncThemeControl();
    if (themeButton) {
        themeButton.addEventListener('click', function () {
            var dark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('theme', dark ? 'dark' : 'light');
            } catch (error) {}
            syncThemeControl();
        });
    }
    window.addEventListener('storage', function (event) {
        if (event.key !== 'theme') return;
        document.documentElement.classList.toggle('dark', event.newValue === 'dark');
        syncThemeControl();
    });

    var button = document.getElementById('bap-menu-button');
    var menu = document.getElementById('bap-mobile-nav');
    var iconOpen = document.getElementById('bap-menu-icon-open');
    var iconClose = document.getElementById('bap-menu-icon-close');
    function updateHeaderHeight() {
        document.documentElement.style.setProperty('--biro-header-height', header.getBoundingClientRect().height + 'px');
    }
    function setOpen(open) {
        if (!button || !menu) return;
        menu.classList.toggle('hidden', !open);
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
        button.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        if (iconOpen) iconOpen.classList.toggle('hidden', open);
        if (iconClose) iconClose.classList.toggle('hidden', !open);
        updateHeaderHeight();
    }
    if (button && menu) {
        button.addEventListener('click', function () {
            setOpen(menu.classList.contains('hidden'));
        });
        menu.querySelectorAll('[data-submenu-control]').forEach(function (control) {
            control.addEventListener('click', function () {
                var panel = document.getElementById(control.getAttribute('aria-controls'));
                if (!panel) return;
                var open = panel.classList.toggle('hidden') === false;
                control.setAttribute('aria-expanded', open ? 'true' : 'false');
                var chevron = control.querySelector('[data-submenu-chevron]');
                if (chevron) chevron.classList.toggle('rotate-180', open);
                updateHeaderHeight();
            });
        });
        menu.querySelectorAll('[data-mobile-nav]').forEach(function (link) {
            link.addEventListener('click', function () { setOpen(false); });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape' || menu.classList.contains('hidden')) return;
            var restoreFocus = menu.contains(document.activeElement);
            setOpen(false);
            if (restoreFocus) button.focus();
        });
        document.addEventListener('click', function (event) {
            if (!header.contains(event.target)) setOpen(false);
        });
        var desktop = window.matchMedia('(min-width: 1280px)');
        desktop.addEventListener('change', function (event) {
            if (event.matches) setOpen(false);
        });
    }
    updateHeaderHeight();
    if ('ResizeObserver' in window) new ResizeObserver(updateHeaderHeight).observe(header);
})();
