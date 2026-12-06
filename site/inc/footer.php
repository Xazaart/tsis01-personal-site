<?php
/**
 * Page footer partial: closes <main>, renders the footer and closes the document.
 */
declare(strict_types=1);

if (!defined('APP')) { http_response_code(404); exit; }

function render_footer(): void
{
    $date = date_create(LAST_UPDATED);
    ?>
    </main>

    <footer class="site-footer">
        <p><?= t('footer.updated') ?> <time datetime="<?= LAST_UPDATED ?>"><?= t('footer.updated_date') ?></time></p>
        <p><a href="<?= e(page_url('contact')) ?>#privacy"><?= t('footer.privacy') ?></a> · <?= t('footer.built') ?></p>
        <p>© <?= $date ? $date->format('Y') : '' ?> <?= t('site.name') ?></p>
    </footer>
</div>
</body>
</html>
<?php
}
