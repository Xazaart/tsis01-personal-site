<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('activities');
?>
<header class="page-header reveal">
    <h1><?= t('activities.title') ?></h1>
    <p class="lead"><?= t('activities.lead') ?></p>
</header>

<section class="section split" id="hobbies" aria-labelledby="hobby-title">
    <div class="split__text reveal">
        <h2 id="hobby-title"><?= t('activities.hobby_h') ?></h2>
        <p><?= t('activities.hobby_p') ?></p>
    </div>
    <figure class="split__media reveal">
        <?= picture('baking', 'activities.hobby_alt', 700, 945, 'photo') ?>
        <figcaption><?= t('activities.hobby_caption') ?></figcaption>
    </figure>
</section>

<section class="section split split--reverse" id="achievements" aria-labelledby="ach-title">
    <div class="split__text reveal">
        <h2 id="ach-title"><?= t('activities.ach_h') ?></h2>
        <h3><?= t('activities.ach_title') ?></h3>
        <p><?= t('activities.ach_p') ?></p>
    </div>
    <figure class="split__media reveal">
        <?= picture('grant-2023', 'activities.ach_alt', 700, 1131, 'photo') ?>
        <figcaption><?= t('activities.ach_caption') ?></figcaption>
    </figure>
</section>

<section class="section" id="extracurricular" aria-labelledby="extra-title">
    <h2 id="extra-title"><?= t('activities.extra_h') ?></h2>
    <p class="reveal"><?= t('activities.extra_p') ?></p>
</section>
<?php
render_footer();
