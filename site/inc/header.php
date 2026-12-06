<?php
/**
 * Page header partial: <head>, sidebar with identity, language switcher, navigation; image helper.
 */
declare(strict_types=1);

if (!defined('APP')) { http_response_code(404); exit; }

/** Responsive image: WebP with JPEG fallback, explicit size to avoid layout shift. */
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

/** Language switcher: real links to the same page in the other languages. */
function language_switcher(string $page): string
{
    global $LANG;
    $html = '<nav class="lang-switch" aria-label="' . t('a11y.lang_label') . '"><ul>';
    foreach (SUPPORTED_LANGS as $code) {
        $current = $code === $LANG;
        $html .= '<li><a href="' . e(page_url($page, $code)) . '"'
            . ' lang="' . $code . '" hreflang="' . $code . '"'
            . ' title="' . t('lang.names.' . $code) . '"'
            . ($current ? ' aria-current="true"' : '')
            . '><span aria-hidden="true">' . t('lang.short.' . $code) . '</span>'
            . '<span class="visually-hidden">' . t('lang.names.' . $code) . '</span></a></li>';
    }
    return $html . '</ul></nav>';
}

function render_header(string $page): void
{
    global $LANG;
    $title       = t_raw('pages.' . $page . '.title');
    $description = t_raw('pages.' . $page . '.description');
    ?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="author" content="<?= t('site.name') ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= t('lang.locale') ?>">
    <link rel="canonical" href="<?= e(absolute_url(page_url($page))) ?>">
<?php foreach (SUPPORTED_LANGS as $code): ?>
    <link rel="alternate" hreflang="<?= $code ?>" href="<?= e(absolute_url(page_url($page, $code))) ?>">
<?php endforeach; ?>
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/inter-var-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/fonts.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/main.js" defer></script>
</head>
<body>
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

        <?= language_switcher($page) ?>

        <nav id="site-nav" class="site-nav" aria-label="<?= t('a11y.main_nav') ?>">
            <ul>
<?php foreach (array_keys(PAGES) as $key): ?>
                <li><a href="<?= e(page_url($key)) ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= t('nav.' . $key) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>

        <ul class="social" aria-label="<?= t('a11y.social') ?>">
<?php foreach (SOCIAL_LINKS as $key => $url): ?>
            <li><a href="<?= e($url) ?>" rel="noopener noreferrer me" target="_blank"><?= t('contact.labels.' . $key) ?><span class="visually-hidden"> (<?= t('a11y.new_tab') ?>)</span></a></li>
<?php endforeach; ?>
        </ul>
    </header>

    <main id="main" class="content" tabindex="-1">
<?php
}
