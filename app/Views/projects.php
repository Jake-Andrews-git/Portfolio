<?php
$projects = $portfolio['projects'] ?? [];
$caseStudies = $portfolio['case_studies'] ?? [];
$githubUrl = $config['links']['github'] ?? '';
$liveUrl = $config['links']['live'] ?? '';
?>
<section id="projects" class="section-padding" aria-labelledby="projects-heading">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-primary fw-semibold mb-2">Projects</p>
                <h2 class="section-title mb-1" id="projects-heading">Recent work</h2>
                <p class="text-muted mb-0">Evidence-backed highlights from the projects I am shaping into case studies.</p>
            </div>
            <?php if ($githubUrl !== ''): ?>
                <a class="btn btn-outline-primary" href="<?= htmlspecialchars($githubUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View GitHub<span class="visually-hidden"> profile (opens in a new tab)</span></a>
            <?php endif; ?>
        </div>
        <div class="row g-4">
            <?php foreach ($projects as $project): ?>
                <?php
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
            <div class="case-study-band mt-5">
                <div class="mb-4">
                    <h3 class="section-title mb-1">Case studies</h3>
                    <p class="text-muted mb-0">Short writeups that connect each project to the problem, implementation approach, and outcome.</p>
                </div>
                <div class="row g-4">
                    <?php foreach ($caseStudies as $caseStudy): ?>
                        <?php $hasEvidence = !empty($caseStudy['image']); ?>
                        <div class="<?= $hasEvidence ? 'col-12' : 'col-lg-6'; ?>">
                            <article class="case-study h-100<?= $hasEvidence ? ' case-study-with-evidence' : ''; ?>">
                                <div class="case-study-copy">
                                    <h4 class="h5 mb-2"><?= htmlspecialchars($caseStudy['name'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                    <p class="case-study-summary"><?= htmlspecialchars($caseStudy['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <div class="case-study-detail">
                                        <h5>Problem</h5>
                                        <p><?= htmlspecialchars($caseStudy['problem'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                    <div class="case-study-detail">
                                        <h5>Approach</h5>
                                        <p><?= htmlspecialchars($caseStudy['approach'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                    <div class="case-study-detail">
                                        <h5>Outcome</h5>
                                        <p><?= htmlspecialchars($caseStudy['outcome'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                </div>
                                <?php if (!empty($caseStudy['image'])): ?>
                                    <figure class="case-study-evidence">
                                        <img
                                            class="case-study-image"
                                            src="<?= htmlspecialchars($caseStudy['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="<?= htmlspecialchars($caseStudy['image_alt'] ?? $caseStudy['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                            loading="lazy"
                                        >
                                        <figcaption>Project screenshot</figcaption>
                                    </figure>
                                <?php endif; ?>
                                <div class="case-study-actions">
                                    <ul class="list-unstyled d-flex flex-wrap gap-2 mb-0" aria-label="Technologies">
                                        <?php foreach (($caseStudy['tech'] ?? []) as $tech): ?>
                                            <li class="badge rounded-pill text-bg-success-subtle text-success-emphasis"><?= htmlspecialchars($tech, ENT_QUOTES, 'UTF-8'); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php if (!empty($caseStudy['github'])): ?>
                                        <a
                                            class="btn btn-outline-primary btn-sm"
                                            href="<?= htmlspecialchars($caseStudy['github'], ENT_QUOTES, 'UTF-8'); ?>"
                                            target="_blank"
                                            rel="noopener"
                                        >GitHub<span class="visually-hidden"> repository for <?= htmlspecialchars($caseStudy['name'], ENT_QUOTES, 'UTF-8'); ?> (opens in a new tab)</span></a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
