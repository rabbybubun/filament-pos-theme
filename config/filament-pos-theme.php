<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Register theme CSS automatically
    |--------------------------------------------------------------------------
    | When true (default), the service provider registers resources/css/theme.css
    | as a Filament CSS asset (Filament v3 and v4). Set to false if you prefer
    | to import the CSS yourself through Vite / your panel theme file.
    */
    'register_asset' => env('FILAMENT_POS_THEME_REGISTER_ASSET', true),

    /*
    |--------------------------------------------------------------------------
    | Asset id / package name
    |--------------------------------------------------------------------------
    | Passed to FilamentAsset::register(). Keep the package name so Filament
    | can resolve the published asset path after `php artisan filament:assets`.
    */
    'asset_id' => 'filament-pos-theme',
    'package' => 'rabbybubun/filament-pos-theme',

    /*
    |--------------------------------------------------------------------------
    | Density
    |--------------------------------------------------------------------------
    | Informational mirror of the CSS custom properties in theme.css.
    | Override the real values in your own CSS after the theme loads, e.g.
    |   :root { --fpt-row-padding-y: .25rem; --fpt-font-size: 13px; }
    */
    'density' => env('FILAMENT_POS_THEME_DENSITY', 'compact'), // compact|comfortable

    /*
    |--------------------------------------------------------------------------
    | Print
    |--------------------------------------------------------------------------
    | Default receipt width used by the .fpt-receipt print helper.
    | Supported values in CSS: 58mm, 80mm (default), a4.
    */
    'receipt_width' => env('FILAMENT_POS_THEME_RECEIPT_WIDTH', '80mm'),

    /*
    |--------------------------------------------------------------------------
    | POS components (v0.2)
    |--------------------------------------------------------------------------
    | Payment methods offered by <x-fpt-pos-payment-split /> and the quick
    | cash chips under it. Keys become the .fpt-pay-{key} CSS modifier
    | (cash = green dot, bkash = bKash pink, card = blue).
    */
    'payment_methods' => [
        'cash' => 'Cash',
        'bkash' => 'bKash',
        'card' => 'Card',
    ],

    'quick_amounts' => [100, 500, 1000, 2000],
];
