<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('subjects');
?>
<header class="page-header reveal">
    <h1><?= t('subjects.title') ?></h1>
    <p class="lead"><?= t('subjects.lead') ?></p>
</header>

<section class="section" aria-labelledby="subjects-list">
    <h2 id="subjects-list" class="visually-hidden"><?= t('subjects.title') ?></h2>
    <ul class="card-grid card-grid--masonry">
<?php foreach (tl('subjects.list') as [$name, $desc]): ?>
        <li class="card reveal">
            <article>
                <h3><?= e($name) ?></h3>
                <p><?= e($desc) ?></p>
            </article>
        </li>
<?php endforeach; ?>
    </ul>
</section>
<?php
render_footer();
