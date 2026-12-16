/**
 * Theme toggle, active nav handling, in-page scrolling and the screenshot lightbox.
 */
(function () {
    const navLinks = document.querySelectorAll('.navbar .nav-link');
    const themeToggle = document.querySelector('[data-theme-toggle]');
    const themeToggleLabel = document.querySelector('[data-theme-toggle-label]');
    const storedTheme = getStoredTheme();
    const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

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
        const isDark = nextTheme === 'dark';

        document.documentElement.dataset.theme = nextTheme;

        if (themeToggle) {
            themeToggle.setAttribute('aria-pressed', String(isDark));
            themeToggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
        }

        if (themeToggleLabel) {
            themeToggleLabel.textContent = isDark ? 'Light theme' : 'Dark theme';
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

    const sections = Array.from(navLinks)
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    function handleScroll() {
        const scrollPosition = window.scrollY + 120;

        sections.forEach((section, index) => {
            const fromTop = section.offsetTop;
            const height = section.offsetHeight;
            const isActive = scrollPosition >= fromTop && scrollPosition < fromTop + height;

            navLinks[index].classList.toggle('active', isActive);

            if (isActive) {
                navLinks[index].setAttribute('aria-current', 'location');
            } else {
                navLinks[index].removeAttribute('aria-current');
            }
        });
    }

    navLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            const targetElement = document.querySelector(link.getAttribute('href'));

            if (targetElement) {
                event.preventDefault();
                targetElement.scrollIntoView({ behavior: reducedMotion.matches ? 'auto' : 'smooth' });
                history.replaceState(null, '', link.getAttribute('href'));
            }
        });
    });

    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('load', handleScroll);
    handleScroll();

    // On phones, case-study sections start collapsed so the page is not a wall of text.
    if (window.matchMedia('(max-width: 767.98px)').matches) {
        document.querySelectorAll('details.case-study-detail').forEach((detail) => {
            detail.open = false;
        });
    }

    // Screenshot lightbox: a native <dialog> handles Esc, focus trapping and focus return.
    const lightbox = document.querySelector('[data-lightbox]');

    if (lightbox && typeof lightbox.showModal === 'function') {
        const lightboxImage = lightbox.querySelector('[data-lightbox-image]');
        const lightboxCaption = lightbox.querySelector('[data-lightbox-caption]');
        const lightboxPath = lightbox.querySelector('[data-lightbox-path]');

        document.querySelectorAll('[data-zoom]').forEach((button) => {
            button.addEventListener('click', () => {
                const image = button.querySelector('img');
                const caption = button.closest('figure')?.querySelector('figcaption');

                lightboxImage.src = button.dataset.zoomSrc || image.currentSrc || image.src;
                lightboxImage.alt = image.alt;
                lightboxImage.setAttribute('width', image.getAttribute('width') || '');
                lightboxImage.setAttribute('height', image.getAttribute('height') || '');
                lightboxCaption.textContent = caption ? caption.textContent.replace(/\s+/g, ' ').trim() : '';
                lightboxPath.textContent = button.dataset.zoomLabel || '';
                lightbox.showModal();
            });
        });

        // Clicking the backdrop (outside the panel) closes the dialog.
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });
    } else {
        // No <dialog> support: open the full-size image directly instead.
        document.querySelectorAll('[data-zoom]').forEach((button) => {
            button.addEventListener('click', () => {
                window.open(button.dataset.zoomSrc, '_blank', 'noopener');
            });
        });
    }
})();
