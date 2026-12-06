<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

http_response_code(404);
render_header('notfound');
?>
<header class="page-header">
    <h1><?= te('notfound.title') ?></h1>
    <p class="lead"><?= te('notfound.p') ?></p>
    <p><a class="button" href="<?= e(page_url('home')) ?>"><?= te('notfound.back') ?></a></p>
</header>
<?php
render_footer();
