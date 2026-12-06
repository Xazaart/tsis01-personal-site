<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('education');
?>
<header class="page-header reveal">
    <h1><?= t('education.title') ?></h1>
    <p class="lead"><?= t('education.lead') ?></p>
</header>

<section class="section" aria-labelledby="edu-timeline">
    <h2 id="edu-timeline" class="visually-hidden"><?= t('education.title') ?></h2>
    <ol class="timeline">
        <li class="timeline__item reveal">
            <p class="timeline__date"><?= t('education.kbtu_period') ?></p>
            <article>
                <p class="eyebrow"><?= t('education.university_h') ?></p>
                <h3><?= t('education.kbtu_name') ?></h3>
                <dl class="facts">
                    <div><dt class="visually-hidden"><?= t('education.university_h') ?></dt><dd><?= t('education.kbtu_school') ?></dd></div>
                    <div><dt><?= t('education.major_label') ?>:</dt><dd><?= t('education.major') ?></dd></div>
                    <div><dt class="visually-hidden"><?= t('education.kbtu_period') ?></dt><dd><?= t('education.kbtu_year') ?></dd></div>
                </dl>
            </article>
        </li>
        <li class="timeline__item reveal">
            <p class="timeline__date"><?= t('education.school_period') ?></p>
            <article>
                <p class="eyebrow"><?= t('education.school_h') ?></p>
                <h3><?= t('education.school_name') ?></h3>
            </article>
        </li>
    </ol>
</section>

<p class="reveal"><a class="button button--secondary" href="<?= e(page_url('subjects')) ?>"><?= t('education.subjects_link') ?></a></p>
<?php
render_footer();
