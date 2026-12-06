<?php
/**
 * Bootstrap: configuration, security headers and HTML helpers.
 * Loads i18n, header and footer. Included at the top of every page.
 */
declare(strict_types=1);

// Review R-03: never show PHP errors (paths, code) to visitors; they go to the server log only.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

if (realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    http_response_code(404);
    exit;
}

define('APP', true);

const SUPPORTED_LANGS = ['kk', 'ru', 'en'];
const DEFAULT_LANG    = 'kk';
const LANG_COOKIE     = 'lang';
const OWNER_EMAIL     = 'abilmazinarsen@gmail.com';
const LAST_UPDATED    = '2026-12-06';

/** Pages of the main navigation: key => file name. Order = menu order. */
const PAGES = [
    'home'       => 'index.php',
    'education'  => 'education.php',
    'subjects'   => 'subjects.php',
    'activities' => 'activities.php',
    'projects'   => 'projects.php',
    'plans'      => 'plans.php',
    'contact'    => 'contact.php',
];

/** Public profiles: key => [url, visible handle]. Order = order on the page. */
const SOCIAL_LINKS = [
    'telegram'  => ['https://t.me/Xazzart', '@Xazzart'],
    'instagram' => ['https://www.instagram.com/xazaart/', '@xazaart'],
    'github'    => ['https://github.com/Xazaart', 'github.com/Xazaart'],
];

/* ---------- security headers (also set in .htaccess where supported) ---------- */
header('Content-Type: text/html; charset=UTF-8');
header("Content-Security-Policy: default-src 'self'; img-src 'self'; style-src 'self'; script-src 'self'; font-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

// HSTS (review R-04, corrected by the owner): sent only on HTTPS responses, after HTTPS on
// arsenabilmazhin.freedev.app was verified (valid certificate, http → https) on 06.12.2026.
// No includeSubDomains / preload: the parent domain is a shared free hosting domain.
if (is_https()) {
    header('Strict-Transport-Security: max-age=31536000');
}

/* ---------- helpers ---------- */

/** Escape a value for HTML output (text and attribute context). */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Link to an external site in a new tab, with a screen-reader hint.
 * $labelHtml must already be escaped (e.g. the result of t() or e()).
 */
function external_link(string $url, string $labelHtml, string $rel = 'noopener noreferrer'): string
{
    return '<a href="' . e($url) . '" rel="' . e($rel) . '" target="_blank">' . $labelHtml
        . '<span class="visually-hidden"> (' . t('a11y.new_tab') . ')</span></a>';
}

/** Unicode-aware string length that works without mbstring. */
function str_length(string $s): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($s, 'UTF-8');
    }
    return (int) preg_match_all('/./us', $s);
}

require __DIR__ . '/i18n.php';
require __DIR__ . '/header.php';
require __DIR__ . '/footer.php';
