<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('plans');
?>
<header class="page-header reveal">
    <h1><?= te('plans.title') ?></h1>
    <p class="lead"><?= te('plans.lead') ?></p>
</header>

<section class="section" id="skills" aria-labelledby="skills-title">
    <h2 id="skills-title"><?= te('plans.skills_h') ?></h2>
    <ul class="card-grid">
<?php foreach (tl('plans.skills') as [$skill, $course]): ?>
        <li class="card reveal">
            <h3><?= e($skill) ?></h3>
            <p class="muted"><?= te('plans.source') ?> <?= e($course) ?></p>
        </li>
<?php endforeach; ?>
    </ul>
</section>

<section class="section" id="projects" aria-labelledby="projects-title">
    <h2 id="projects-title"><?= te('plans.projects_h') ?></h2>
    <p class="reveal"><?= te('plans.projects_p') ?></p>
    <p class="reveal"><a href="<?= e(SOCIAL_LINKS['github']) ?>" rel="noopener noreferrer" target="_blank"><?= te('plans.github_link') ?><span class="visually-hidden"> (<?= te('a11y.new_tab') ?>)</span></a></p>
</section>

<section class="section" id="future" aria-labelledby="future-title">
    <h2 id="future-title"><?= te('plans.future_h') ?></h2>
    <p class="callout reveal"><?= te('plans.future_p') ?></p>
</section>
<?php
render_footer();
