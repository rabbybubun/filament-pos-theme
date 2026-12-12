# Changelog

All notable changes to `rabbybubun/filament-pos-theme` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.2.0] - 2026-12-12

### Added
- POS components (CSS + Blade/Livewire-ready `<x-fpt-pos-*>` anonymous
  components, publishable views): cart drawer (sticky column on desktop,
  slide-over + overlay + FAB on mobile), barcode/SKU search, customer
  select, quantity stepper, payment split across cash / bKash / card with
  quick-cash chips and paid/change/due summary, and hold/resume sale UI.
- Config: `payment_methods` and `quick_amounts`.
- Interactive demo updated with all components (mobile verified at 390px)
  and new screenshots.

## [1.0.0] - 2026-12-12

### Added
- Initial release.
- Dense POS/CRM stylesheet (`resources/css/theme.css`): compact tables with tabular
  numbers and summary rows, tighter sidebar/topbar, consistent buttons, semantic
  status badges, compact forms/modals/dropdowns/notifications.
- Light and dark mode via Filament's `.dark` class, all colours exposed as
  `--fpt-*` CSS custom properties.
- Print styles for 58mm/80mm thermal receipts (`.fpt-receipt`) and A4 invoices
  (`.fpt-invoice`); panel chrome hidden when printing.
- Responsive rules (tablet table scroll, mobile touch targets) and
  `prefers-reduced-motion` support.
- Opt-in POS helper classes: `.fpt-pos-grid`, `.fpt-pos-tile`, `.fpt-cart-total`,
  `.fpt-money`, `.fpt-status-paid|due|partial`.
- `FilamentPosThemeServiceProvider` registering the theme CSS as a Filament asset
  (Filament v3 and v4), with publishable config and stylesheet.
- Config file (`config/filament-pos-theme.php`), CI workflow (PHP lint + CSS checks),
  and a dependency-free test asserting the provider and stylesheet exist.
