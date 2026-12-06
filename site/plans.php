<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('plans');
?>
<header class="page-header reveal">
    <h1><?= t('plans.title') ?></h1>
    <p class="lead"><?= t('plans.lead') ?></p>
</header>

<section class="section" id="study" aria-labelledby="study-title">
    <h2 id="study-title"><?= t('plans.study_h') ?></h2>
    <p class="reveal"><?= t('plans.study_p') ?></p>
</section>

<section class="section" id="career" aria-labelledby="career-title">
    <h2 id="career-title"><?= t('plans.career_h') ?></h2>
    <p class="callout reveal"><?= t('plans.career_p') ?></p>
</section>
<?php
render_footer();
