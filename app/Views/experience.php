<?php
$roles = $portfolio['experience'] ?? [];
$education = $portfolio['education'] ?? [];
?>
<section id="experience" class="section-padding bg-light-subtle" aria-labelledby="experience-heading">
    <div class="container">
        <p class="text-uppercase text-primary fw-semibold mb-2">Experience</p>
        <h2 class="section-title mb-4" id="experience-heading">Education and work</h2>
        <?php if (!empty($education)): ?>
            <div class="row g-4 mb-4">
                <?php foreach ($education as $item): ?>
                    <div class="col-md-6">
                        <article class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <p class="text-uppercase small fw-semibold text-primary mb-1">Education</p>
                                <h3 class="h5 mb-1"><?= htmlspecialchars($item['institution'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="text-body-secondary mb-2"><?= htmlspecialchars($item['award'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <span class="badge text-bg-primary-subtle text-primary-emphasis"><?= htmlspecialchars($item['dates'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="row g-4">
            <?php foreach ($roles as $role): ?>
                <div class="col-md-6">
                    <article class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <h3 class="h5 mb-1"><?= htmlspecialchars($role['role'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p class="text-muted mb-0"><?= htmlspecialchars($role['company'], ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                <span class="badge text-bg-primary-subtle text-primary-emphasis"><?= htmlspecialchars($role['dates'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <?php foreach (($role['details'] ?? []) as $detail): ?>
                                    <li class="d-flex align-items-start mb-2">
                                        <span class="experience-dot me-2" aria-hidden="true"></span>
                                        <span><?= htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
