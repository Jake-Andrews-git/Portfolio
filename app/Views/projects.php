<?php
$projects = $portfolio['projects'] ?? [];
$caseStudies = $portfolio['case_studies'] ?? [];
$githubUrl = $config['links']['github'] ?? '';
$liveUrl = $config['links']['live'] ?? '';
$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$figureNumber = 0;
$roman = static fn (int $n): string => ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$n - 1] ?? (string) $n;
$cardNumber = 0;
?>
<section id="projects" class="section-padding" aria-labelledby="projects-title">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow"><span class="eyebrow-num">II</span> Projects</p>
                <h2 class="section-title" id="projects-title">Recent work</h2>
                <p class="section-intro">Evidence-backed highlights from the projects I am shaping into case studies.</p>
            </div>
            <?php if ($githubUrl !== ''): ?>
                <a class="btn btn-ghost" href="<?= $e($githubUrl); ?>" target="_blank" rel="noopener">View GitHub</a>
            <?php endif; ?>
        </div>
        <div class="row g-4">
            <?php foreach ($projects as $project): ?>
                <?php
                $cardNumber++;
                $cardNumeral = $roman($cardNumber);
                if (($project['name'] ?? '') === 'Portfolio Website' && ($project['demo'] ?? '') === '' && $liveUrl !== '') {
                    $project['demo'] = $liveUrl;
                }
                ?>
                <div class="col-md-6 col-lg-4">
                    <?php include __DIR__ . '/components/project-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($caseStudies)): ?>
            <div class="case-study-band">
                <?php include __DIR__ . '/components/ornament.php'; ?>
                <div class="section-head">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-num">III</span> Case studies</p>
                        <h2 class="section-title">How the work was shaped</h2>
                        <p class="section-intro">Short writeups that connect each project to the problem, implementation approach, and outcome.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <?php foreach ($caseStudies as $caseIndex => $caseStudy): ?>
                        <?php
                        $hasEvidence = !empty($caseStudy['image']);
                        if ($hasEvidence) {
                            $figureNumber++;
                            $imageLarge = $caseStudy['image'];
                            $imageSmall = $caseStudy['image_small'] ?? $imageLarge;
                            $imageWidth = (int) ($caseStudy['image_width'] ?? 1600);
                            $imageHeight = (int) ($caseStudy['image_height'] ?? 1000);
                            $imageAlt = $caseStudy['image_alt'] ?? $caseStudy['name'];
                            $imageLabel = $caseStudy['image_label'] ?? $caseStudy['name'];
                            $imageCaption = $caseStudy['image_caption'] ?? '';
                        }
                        ?>
                        <div class="<?= $hasEvidence ? 'col-12' : 'col-lg-6'; ?>">
                            <article class="case-study h-100<?= $hasEvidence ? ' case-study-with-evidence' : ''; ?>">
                                <header class="case-study-head">
                                    <p class="label label-accent">Case study <span class="case-numeral"><?= $roman($caseIndex + 1); ?></span></p>
                                    <h3 class="case-study-title"><?= $e($caseStudy['name']); ?></h3>
                                    <p class="case-study-summary"><?= $e($caseStudy['summary']); ?></p>
                                </header>
                                <?php if ($hasEvidence): ?>
                                    <div class="evidence-col">
                                    <div class="evidence-wrap">
                                        <figure class="evidence" style="--ratio: <?= $imageWidth; ?> / <?= $imageHeight; ?>">
                                            <div class="evidence-bar" aria-hidden="true">
                                                <span class="evidence-dot"></span>
                                                <span class="evidence-path"><?= $e($imageLabel); ?></span>
                                            </div>
                                            <button class="evidence-zoom" type="button" data-zoom data-zoom-src="<?= $e($imageLarge); ?>" data-zoom-label="<?= $e($imageLabel); ?>">
                                                <span class="visually-hidden">Enlarge screenshot: </span>
                                                <img
                                                    class="evidence-image"
                                                    src="<?= $e($imageSmall); ?>"
                                                    srcset="<?= $e($imageSmall); ?> 960w, <?= $e($imageLarge); ?> 1600w"
                                                    sizes="(min-width: 1200px) 540px, (min-width: 992px) 45vw, 92vw"
                                                    width="<?= $imageWidth; ?>"
                                                    height="<?= $imageHeight; ?>"
                                                    alt="<?= $e($imageAlt); ?>"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                                <span class="evidence-zoom-hint" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" focusable="false"><path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7" /></svg>
                                                </span>
                                            </button>
                                            <figcaption>
                                                <span class="evidence-fig">Fig. <?= str_pad((string) $figureNumber, 2, '0', STR_PAD_LEFT); ?></span>
                                                <?= $e($imageCaption); ?>
                                            </figcaption>
                                        </figure>
                                    </div>
                                    </div>
                                <?php endif; ?>
                                <div class="case-study-details">
                                    <div class="case-study-detail">
                                        <h4 class="label label-accent">Problem</h4>
                                        <p><?= $e($caseStudy['problem']); ?></p>
                                    </div>
                                    <div class="case-study-detail">
                                        <h4 class="label label-accent">Approach</h4>
                                        <p><?= $e($caseStudy['approach']); ?></p>
                                    </div>
                                    <div class="case-study-detail">
                                        <h4 class="label label-accent">Outcome</h4>
                                        <p><?= $e($caseStudy['outcome']); ?></p>
                                    </div>
                                </div>
                                <footer class="case-study-actions">
                                    <ul class="chip-list">
                                        <?php foreach (($caseStudy['tech'] ?? []) as $tech): ?>
                                            <li class="chip"><?= $e($tech); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php if (!empty($caseStudy['github'])): ?>
                                        <a class="btn btn-ghost btn-sm" href="<?= $e($caseStudy['github']); ?>" target="_blank" rel="noopener">GitHub<span class="visually-hidden">: <?= $e($caseStudy['name']); ?> (opens in a new tab)</span></a>
                                    <?php endif; ?>
                                </footer>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
