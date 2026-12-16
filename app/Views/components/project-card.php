<article class="card project-card h-100 border-0 shadow-sm">
    <div class="card-body d-flex flex-column">
        <h3 class="card-title h5"><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
        <p class="card-text text-body-secondary flex-grow-1"><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8'); ?></p>
        <ul class="list-unstyled d-flex flex-wrap gap-1 mb-3" aria-label="Technologies">
            <?php foreach (($project['tech'] ?? []) as $tech): ?>
                <li class="badge rounded-pill text-bg-secondary-subtle text-secondary-emphasis"><?= htmlspecialchars($tech, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="d-flex gap-2 mt-auto align-items-center">
            <?php if (!empty($project['github'])): ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars($project['github'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">GitHub<span class="visually-hidden"> repository for <?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'); ?> (opens in a new tab)</span></a>
            <?php endif; ?>
            <?php if (!empty($project['demo'])): ?>
                <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars($project['demo'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Live site<span class="visually-hidden"> for <?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'); ?> (opens in a new tab)</span></a>
            <?php endif; ?>
            <?php if (empty($project['github']) && empty($project['demo'])): ?>
                <span class="text-muted small">Details available in case study</span>
            <?php endif; ?>
        </div>
    </div>
</article>
