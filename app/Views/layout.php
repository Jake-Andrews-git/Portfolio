<?php
$siteTitle = $config['app']['name'] ?? 'Portfolio';
$pageTitle = $pageTitle ?? $siteTitle;
$baseUrl = rtrim($config['app']['base_url'] ?? '', '/');
$contactEmail = $config['contact']['email'] ?? '';
$githubUrl = $config['links']['github'] ?? '';
$linkedinUrl = $config['links']['linkedin'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="Portfolio of Jake Andrews, Junior Software Engineer at Citizens Advice, with case studies in secure backends, REST APIs and full-stack applications.">
    <meta name="theme-color" content="#eef0f6" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0a0a0c" media="(prefers-color-scheme: dark)">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Cinzel:wght@500;600&family=Instrument+Sans:wght@400;500;600&family=Martian+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var storedTheme = localStorage.getItem('portfolio-theme');
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.dataset.theme = storedTheme || (prefersDark ? 'dark' : 'light');
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $baseUrl; ?>/css/styles.css">
</head>
<body>
    <svg class="svg-defs" width="0" height="0" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="chrome-fill" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" style="stop-color: var(--orn-1)" />
                <stop offset="0.45" style="stop-color: var(--orn-2)" />
                <stop offset="0.55" style="stop-color: var(--orn-3)" />
                <stop offset="1" style="stop-color: var(--orn-4)" />
            </linearGradient>
            <g id="thorn-half">
                <path d="M128 12 C138 9 148 4 156 1 C152 6 146 10 140 12 C146 14 152 18 156 23 C148 20 138 15 128 12 Z" />
                <path d="M142 12 C160 10 178 9 196 11.4 L238 11.6 L238 12.4 L196 12.6 C178 15 160 14 142 12 Z" />
                <circle cx="204" cy="12" r="2.2" />
            </g>
        </defs>
    </svg>
    <a class="skip-link" href="#main">Skip to content</a>
    <nav class="navbar navbar-expand-lg fixed-top site-nav" id="primaryNav" aria-label="Primary">
        <div class="container">
            <a class="navbar-brand site-brand" href="#home" aria-label="<?= htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8'); ?>, back to top">
                <span class="site-brand-mark" aria-hidden="true">JA</span>
                <span class="site-brand-name" aria-hidden="true">Jake Andrews</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <button class="theme-toggle ms-lg-3" type="button" data-theme-toggle aria-label="Switch to dark theme" aria-pressed="false">
                    <svg class="theme-toggle-icon theme-toggle-icon--moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M20.5 14.6A8.5 8.5 0 0 1 9.4 3.5a8.5 8.5 0 1 0 11.1 11.1Z" />
                    </svg>
                    <svg class="theme-toggle-icon theme-toggle-icon--sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="4.2" />
                        <path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M5.3 5.3l1.7 1.7M17 17l1.7 1.7M5.3 18.7 7 17M17 7l1.7-1.7" />
                    </svg>
                    <span class="theme-toggle-text d-lg-none" data-theme-toggle-label>Dark</span>
                </button>
            </div>
        </div>
    </nav>

    <main class="site-main" id="main">
        <?= $content ?? ''; ?>
    </main>

    <footer class="site-footer">
        <?php include __DIR__ . '/components/ornament.php'; ?>
        <div class="container site-footer-inner">
            <span>&copy; <?= date('Y'); ?> Jake Andrews &middot; Built with plain PHP</span>
            <span class="site-footer-links">
                <?php if ($contactEmail !== ''): ?>
                    <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>">Email</a>
                <?php endif; ?>
                <?php if ($githubUrl !== ''): ?>
                    <a href="<?= htmlspecialchars($githubUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">GitHub</a>
                <?php endif; ?>
                <?php if ($linkedinUrl !== ''): ?>
                    <a href="<?= htmlspecialchars($linkedinUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">LinkedIn</a>
                <?php endif; ?>
            </span>
        </div>
    </footer>

    <dialog class="lightbox" data-lightbox aria-label="Enlarged screenshot">
        <form method="dialog" class="lightbox-bar">
            <span class="lightbox-path" data-lightbox-path></span>
            <button class="lightbox-close" type="submit" aria-label="Close enlarged screenshot">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </form>
        <img class="lightbox-image" data-lightbox-image src="data:," alt="">
        <p class="lightbox-caption" data-lightbox-caption></p>
    </dialog>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?= $baseUrl; ?>/js/main.js"></script>
    <script>
        window.va = window.va || function () {
            (window.vaq = window.vaq || []).push(arguments);
        };
    </script>
    <script defer src="/_vercel/insights/script.js"></script>
</body>
</html>
