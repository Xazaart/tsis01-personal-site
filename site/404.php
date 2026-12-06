<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

http_response_code(404);
render_header('notfound');
?>
<header class="page-header">
    <h1><?= t('notfound.title') ?></h1>
    <p class="lead"><?= t('notfound.p') ?></p>
    <p><a class="button" href="<?= e(page_url('home')) ?>"><?= t('notfound.back') ?></a></p>
</header>
<?php
render_footer();
