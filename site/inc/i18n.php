<?php
/**
 * Language handling and translation lookup.
 *
 * Language order: ?lang= (whitelist kk|ru|en, remembered in a cookie) → cookie →
 * Accept-Language → DEFAULT_LANG. Texts live in site/lang/{kk,ru,en}.php.
 *
 * Globals set here: $LANG (current language), $STRINGS (its texts), $FALLBACK (English,
 * loaded lazily), $PAGE (current page key, set by render_header()).
 */
declare(strict_types=1);

if (!defined('APP')) { http_response_code(404); exit; }

/* ---------- language ---------- */

/**
 * Whitelist check for a language code from any untrusted source.
 *
 * @param mixed $code Value from $_GET, $_COOKIE or a header (may be an array or null).
 * @return bool True only for one of SUPPORTED_LANGS (strict comparison).
 */
function is_supported_lang(mixed $code): bool
{
    return is_string($code) && in_array($code, SUPPORTED_LANGS, true);
}

/**
 * Store the chosen language for one year (HttpOnly, SameSite=Lax, Secure on HTTPS).
 *
 * @param string $lang Already validated language code.
 */
function remember_lang(string $lang): void
{
    setcookie(LANG_COOKIE, $lang, [
        'expires'  => time() + 60 * 60 * 24 * 365,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/**
 * Decide the language of the current request.
 *
 * @return string One of SUPPORTED_LANGS; invalid input is ignored, never echoed.
 */
function detect_lang(): string
{
    $fromQuery = $_GET['lang'] ?? null;
    if (is_supported_lang($fromQuery)) {
        remember_lang($fromQuery);
        return $fromQuery;
    }

    $fromCookie = $_COOKIE[LANG_COOKIE] ?? null;
    if (is_supported_lang($fromCookie)) {
        return $fromCookie;
    }

    // Accept-Language: "ru-RU,ru;q=0.9,en;q=0.8" -> first supported primary tag
    $header = (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    foreach (explode(',', $header) as $part) {
        $code = strtolower(substr(trim($part), 0, 2));
        if (is_supported_lang($code)) {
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
/** @var string|null $PAGE Key of the page being rendered (see PAGES); set by render_header(). */
$PAGE = null;

/* ---------- translation ---------- */

/**
 * Walk a dot path through a nested array.
 *
 * @param array<string, mixed> $strings Language array.
 * @param string $key Dot path, e.g. "nav.home".
 * @return mixed The value, or null if any segment is absent.
 */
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
 * Raw translation value (string or array).
 *
 * Missing key → English fallback + entry in the PHP error log;
 * missing in English too → "[key]" so tests can detect it.
 *
 * @param string $key Dot path.
 * @return mixed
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

/**
 * Unescaped translation — only for non-HTML contexts (e.g. mailto: body, then URL-encoded)
 * or for values that the caller escapes itself.
 *
 * @param string $key Dot path to a string.
 * @return string The text, or "[key]" if the key holds an array.
 */
function t_raw(string $key): string
{
    $v = t_value($key);
    return is_string($v) ? $v : '[' . $key . ']';
}

/**
 * Translation for HTML output (text or attribute) — always escaped with htmlspecialchars.
 * Do not wrap the result in e() again.
 *
 * @param string $key Dot path to a string.
 * @return string Escaped text.
 */
function t(string $key): string
{
    return e(t_raw($key));
}

/**
 * Translation as a list; items are NOT escaped — the caller must use e().
 *
 * @param string $key Dot path to an array.
 * @return array<int|string, mixed> Empty array if the key is not a list.
 */
function tl(string $key): array
{
    $v = t_value($key);
    return is_array($v) ? $v : [];
}

/* ---------- URLs ---------- */

/**
 * Root-relative URL of a page in a given (or the current) language.
 *
 * @param string $page Key from PAGES; unknown keys (e.g. "notfound") point to the home page.
 * @param string|null $lang Language code; null = current language.
 * @return string E.g. "/education.php?lang=kk" or "/?lang=en". Not escaped.
 */
function page_url(string $page, ?string $lang = null): string
{
    global $LANG;
    $file = PAGES[$page] ?? 'index.php';
    $file = $file === 'index.php' ? '/' : '/' . $file;
    return $file . '?lang=' . ($lang ?? $LANG);
}

/**
 * URL of the page being rendered in another language (language switcher, hreflang).
 *
 * @param string $lang Language code from SUPPORTED_LANGS.
 * @return string Root-relative URL. Not escaped.
 */
function lang_url(string $lang): string
{
    global $PAGE;
    return page_url($PAGE ?? 'home', $lang);
}

/**
 * Absolute URL for canonical / hreflang links.
 *
 * @param string $relative Root-relative URL, e.g. from page_url().
 * @return string Scheme + sanitised Host header + path. Not escaped.
 */
function absolute_url(string $relative): string
{
    $scheme = is_https() ? 'https' : 'http';
    $host   = preg_replace('/[^a-z0-9.\-:]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $rel    = ltrim(preg_replace('#^\./#', '', $relative), '/');
    return $scheme . '://' . $host . '/' . $rel;
}
