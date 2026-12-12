<?php

declare(strict_types=1);

namespace RabbyBubun\FilamentPosTheme;

use Illuminate\Support\ServiceProvider;

/**
 * Registers the POS/CRM theme CSS with Filament (v3 and v4) and publishes
 * the config + stylesheet for apps that prefer to build it with Vite.
 *
 * Filament is intentionally NOT a hard composer dependency: this package is
 * pure CSS + registration glue, so it can be installed alongside either
 * Filament major version without forcing an upgrade. When Filament's asset
 * classes are absent (e.g. CLI tooling, tests), registration is skipped
 * silently instead of fataling.
 */
class FilamentPosThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/filament-pos-theme.php',
            'filament-pos-theme'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/filament-pos-theme.php' => config_path('filament-pos-theme.php'),
            ], 'filament-pos-theme-config');

            $this->publishes([
                __DIR__.'/../resources/css/theme.css' => resource_path('css/filament-pos-theme.css'),
            ], 'filament-pos-theme-css');
        }

        if (! config('filament-pos-theme.register_asset', true)) {
            return;
        }

        $this->registerThemeAsset();
    }

    /**
     * Register theme.css as a Filament CSS asset.
     *
     * Filament v3: Filament\Support\Facades\FilamentAsset + Filament\Support\Assets\Css
     * Filament v4: same facade/asset classes (panel theming additionally
     *              supports ->viteTheme() / ->theme() in the panel provider).
     * Both accept Css::make($id, $path) and a named `package:` argument.
     */
    protected function registerThemeAsset(): void
    {
        $facade = 'Filament\\Support\\Facades\\FilamentAsset';
        $cssAsset = 'Filament\\Support\\Assets\\Css';

        if (! class_exists($facade) || ! class_exists($cssAsset)) {
            return;
        }

        $cssPath = __DIR__.'/../resources/css/theme.css';

        if (! is_file($cssPath)) {
            return;
        }

        $facade::register(
            [
                $cssAsset::make(
                    (string) config('filament-pos-theme.asset_id', 'filament-pos-theme'),
                    $cssPath
                ),
            ],
            package: (string) config('filament-pos-theme.package', 'rabbybubun/filament-pos-theme')
        );
    }

    /**
     * Absolute path to the bundled stylesheet (handy for Vite/manual import
     * and for tests).
     */
    public static function themeCssPath(): string
    {
        return __DIR__.'/../resources/css/theme.css';
    }
}
