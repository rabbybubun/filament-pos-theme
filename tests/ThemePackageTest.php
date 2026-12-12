<?php

declare(strict_types=1);

namespace RabbyBubun\FilamentPosTheme\Tests;

use PHPUnit\Framework\TestCase;
use RabbyBubun\FilamentPosTheme\FilamentPosThemeServiceProvider;

class ThemePackageTest extends TestCase
{
    public function test_service_provider_exists(): void
    {
        $this->assertTrue(
            class_exists(FilamentPosThemeServiceProvider::class),
            'FilamentPosThemeServiceProvider class should exist'
        );
        $this->assertFileExists(__DIR__.'/../src/FilamentPosThemeServiceProvider.php');
    }

    public function test_theme_css_exists_and_covers_dark_and_print(): void
    {
        $cssPath = FilamentPosThemeServiceProvider::themeCssPath();

        $this->assertFileExists($cssPath);

        $css = (string) file_get_contents($cssPath);
        $this->assertNotSame('', trim($css));
        $this->assertStringContainsString('.dark', $css);
        $this->assertStringContainsString('@media print', $css);
        $this->assertStringContainsString('.fpt-receipt', $css);
        $this->assertSame(
            substr_count($css, '{'),
            substr_count($css, '}'),
            'theme.css braces should be balanced'
        );
    }

    public function test_config_and_composer_metadata_exist(): void
    {
        $this->assertFileExists(__DIR__.'/../config/filament-pos-theme.php');

        $composer = json_decode(
            (string) file_get_contents(__DIR__.'/../composer.json'),
            true
        );
        $this->assertSame('rabbybubun/filament-pos-theme', $composer['name'] ?? null);
        $this->assertSame('MIT', $composer['license'] ?? null);
    }
}
