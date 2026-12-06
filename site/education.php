<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('education');
?>
<header class="page-header reveal">
    <h1><?= te('education.title') ?></h1>
    <p class="lead"><?= te('education.lead') ?></p>
</header>

<section class="section" aria-labelledby="edu-timeline">
    <h2 id="edu-timeline" class="visually-hidden"><?= te('education.title') ?></h2>
    <ol class="timeline">
        <li class="timeline__item reveal">
            <p class="timeline__date"><?= te('education.kbtu_period') ?></p>
            <article>
                <p class="eyebrow"><?= te('education.university_h') ?></p>
                <h3><?= te('education.kbtu_name') ?></h3>
                <dl class="facts">
                    <div><dt class="visually-hidden"><?= te('education.university_h') ?></dt><dd><?= te('education.kbtu_school') ?></dd></div>
                    <div><dt><?= te('education.major_label') ?>:</dt><dd><?= te('education.major') ?></dd></div>
                    <div><dt class="visually-hidden"><?= te('education.kbtu_period') ?></dt><dd><?= te('education.kbtu_year') ?></dd></div>
                </dl>
            </article>
        </li>
        <li class="timeline__item reveal">
            <p class="timeline__date"><?= te('education.school_period') ?></p>
            <article>
                <p class="eyebrow"><?= te('education.school_h') ?></p>
                <h3><?= te('education.school_name') ?></h3>
            </article>
        </li>
    </ol>
</section>

<section class="section" id="subjects" aria-labelledby="subjects-title">
    <h2 id="subjects-title"><?= te('education.subjects_h') ?></h2>
    <p><?= te('education.subjects_lead') ?></p>
    <ul class="card-grid">
<?php foreach (tl('education.subjects') as [$name, $desc]): ?>
        <li class="card reveal">
            <h3><?= e($name) ?></h3>
            <p><?= e($desc) ?></p>
        </li>
<?php endforeach; ?>
    </ul>
</section>
<?php
render_footer();
