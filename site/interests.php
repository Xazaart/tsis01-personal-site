<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('interests');
?>
<header class="page-header reveal">
    <h1><?= te('interests.title') ?></h1>
    <p class="lead"><?= te('interests.lead') ?></p>
</header>

<section class="section split" id="hobbies" aria-labelledby="hobby-title">
    <div class="split__text reveal">
        <h2 id="hobby-title"><?= te('interests.hobby_h') ?></h2>
        <p><?= te('interests.hobby_p') ?></p>
    </div>
    <figure class="split__media reveal">
        <?= picture('baking', 'interests.hobby_alt', 700, 945, 'photo') ?>
        <figcaption><?= te('interests.hobby_caption') ?></figcaption>
    </figure>
</section>

<section class="section split split--reverse" id="achievements" aria-labelledby="ach-title">
    <div class="split__text reveal">
        <h2 id="ach-title"><?= te('interests.ach_h') ?></h2>
        <h3><?= te('interests.ach_title') ?></h3>
        <p><?= te('interests.ach_p') ?></p>
    </div>
    <figure class="split__media reveal">
        <?= picture('grant-2023', 'interests.ach_alt', 700, 1131, 'photo') ?>
        <figcaption><?= te('interests.ach_caption') ?></figcaption>
    </figure>
</section>

<section class="section" id="extracurricular" aria-labelledby="extra-title">
    <h2 id="extra-title"><?= te('interests.extra_h') ?></h2>
    <p class="reveal"><?= te('interests.extra_p') ?></p>
</section>
<?php
render_footer();
