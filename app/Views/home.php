<?php
/**
 * @var array $portfolio
 */
$hero = $portfolio['hero'] ?? [];
$facts = $portfolio['facts'] ?? [];
?>
<section id="home" class="hero-section" aria-labelledby="hero-heading">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <p class="text-uppercase text-primary fw-semibold mb-2"><?= htmlspecialchars($hero['eyebrow'] ?? "Hello, I'm", ENT_QUOTES, 'UTF-8'); ?></p>
                <h1 class="display-4 fw-bold mb-3" id="hero-heading"><?= htmlspecialchars($hero['name'] ?? 'Jake Andrews', ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="h3 text-muted mb-4"><?= htmlspecialchars($hero['title'] ?? 'First Class Honours Computer Science Graduate', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="lead mb-4"><?= htmlspecialchars($hero['tagline'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <a class="btn btn-primary btn-lg" href="<?= htmlspecialchars($hero['cta_target'] ?? '#projects', ENT_QUOTES, 'UTF-8'); ?>">
                    <?= htmlspecialchars($hero['cta_text'] ?? 'View Projects', ENT_QUOTES, 'UTF-8'); ?>
                </a>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="hero-card p-4 rounded-4 shadow-sm">
                    <h2 class="h6 mb-2 text-uppercase text-muted">Quick facts</h2>
                    <ul class="list-unstyled mb-0">
                        <?php $factIndex = 0; ?>
                        <?php foreach ($facts as $label => $value): ?>
                            <?php $factIndex++; ?>
                            <li class="py-2<?= $factIndex < count($facts) ? ' border-bottom' : ''; ?>">
                                <span class="text-muted d-block small"><?= htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="fw-semibold"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/about.php'; ?>
<?php include __DIR__ . '/projects.php'; ?>
<?php include __DIR__ . '/experience.php'; ?>
<?php include __DIR__ . '/contact.php'; ?>
