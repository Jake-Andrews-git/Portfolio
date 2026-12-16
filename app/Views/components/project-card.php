<article class="project-card h-100">
    <?php if (!empty($cardNumeral)): ?>
        <span class="card-numeral" aria-hidden="true"><?= htmlspecialchars($cardNumeral, ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?>
    <h3 class="project-card-title"><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
    <p class="project-card-text"><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8'); ?></p>
    <ul class="chip-list">
        <?php foreach (($project['tech'] ?? []) as $tech): ?>
            <li class="chip"><?= htmlspecialchars($tech, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
    </ul>
    <div class="project-card-actions">
        <?php if (!empty($project['github'])): ?>
            <a class="btn btn-ghost btn-sm" href="<?= htmlspecialchars($project['github'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">GitHub<span class="visually-hidden">: <?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'); ?> (opens in a new tab)</span></a>
        <?php endif; ?>
        <?php if (!empty($project['demo'])): ?>
            <a class="btn btn-accent btn-sm" href="<?= htmlspecialchars($project['demo'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Live demo<span class="visually-hidden">: <?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'); ?> (opens in a new tab)</span></a>
        <?php endif; ?>
        <?php if (empty($project['github']) && empty($project['demo'])): ?>
            <span class="project-card-note">Details in the case study</span>
        <?php endif; ?>
    </div>
</article>
