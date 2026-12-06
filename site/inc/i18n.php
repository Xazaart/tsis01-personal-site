<?php
/**
 * Language handling: whitelist kk|ru|en, ?lang= parameter, cookie, Accept-Language; translation lookup.
 */
declare(strict_types=1);

if (!defined('APP')) { http_response_code(404); exit; }

/* ---------- language ---------- */

function detect_lang(): string
{
    $fromQuery = $_GET['lang'] ?? null;
    if (is_string($fromQuery) && in_array($fromQuery, SUPPORTED_LANGS, true)) {
        setcookie(LANG_COOKIE, $fromQuery, [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'secure'   => is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return $fromQuery;
    }

    $fromCookie = $_COOKIE[LANG_COOKIE] ?? null;
    if (is_string($fromCookie) && in_array($fromCookie, SUPPORTED_LANGS, true)) {
        return $fromCookie;
    }

    // Accept-Language: "ru-RU,ru;q=0.9,en;q=0.8" -> first supported primary tag
    $header = (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    foreach (explode(',', $header) as $part) {
        $code = strtolower(substr(trim($part), 0, 2));
        if (in_array($code, SUPPORTED_LANGS, true)) {
            return $code;
        }
    }
    return DEFAULT_LANG;
}

$LANG = detect_lang();
/** @var array<string, mixed> $STRINGS */
$STRINGS = require __DIR__ . '/../lang/' . $LANG . '.php';

/**
 * Look up a translation by dot path, e.g. t('nav.home').
 * Returns the key itself (visible in tests) if it is missing.
 */
function tr(string $key): mixed
{
    global $STRINGS;
    $node = $STRINGS;
    foreach (explode('.', $key) as $part) {
        if (!is_array($node) || !array_key_exists($part, $node)) {
            return '[' . $key . ']';
        }
        $node = $node[$part];
    }
    return $node;
}

/** Translation as string. */
function t(string $key): string
{
    $v = tr($key);
    return is_string($v) ? $v : '[' . $key . ']';
}

/** Translation as list (array). */
function tl(string $key): array
{
    $v = tr($key);
    return is_array($v) ? $v : [];
}

/** Escaped translation — shortcut for templates. */
function te(string $key): string
{
    return e(t($key));
}

/** URL of a page in a given (or current) language. */
function page_url(string $page, ?string $lang = null): string
{
    global $LANG;
    $file = PAGES[$page] ?? 'index.php';
    $file = $file === 'index.php' ? '/' : '/' . $file;
    return $file . '?lang=' . ($lang ?? $LANG);
}

/** Absolute URL (for canonical / hreflang). */
function absolute_url(string $relative): string
{
    $scheme = is_https() ? 'https' : 'http';
    $host   = preg_replace('/[^a-z0-9.\-:]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $rel    = ltrim(preg_replace('#^\./#', '', $relative), '/');
    return $scheme . '://' . $host . '/' . $rel;
}
