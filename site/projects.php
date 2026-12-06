<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('projects');
?>
<header class="page-header reveal">
    <h1><?= t('projects.title') ?></h1>
    <p class="lead"><?= t('projects.lead') ?></p>
</header>

<section class="section" id="projects" aria-labelledby="projects-title">
    <h2 id="projects-title"><?= t('projects.projects_h') ?></h2>
    <p class="reveal"><?= t('projects.projects_p') ?></p>
    <p class="reveal"><a href="<?= e(SOCIAL_LINKS['github']) ?>" rel="noopener noreferrer" target="_blank"><?= t('projects.github_link') ?><span class="visually-hidden"> (<?= t('a11y.new_tab') ?>)</span></a></p>
</section>

<section class="section" id="skills" aria-labelledby="skills-title">
    <h2 id="skills-title"><?= t('projects.skills_h') ?></h2>
    <ul class="card-grid">
<?php foreach (tl('projects.skills') as [$skill, $course]): ?>
        <li class="card reveal">
            <h3><?= e($skill) ?></h3>
            <p class="muted"><?= t('projects.source') ?> <?= e($course) ?></p>
        </li>
<?php endforeach; ?>
    </ul>
</section>
<?php
render_footer();
