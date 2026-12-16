<?php
$contactEmail = $config['contact']['email'] ?? '';
$githubUrl = $config['links']['github'] ?? '';
$linkedinUrl = $config['links']['linkedin'] ?? '';
$contactCopy = $portfolio['contact'] ?? [];
$linkedinBadge = $portfolio['linkedin_badge'] ?? [];
?>
<section id="contact" class="section-padding" aria-labelledby="contact-title">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <p class="eyebrow"><span class="eyebrow-num">05</span> Contact</p>
                <h2 class="section-title" id="contact-title"><?= htmlspecialchars($contactCopy['heading'] ?? "Let's talk", ENT_QUOTES, 'UTF-8'); ?></h2>
                <p class="lead-copy"><?= htmlspecialchars($contactCopy['intro'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="col-lg-7">
                <article class="panel contact-card">
                    <p class="label label-accent"><?= htmlspecialchars($contactCopy['eyebrow'] ?? 'Get in touch', ENT_QUOTES, 'UTF-8'); ?></p>
                    <h3 class="panel-title"><?= htmlspecialchars($contactCopy['card_heading'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p class="body-copy mb-4"><?= htmlspecialchars($contactCopy['card_body'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="contact-actions">
                        <?php if ($contactEmail !== '' || $githubUrl !== '' || $linkedinUrl === ''): ?>
                            <div class="contact-action-buttons">
                                <?php if ($contactEmail !== ''): ?>
                                    <a class="btn btn-accent btn-lg" href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>?subject=Portfolio%20enquiry">Email Jake</a>
                                <?php endif; ?>
                                <?php if ($githubUrl !== ''): ?>
                                    <a class="btn btn-ghost btn-lg" href="<?= htmlspecialchars($githubUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View GitHub</a>
                                <?php endif; ?>
                                <?php if ($contactEmail === '' && $githubUrl === '' && $linkedinUrl === ''): ?>
                                    <span class="body-copy">Contact details available on request.</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($linkedinUrl !== ''): ?>
                            <a class="linkedin-profile-badge" href="<?= htmlspecialchars($linkedinUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="View Jake Andrews on LinkedIn (opens in a new tab)">
                                <span class="linkedin-profile-badge__header" aria-hidden="true">
                                    <span class="linkedin-profile-badge__brand">Linked<span>in</span></span>
                                </span>
                                <span class="linkedin-profile-badge__body">
                                    <span class="linkedin-profile-badge__avatar" aria-hidden="true"></span>
                                    <span class="linkedin-profile-badge__name">Jake Andrews</span>
                                    <?php if (!empty($linkedinBadge['headline'])): ?>
                                        <span class="linkedin-profile-badge__headline"><?= htmlspecialchars($linkedinBadge['headline'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($linkedinBadge['school'])): ?>
                                        <span class="linkedin-profile-badge__school"><?= htmlspecialchars($linkedinBadge['school'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                    <span class="linkedin-profile-badge__cta">View profile</span>
                                </span>
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
