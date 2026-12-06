<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

render_header('home');
?>
<section class="hero" aria-labelledby="page-title">
    <div class="hero__text reveal">
        <p class="eyebrow"><?= te('home.eyebrow') ?></p>
        <h1 id="page-title"><?= te('home.title') ?></h1>
        <p class="lead"><?= te('home.lead') ?></p>
        <p><?= te('home.p2') ?></p>
        <p><a class="button" href="<?= e(page_url('contact')) ?>"><?= te('home.cta') ?></a></p>
    </div>
    <figure class="hero__photo reveal">
        <?= picture('arsen-laptop', 'home.photo_alt', 1200, 675, 'photo', true) ?>
    </figure>
</section>

<section class="section" aria-labelledby="explore-title">
    <h2 id="explore-title"><?= te('home.explore') ?></h2>
    <ul class="card-grid">
<?php foreach (['education', 'interests', 'plans', 'contact'] as $key): ?>
        <li class="card card--link reveal">
            <h3><a href="<?= e(page_url($key)) ?>"><?= te('nav.' . $key) ?></a></h3>
            <p><?= te('home.cards.' . $key) ?></p>
        </li>
<?php endforeach; ?>
    </ul>
</section>
<?php
render_footer();
