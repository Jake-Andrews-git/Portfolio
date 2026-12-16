/**
 * Theme toggle and mobile menu handling.
 * Active nav state comes from Bootstrap scrollspy; smooth scrolling is in the CSS.
 */
(function () {
    const navLinks = document.querySelectorAll('.navbar .nav-link');
    const themeToggle = document.querySelector('[data-theme-toggle]');
    const themeToggleLabel = document.querySelector('[data-theme-toggle-label]');
    const storedTheme = getStoredTheme();
    const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

    function getStoredTheme() {
        try {
            return localStorage.getItem('portfolio-theme');
        } catch (error) {
            return null;
        }
    }

    function storeTheme(theme) {
        try {
            localStorage.setItem('portfolio-theme', theme);
        } catch (error) {
            return;
        }
    }

    function applyTheme(theme) {
        const nextTheme = theme === 'dark' ? 'dark' : 'light';

        document.documentElement.dataset.theme = nextTheme;

        if (themeToggle) {
            const isDark = nextTheme === 'dark';
            themeToggle.setAttribute('aria-pressed', String(isDark));
            themeToggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
        }

        if (themeToggleLabel) {
            themeToggleLabel.textContent = nextTheme === 'dark' ? 'Light' : 'Dark';
        }
    }

    applyTheme(storedTheme || preferredTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
            const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';

            storeTheme(nextTheme);
            applyTheme(nextTheme);
        });
    }

    const navCollapse = document.getElementById('navbarContent');

    navLinks.forEach((link) => {
        link.addEventListener('click', () => {
            if (navCollapse && navCollapse.classList.contains('show') && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
            }
        });
    });
})();
