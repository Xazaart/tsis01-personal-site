<?php
/**
 * Automated check: every translation key exists in all languages and no value is empty.
 * Run: php tests/check_translations.php   (exit code 1 on failure)
 */
declare(strict_types=1);

define('APP', true);
$dir   = __DIR__ . '/../site/lang/';
$langs = ['kk', 'ru', 'en'];
$data  = [];
foreach ($langs as $l) {
    $data[$l] = require $dir . $l . '.php';
}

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

$flat = array_map('flatten', $data);
$all  = array_unique(array_merge(...array_values(array_map("array_keys", $flat))));
$fail = 0;
foreach ($all as $key) {
    foreach ($langs as $l) {
        if (!array_key_exists($key, $flat[$l])) {
            echo "MISSING  [$l] $key\n";
            $fail++;
        } elseif (trim($flat[$l][$key]) === '') {
            echo "EMPTY    [$l] $key\n";
            $fail++;
        } elseif (stripos($flat[$l][$key], 'TODO') !== false) {
            echo "TODO     [$l] $key\n";
            $fail++;
        }
    }
}
// Kazakh file must actually contain Kazakh-specific letters.
if (!preg_match('/[әғқңөұүһі]/u', implode(' ', $flat['kk']))) {
    echo "kk.php contains no Kazakh-specific letters\n";
    $fail++;
}
echo $fail === 0 ? 'OK: ' . count($all) . " keys present in kk/ru/en\n" : "FAILED: $fail problem(s)\n";
exit($fail === 0 ? 0 : 1);
