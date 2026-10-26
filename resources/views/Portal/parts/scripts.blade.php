<script>
    function bnToggleTheme() {
        var button = document.querySelector('[data-theme-toggle]');
        if (button) {
            button.click();
            return;
        }
        var d = document.documentElement;
        var isDark = d.classList.toggle('dark');
        try {
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        } catch (e) {}
    }

    function bnSetMobileNavOpen(open) {
        var panel = document.getElementById('portal-mobile-nav');
        var btn = document.getElementById('portal-mobile-nav-button');
        var iconOpen = document.getElementById('portal-mobile-nav-icon-open');
        var iconClose = document.getElementById('portal-mobile-nav-icon-close');
        if (!panel || !btn) return;

        panel.classList.toggle('hidden', !open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        document.body.classList.toggle('overflow-hidden', open);

        if (iconOpen) iconOpen.classList.toggle('hidden', open);
        if (iconClose) iconClose.classList.toggle('hidden', !open);
    }

    function bnToggleMobileNav() {
        var panel = document.getElementById('portal-mobile-nav');
        if (!panel) return;
        bnSetMobileNavOpen(panel.classList.contains('hidden'));
    }

    function bnToggleSubmenu(id) {
        var el = document.getElementById(id);
        var btn = document.querySelector('[data-submenu-control="' + id + '"]');
        if (!el || !btn) return;
        var open = el.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', open ? 'false' : 'true');
        var chevron = btn.querySelector('[data-submenu-chevron]');
        if (chevron) chevron.classList.toggle('rotate-180', !open);
    }

    function bnFilterFaq(input) {
        var prefix = input.getAttribute('data-faq-search');
        var query = input.value.trim().toLowerCase();
        var root = document.getElementById(prefix + '-list');
        var empty = document.getElementById(prefix + '-empty');
        if (!root) return;

        root.querySelectorAll('[data-faq-item]').forEach(function (item) {
            var text = (item.getAttribute('data-faq-text') || '').toLowerCase();
            item.classList.toggle('hidden', query !== '' && text.indexOf(query) === -1);
        });

        root.querySelectorAll('[data-faq-category]').forEach(function (category) {
            var sibling = category.nextElementSibling;
            var visible = false;
            while (sibling && !sibling.hasAttribute('data-faq-category')) {
                if (sibling.hasAttribute('data-faq-item') && !sibling.classList.contains('hidden')) {
                    visible = true;
                }
                sibling = sibling.nextElementSibling;
            }
            category.classList.toggle('hidden', !visible);
        });

        if (empty) {
            var count = root.querySelectorAll('[data-faq-item]:not(.hidden)').length;
            empty.classList.toggle('hidden', count !== 0);
        }
    }

    function bnToggleFaq(id) {
        var panel = document.getElementById(id);
        var btn = document.getElementById(id + '-control');
        if (!panel || !btn) return;
        var open = panel.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', open ? 'false' : 'true');
        var chevron = document.getElementById(id + '-chevron');
        if (chevron) chevron.classList.toggle('rotate-180', !open);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') bnSetMobileNavOpen(false);
    });

    document.addEventListener('click', function (e) {
        var panel = document.getElementById('portal-mobile-nav');
        var btn = document.getElementById('portal-mobile-nav-button');
        if (!panel || !btn || panel.classList.contains('hidden')) return;
        if (panel.contains(e.target) || btn.contains(e.target)) return;
        bnSetMobileNavOpen(false);
    });

    document.addEventListener('DOMContentLoaded', function () {
        var panel = document.getElementById('portal-mobile-nav');
        if (!panel) return;
        panel.querySelectorAll('a[href]').forEach(function (link) {
            link.addEventListener('click', function () {
                bnSetMobileNavOpen(false);
            });
        });
    });
</script>
