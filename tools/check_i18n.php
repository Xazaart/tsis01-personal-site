<?php
/**
 * Compare site/lang/kk.php, ru.php and en.php.
 *
 *   php tools/check_i18n.php              report: missing / extra keys, strings identical to English
 *   php tools/check_i18n.php --markdown   also print a Markdown table key | KK | RU | EN
 *
 * Reference set of keys = English (en.php). Exit code 1 if anything is missing or extra.
 */
declare(strict_types=1);

define('APP', true);

const LANG_DIR = __DIR__ . '/../site/lang/';
const LANGS    = ['kk', 'ru', 'en'];

/**
 * Keys whose value is legitimately the same in every language
 * (brand names, language names, code identifiers).
 */
const SAME_AS_EN_ALLOWED = [
    'lang.names.kk', 'lang.names.ru', 'lang.names.en',
    'lang.short.kk', 'lang.short.ru', 'lang.short.en',
    'contact.labels.github', 'contact.labels.telegram', 'contact.labels.instagram',
    'projects.skills.0.0',            // "Python, C++"
    'education.school_period',        // "2011 — 2024"
];

/** @return array<string, string> flat "a.b.c" => value */
function flatten(array $a, string $prefix = ''): array
{
    $out = [];
    foreach ($a as $k => $v) {
        $key = $prefix === '' ? (string) $k : $prefix . '.' . $k;
        if (is_array($v)) {
            $out += flatten($v, $key);
        } else {
            $out[$key] = (string) $v;
        }
    }
    return $out;
}

$flat = [];
foreach (LANGS as $l) {
    $flat[$l] = flatten(require LANG_DIR . $l . '.php');
}
$reference = array_keys($flat['en']);
$problems  = 0;

echo "Reference: en.php, " . count($reference) . " keys\n\n";

foreach (['kk', 'ru'] as $l) {
    $missing = array_diff($reference, array_keys($flat[$l]));
    $extra   = array_diff(array_keys($flat[$l]), $reference);
    $same    = [];
    foreach ($flat[$l] as $key => $value) {
        if (isset($flat['en'][$key]) && $value === $flat['en'][$key] && !in_array($key, SAME_AS_EN_ALLOWED, true)) {
            $same[] = $key;
        }
    }
    $empty = array_keys(array_filter($flat[$l], fn ($v) => trim($v) === '' || stripos($v, 'TODO') !== false));

    echo "== $l.php: " . count($flat[$l]) . " keys ==\n";
    echo '  missing (' . count($missing) . '): ' . ($missing ? implode(', ', $missing) : '—') . "\n";
    echo '  extra   (' . count($extra) . '): ' . ($extra ? implode(', ', $extra) : '—') . "\n";
    echo '  same as English (' . count($same) . '): ' . ($same ? implode(', ', $same) : '—') . "\n";
    echo '  empty / TODO (' . count($empty) . '): ' . ($empty ? implode(', ', $empty) : '—') . "\n";
    if ($l === 'kk' && !preg_match('/[әғқңөұүһі]/u', implode(' ', $flat['kk']))) {
        echo "  WARNING: no Kazakh-specific letters found\n";
        $problems++;
    }
    echo "\n";
    $problems += count($missing) + count($extra) + count($same) + count($empty);
}

if (in_array('--markdown', $argv, true)) {
    $cell = fn (string $s) => str_replace(['|', "\n"], ['\\|', ' '], $s);
    echo "| Key | KK | RU | EN |\n|---|---|---|---|\n";
    foreach ($reference as $key) {
        echo '| `' . $key . '` | ' . $cell($flat['kk'][$key] ?? '**MISSING**') . ' | '
            . $cell($flat['ru'][$key] ?? '**MISSING**') . ' | ' . $cell($flat['en'][$key]) . " |\n";
    }
}

echo $problems === 0 ? "RESULT: OK — all languages complete\n" : "RESULT: $problems problem(s)\n";
exit($problems === 0 ? 0 : 1);
