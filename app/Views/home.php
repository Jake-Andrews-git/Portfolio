<?php
/**
 * @var array|null $alerts
 * @var array $portfolio
 */
$hero = $portfolio['hero'] ?? [];
$facts = $portfolio['facts'] ?? [];
?>
<?php if (!empty($alerts)): ?>
    <div class="container alert-container">
        <div class="alert alert-<?= htmlspecialchars($alerts['type'], ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($alerts['message'], ENT_QUOTES, 'UTF-8'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<section id="home" class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <p class="eyebrow reveal" style="--i: 0"><?= htmlspecialchars($hero['eyebrow'] ?? "Hello, I'm", ENT_QUOTES, 'UTF-8'); ?></p>
                <h1 class="hero-name reveal" style="--i: 1"><?= htmlspecialchars($hero['name'] ?? 'Jake Andrews', ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="hero-role reveal" style="--i: 2"><?= htmlspecialchars($hero['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="hero-tagline reveal" style="--i: 3"><?= htmlspecialchars($hero['tagline'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="hero-actions reveal" style="--i: 4">
                    <a class="btn btn-accent btn-lg" href="<?= htmlspecialchars($hero['cta_target'] ?? '#projects', ENT_QUOTES, 'UTF-8'); ?>">
                        <?= htmlspecialchars($hero['cta_text'] ?? 'View Projects', ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                    <a class="btn btn-ghost btn-lg" href="#contact">Get in touch</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card reveal" style="--i: 3">
                    <p class="hero-card-label">Quick facts</p>
                    <dl class="fact-list">
                        <?php $factIndex = 0; ?>
                        <?php foreach ($facts as $label => $value): ?>
                            <div class="fact reveal" style="--i: <?= 4 + $factIndex; ?>">
                                <dt><?= htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8'); ?></dt>
                                <dd><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?></dd>
                            </div>
                            <?php $factIndex++; ?>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/about.php'; ?>
<?php include __DIR__ . '/projects.php'; ?>
<?php include __DIR__ . '/experience.php'; ?>
<?php include __DIR__ . '/contact.php'; ?>
