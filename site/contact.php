<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

/*
 * Contact form.
 * - Validated on the server (JS only adds instant feedback).
 * - CSRF token kept in the session; a hidden honeypot field catches bots.
 * - Nothing is stored or e-mailed by the server (free hosting has no mail()):
 *   on success the visitor gets a mailto: link with the message prefilled.
 */
session_start([
    'cookie_httponly' => true,
    'cookie_secure'   => is_https(),
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$values  = ['name' => '', 'email' => '', 'message' => ''];
$errors  = [];
$mailto  = null;
$isPost  = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if ($isPost) {
    foreach ($values as $field => $_) {
        $raw = $_POST[$field] ?? '';
        $values[$field] = is_string($raw) ? trim(str_replace("\0", '', $raw)) : '';
    }
    $token    = $_POST['csrf'] ?? '';
    $honeypot = $_POST['website'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        $errors['form'] = 'csrf';
    }

    $nameLen = str_length($values['name']);
    if ($values['name'] === '') {
        $errors['name'] = 'name_required';
    } elseif ($nameLen < 2 || $nameLen > 80) {
        $errors['name'] = 'name_length';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'email_required';
    } elseif (strlen($values['email']) > 254 || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'email_invalid';
    }

    $msgLen = str_length($values['message']);
    if ($values['message'] === '') {
        $errors['message'] = 'message_required';
    } elseif ($msgLen < 10 || $msgLen > 2000) {
        $errors['message'] = 'message_length';
    }

    if ($errors === [] && $honeypot === '') {
        $body = $values['message'] . "\n\n" . t('contact.mail_from') . ' ' . $values['name'] . ' <' . $values['email'] . '>';
        $mailto = 'mailto:' . OWNER_EMAIL
            . '?subject=' . rawurlencode(t('contact.mail_subject'))
            . '&body=' . rawurlencode($body);
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); // one token per successful submit
    } elseif ($errors === []) {
        // Honeypot filled: pretend success without producing anything useful.
        $mailto = 'mailto:' . OWNER_EMAIL;
    }
}

/** Attributes for an input: aria-invalid + aria-describedby when it has an error. */
function field_attrs(string $field, array $errors, string $hintId = ''): string
{
    $ids = array_filter([$hintId, isset($errors[$field]) ? $field . '-error' : '']);
    $out = isset($errors[$field]) ? ' aria-invalid="true"' : '';
    return $out . ($ids ? ' aria-describedby="' . e(implode(' ', $ids)) . '"' : '');
}

render_header('contact');
?>
<header class="page-header reveal">
    <h1><?= te('contact.title') ?></h1>
    <p class="lead"><?= te('contact.lead') ?></p>
</header>

<section class="section" id="links" aria-labelledby="links-title">
    <h2 id="links-title"><?= te('contact.links_h') ?></h2>
    <dl class="contact-list">
        <div><dt><?= te('contact.labels.email') ?></dt><dd><a href="mailto:<?= e(OWNER_EMAIL) ?>"><?= e(OWNER_EMAIL) ?></a></dd></div>
        <div><dt><?= te('contact.labels.telegram') ?></dt><dd><a href="<?= e(SOCIAL_LINKS['telegram']) ?>" rel="noopener noreferrer" target="_blank">@Xazzart<span class="visually-hidden"> (<?= te('a11y.new_tab') ?>)</span></a></dd></div>
        <div><dt><?= te('contact.labels.instagram') ?></dt><dd><a href="<?= e(SOCIAL_LINKS['instagram']) ?>" rel="noopener noreferrer" target="_blank">@xazaart<span class="visually-hidden"> (<?= te('a11y.new_tab') ?>)</span></a></dd></div>
        <div><dt><?= te('contact.labels.github') ?></dt><dd><a href="<?= e(SOCIAL_LINKS['github']) ?>" rel="noopener noreferrer" target="_blank">github.com/Xazaart<span class="visually-hidden"> (<?= te('a11y.new_tab') ?>)</span></a></dd></div>
    </dl>
</section>

<section class="section" id="write" aria-labelledby="form-title">
    <h2 id="form-title"><?= te('contact.form_h') ?></h2>
    <p><?= te('contact.form_intro') ?></p>

<?php if ($mailto !== null): ?>
    <div class="notice notice--success" role="status" tabindex="-1" id="form-result">
        <h3><?= te('contact.success_h') ?></h3>
        <p><?= te('contact.success_p') ?></p>
        <p><a class="button" href="<?= e($mailto) ?>"><?= te('contact.open_mail') ?></a></p>
    </div>
<?php else: ?>
<?php if ($errors !== []): ?>
    <div class="notice notice--error" role="alert" tabindex="-1" id="form-result">
        <p><strong><?= te('contact.errors.summary') ?></strong></p>
        <ul>
<?php foreach ($errors as $field => $code): ?>
            <li><?php if ($field !== 'form'): ?><a href="#<?= e($field) ?>"><?= te('contact.errors.' . $code) ?></a><?php else: ?><?= te('contact.errors.' . $code) ?><?php endif; ?></li>
<?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
    <form class="form" method="post" action="<?= e(page_url('contact')) ?>#form-title" novalidate
          data-msg-name-required="<?= te('contact.errors.name_required') ?>"
          data-msg-name-length="<?= te('contact.errors.name_length') ?>"
          data-msg-email-required="<?= te('contact.errors.email_required') ?>"
          data-msg-email-invalid="<?= te('contact.errors.email_invalid') ?>"
          data-msg-message-required="<?= te('contact.errors.message_required') ?>"
          data-msg-message-length="<?= te('contact.errors.message_length') ?>">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div class="hp" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="field">
            <label for="name"><?= te('contact.form.name') ?> <span class="req">(<?= te('contact.form.required') ?>)</span></label>
            <input type="text" id="name" name="name" autocomplete="name" required minlength="2" maxlength="80"
                   value="<?= e($values['name']) ?>"<?= field_attrs('name', $errors) ?>>
            <p class="field__error" id="name-error"<?= isset($errors['name']) ? '' : ' hidden' ?>><?= isset($errors['name']) ? te('contact.errors.' . $errors['name']) : '' ?></p>
        </div>

        <div class="field">
            <label for="email"><?= te('contact.form.email') ?> <span class="req">(<?= te('contact.form.required') ?>)</span></label>
            <input type="email" id="email" name="email" autocomplete="email" required maxlength="254" inputmode="email"
                   value="<?= e($values['email']) ?>"<?= field_attrs('email', $errors) ?>>
            <p class="field__error" id="email-error"<?= isset($errors['email']) ? '' : ' hidden' ?>><?= isset($errors['email']) ? te('contact.errors.' . $errors['email']) : '' ?></p>
        </div>

        <div class="field">
            <label for="message"><?= te('contact.form.message') ?> <span class="req">(<?= te('contact.form.required') ?>)</span></label>
            <p class="field__hint" id="message-hint"><?= te('contact.form.hint_message') ?></p>
            <textarea id="message" name="message" rows="6" required minlength="10" maxlength="2000"<?= field_attrs('message', $errors, 'message-hint') ?>><?= e($values['message']) ?></textarea>
            <p class="field__error" id="message-error"<?= isset($errors['message']) ? '' : ' hidden' ?>><?= isset($errors['message']) ? te('contact.errors.' . $errors['message']) : '' ?></p>
        </div>

        <button class="button" type="submit"><?= te('contact.form.submit') ?></button>
    </form>
<?php endif; ?>
</section>

<section class="section" id="privacy" aria-labelledby="privacy-title">
    <h2 id="privacy-title"><?= te('contact.privacy_h') ?></h2>
    <ul class="privacy-list">
<?php foreach (tl('contact.privacy') as $line): ?>
        <li><?= e($line) ?></li>
<?php endforeach; ?>
    </ul>
</section>
<?php
render_footer();
