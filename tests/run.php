<?php

declare(strict_types=1);

/**
 * Dependency-free smoke test: `php tests/run.php`
 * Asserts the service provider and theme CSS exist and are sane, without
 * needing Composer autoload, Laravel, Filament, or PHPUnit.
 */

$root = dirname(__DIR__);
$failures = [];

$check = static function (bool $ok, string $label) use (&$failures): void {
    echo ($ok ? 'PASS' : 'FAIL')."  {$label}\n";
    if (! $ok) {
        $failures[] = $label;
    }
};

$provider = $root.'/src/FilamentPosThemeServiceProvider.php';
$cssPath = $root.'/resources/css/theme.css';

$check(is_file($provider), 'service provider file exists');
$check(
    is_file($provider) && str_contains((string) file_get_contents($provider), 'class FilamentPosThemeServiceProvider'),
    'service provider class is declared'
);
$check(is_file($cssPath), 'resources/css/theme.css exists');

$css = is_file($cssPath) ? (string) file_get_contents($cssPath) : '';
$check(trim($css) !== '', 'theme.css is not empty');
$check(str_contains($css, '.dark'), 'theme.css covers dark mode (.dark)');
$check(str_contains($css, '@media print'), 'theme.css has print styles');
$check(str_contains($css, '.fpt-receipt') && str_contains($css, '.fpt-invoice'), 'theme.css has receipt + invoice print helpers');
$check(substr_count($css, '{') === substr_count($css, '}'), 'theme.css braces are balanced');
$check(is_file($root.'/config/filament-pos-theme.php'), 'config file exists');
$check(is_file($root.'/LICENSE') && is_file($root.'/README.md'), 'LICENSE and README exist');

$composer = json_decode((string) @file_get_contents($root.'/composer.json'), true);
$check(($composer['name'] ?? null) === 'rabbybubun/filament-pos-theme', 'composer.json name is rabbybubun/filament-pos-theme');
$check(($composer['license'] ?? null) === 'MIT', 'composer.json license is MIT');

if ($failures !== []) {
    fwrite(STDERR, "\n".count($failures)." check(s) failed.\n");
    exit(1);
}

echo "\nAll checks passed.\n";
