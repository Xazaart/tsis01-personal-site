<?php
/**
 * Unit checks for inc/i18n.php: whitelist, escaping, English fallback with error log.
 * Run: php tests/check_i18n.php
 */
declare(strict_types=1);

$_SERVER['SCRIPT_FILENAME'] = __FILE__;
$_GET['lang'] = '../../etc/passwd';          // malicious value must be ignored
$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'ru-RU,ru;q=0.9';
ini_set('error_log', sys_get_temp_dir() . '/i18n-test.log');
@unlink(ini_get('error_log'));
ob_start();
require __DIR__ . '/../site/inc/bootstrap.php';
ob_end_clean();

$fail = 0;
function check(string $name, bool $ok): void
{
    global $fail;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
    $fail += $ok ? 0 : 1;
}

check('invalid ?lang ignored, Accept-Language ru used', $LANG === 'ru');
check('t() returns translation', t('nav.home') === 'Главная');
$STRINGS['site']['name'] = '<b>"x"</b>';
check('t() escapes HTML', t('site.name') === '&lt;b&gt;&quot;x&quot;&lt;/b&gt;');
unset($STRINGS['nav']['contact']);
check('missing key falls back to English', t('nav.contact') === 'Contact');
check('fallback is written to the error log', str_contains((string) @file_get_contents(ini_get('error_log')), 'missing key "nav.contact"'));
check('key missing everywhere is visible as [key]', t('no.such.key') === '[no.such.key]');
exit($fail ? 1 : 0);
