<?php
$about = $portfolio['about'] ?? [];
$skills = $portfolio['skills'] ?? [];
$skillCategories = $portfolio['skill_categories'] ?? [];
if (empty($skillCategories) && !empty($skills)) {
    $skillCategories = ['Skills' => $skills];
}
?>
<section id="about" class="section-padding section-band" aria-labelledby="about-title">
    <div class="container">
        <div class="row align-items-start g-5">
            <div class="col-lg-6">
                <p class="eyebrow"><span class="eyebrow-num">01</span> About</p>
                <h2 class="section-title" id="about-title"><?= htmlspecialchars($about['heading'] ?? 'A little about me', ENT_QUOTES, 'UTF-8'); ?></h2>
                <?php foreach (($about['body'] ?? []) as $index => $paragraph): ?>
                    <p class="<?= $index === 0 ? 'lead-copy' : 'body-copy'; ?>">
                        <?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-6">
                <div class="panel skills-card">
                    <h3 class="panel-title">Key skills</h3>
                    <?php foreach ($skillCategories as $category => $categorySkills): ?>
                        <div class="skill-group">
                            <p class="label"><?= htmlspecialchars((string) $category, ENT_QUOTES, 'UTF-8'); ?></p>
                            <ul class="chip-list">
                                <?php foreach ($categorySkills as $skill): ?>
                                    <li class="chip"><?= htmlspecialchars($skill, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
