<?php
$roles = $portfolio['experience'] ?? [];
$education = $portfolio['education'] ?? [];
?>
<section id="experience" class="section-padding section-band" aria-labelledby="experience-title">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-num">IV</span> Experience</p>
        <h2 class="section-title" id="experience-title">Education and work</h2>
        <div class="row g-4">
            <?php foreach ($roles as $role): ?>
                <div class="col-md-6">
                    <article class="panel h-100">
                        <div class="panel-head">
                            <div>
                                <h3 class="panel-title"><?= htmlspecialchars($role['role'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="panel-sub"><?= htmlspecialchars($role['company'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                            <span class="date-tag"><?= htmlspecialchars($role['dates'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <ul class="detail-list">
                            <?php foreach (($role['details'] ?? []) as $detail): ?>
                                <li><?= htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php foreach ($education as $item): ?>
                <div class="col-md-6">
                    <article class="panel h-100">
                        <div class="panel-head">
                            <div>
                                <p class="label label-accent">Education</p>
                                <h3 class="panel-title"><?= htmlspecialchars($item['institution'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="panel-sub"><?= htmlspecialchars($item['award'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                            <span class="date-tag"><?= htmlspecialchars($item['dates'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
