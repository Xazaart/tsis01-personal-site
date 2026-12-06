<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

render_header('home');
?>
<section class="hero" aria-labelledby="page-title">
    <div class="hero__text reveal">
        <p class="eyebrow"><?= t('home.eyebrow') ?></p>
        <h1 id="page-title"><?= t('home.title') ?></h1>
        <p class="lead"><?= t('home.lead') ?></p>
        <p><?= t('home.p2') ?></p>
        <p><a class="button" href="<?= e(page_url('contact')) ?>"><?= t('home.cta') ?></a></p>
    </div>
    <figure class="hero__photo reveal">
        <?= picture('arsen-laptop', 'home.photo_alt', 1200, 675, 'photo', true) ?>
    </figure>
</section>

<section class="section" aria-labelledby="explore-title">
    <h2 id="explore-title"><?= t('home.explore') ?></h2>
    <ul class="card-grid card-grid--masonry">
<?php foreach (array_slice(array_keys(PAGES), 1) as $key): ?>
        <li class="card card--link card--cover reveal">
            <span class="card__cover" aria-hidden="true"></span>
            <h3><a href="<?= e(page_url($key)) ?>"><?= t('nav.' . $key) ?></a></h3>
            <p><?= t('home.cards.' . $key) ?></p>
        </li>
<?php endforeach; ?>
    </ul>
</section>
<?php
render_footer();
