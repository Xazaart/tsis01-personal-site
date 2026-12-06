<?php
/**
 * Page header partial: <head>, sidebar with identity, language switcher, navigation; image helper.
 */
declare(strict_types=1);

if (!defined('APP')) { http_response_code(404); exit; }

/**
 * URL of a static asset with a version parameter (file modification time), so browsers
 * fetch the new file after every upload despite the long cache lifetime in .htaccess.
 *
 * @param string $path Path below /assets/, e.g. "css/style.css".
 * @return string Root-relative URL, e.g. "/assets/css/style.css?v=1796570000". Not escaped.
 */
function asset_url(string $path): string
{
    $file = __DIR__ . '/../assets/' . $path;
    $v    = is_file($file) ? (string) filemtime($file) : '';
    return '/assets/' . $path . ($v !== '' ? '?v=' . $v : '');
}

/**
 * Responsive image: WebP with JPEG fallback, explicit size to avoid layout shift.
 *
 * @param string $name   File name without extension in /assets/img/ (both .webp and .jpg must exist).
 * @param string $altKey Translation key of the alt text.
 * @param int    $width  Intrinsic width in px.
 * @param int    $height Intrinsic height in px.
 * @param string $class  Optional CSS class for the <img>.
 * @param bool   $eager  True for above-the-fold images (fetchpriority=high), otherwise lazy.
 * @return string HTML <picture> element.
 */
function picture(string $name, string $altKey, int $width, int $height, string $class = '', bool $eager = false): string
{
    $base = '/assets/img/' . $name;
    return '<picture>'
        . '<source srcset="' . e($base . '.webp') . '" type="image/webp">'
        . '<img src="' . e($base . '.jpg') . '" alt="' . t($altKey) . '"'
        . ' width="' . $width . '" height="' . $height . '"'
        . ($class !== '' ? ' class="' . e($class) . '"' : '')
        . ($eager ? ' fetchpriority="high"' : ' loading="lazy"')
        . ' decoding="async"></picture>';
}

/**
 * Language switcher: real links to the current page in every supported language.
 * Each link carries lang/hreflang of its target; the current one gets aria-current.
 *
 * @return string HTML <nav>.
 */
function language_switcher(): string
{
    global $LANG;
    $html = '<nav class="lang-switch" aria-label="' . t('a11y.lang_label') . '"><ul>';
    foreach (SUPPORTED_LANGS as $code) {
        $name  = t('lang.names.' . $code);
        $html .= '<li><a href="' . e(lang_url($code)) . '"'
            . ' lang="' . $code . '" hreflang="' . $code . '"'
            . ' title="' . $name . '"'
            . ($code === $LANG ? ' aria-current="true"' : '')
            . '><span aria-hidden="true">' . t('lang.short.' . $code) . '</span>'
            . '<span class="visually-hidden">' . $name . '</span></a></li>';
    }
    return $html . '</ul></nav>';
}

/**
 * Output everything from <!DOCTYPE> up to the opening <main>: meta tags, canonical and
 * hreflang links, skip link, sidebar (identity, menu button, language switcher,
 * navigation, social links). Closed by render_footer().
 *
 * @param string $page Key from PAGES (or "notfound"); also used for title/description keys.
 */
function render_header(string $page): void
{
    global $LANG, $PAGE;
    $PAGE        = $page;
    $title       = t('pages.' . $page . '.title');
    $description = t('pages.' . $page . '.description');
    ?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <meta name="description" content="<?= $description ?>">
    <meta name="author" content="<?= t('site.name') ?>">
    <meta property="og:title" content="<?= $title ?>">
    <meta property="og:description" content="<?= $description ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= t('lang.locale') ?>">
    <link rel="canonical" href="<?= e(absolute_url(page_url($page))) ?>">
<?php foreach (SUPPORTED_LANGS as $code): ?>
    <link rel="alternate" hreflang="<?= $code ?>" href="<?= e(absolute_url(lang_url($code))) ?>">
<?php endforeach; ?>
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/inter-var-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset_url('css/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
    <script src="<?= e(asset_url('js/main.js')) ?>" defer></script>
</head>
<body data-page="<?= e($page) ?>">
<a class="skip-link" href="#main"><?= t('a11y.skip') ?></a>
<div class="page">
    <header class="sidebar">
        <div class="sidebar__top">
            <a class="identity" href="<?= e(page_url('home')) ?>">
                <?= picture('avatar', 'site.avatar_alt', 320, 320, 'identity__avatar', true) ?>
                <span class="identity__text">
                    <span class="identity__name"><?= t('site.name') ?></span>
                    <span class="identity__role"><?= t('site.role') ?></span>
                </span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span class="menu-toggle__icon" aria-hidden="true"></span>
                <span class="menu-toggle__label"><?= t('a11y.menu') ?></span>
            </button>
        </div>

        <?= language_switcher() ?>

        <nav id="site-nav" class="site-nav" aria-label="<?= t('a11y.main_nav') ?>">
            <ul>
<?php foreach (array_keys(PAGES) as $key): ?>
                <li><a href="<?= e(page_url($key)) ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= t('nav.' . $key) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>

        <ul class="social" aria-label="<?= t('a11y.social') ?>">
<?php foreach (SOCIAL_LINKS as $key => [$url]): ?>
            <li><?= external_link($url, t('contact.labels.' . $key), 'noopener noreferrer me') ?></li>
<?php endforeach; ?>
        </ul>
    </header>

    <main id="main" class="content" tabindex="-1">
<?php
}
