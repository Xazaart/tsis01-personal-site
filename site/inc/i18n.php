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
// Safe include: $LANG is guaranteed to be one of SUPPORTED_LANGS (whitelist above).
/** @var array<string, mixed> $STRINGS */
$STRINGS = require __DIR__ . '/../lang/' . $LANG . '.php';
/** @var array<string, mixed>|null $FALLBACK English strings, loaded only when a key is missing. */
$FALLBACK = null;

/** Walk a dot path ("nav.home") through a nested array; null if absent. */
function lookup(array $strings, string $key): mixed
{
    $node = $strings;
    foreach (explode('.', $key) as $part) {
        if (!is_array($node) || !array_key_exists($part, $node)) {
            return null;
        }
        $node = $node[$part];
    }
    return $node;
}

/**
 * Raw translation value. Missing key → English fallback + entry in the PHP error log;
 * missing in English too → "[key]" so tests can detect it.
 */
function t_value(string $key): mixed
{
    global $STRINGS, $FALLBACK, $LANG;
    $value = lookup($STRINGS, $key);
    if ($value !== null) {
        return $value;
    }
    error_log(sprintf('[i18n] missing key "%s" for language "%s", using en', $key, $LANG));
    $FALLBACK ??= require __DIR__ . '/../lang/en.php';
    return lookup($FALLBACK, $key) ?? '[' . $key . ']';
}

/** Translation for HTML output — always escaped with htmlspecialchars. */
function t(string $key): string
{
    $v = t_value($key);
    return e(is_string($v) ? $v : '[' . $key . ']');
}

/** Unescaped translation — only for non-HTML contexts (e.g. mailto: body, then URL-encoded). */
function t_raw(string $key): string
{
    $v = t_value($key);
    return is_string($v) ? $v : '[' . $key . ']';
}

/** Translation as list (array); items must be escaped with e() by the caller. */
function tl(string $key): array
{
    $v = t_value($key);
    return is_array($v) ? $v : [];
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
