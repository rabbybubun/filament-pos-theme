# Filament POS Theme

A dense, print-ready **POS / CRM theme for [Filament](https://filamentphp.com)** — compact tables, a tighter sidebar and topbar, clear buttons and status badges, light **and** dark mode, and receipt/invoice print styles. Pure CSS overlay: no Blade views are forked, so Filament upgrades stay painless.

Built for data-heavy admin panels: point-of-sale, inventory, invoicing, and CRM screens where every row on screen counts.

## Features

- **Compact tables** — smaller row padding, uppercase micro headers, tabular numbers, sticky-feel summary/footer rows, hover + selected states
- **Dense chrome** — narrower sidebar, shorter topbar, smaller headings, tighter cards and stat widgets
- **Buttons & badges** — consistent heights, visible focus rings, semantic badge colours (success / warning / danger / info / neutral) for Paid / Due / Partial states
- **Light + dark mode** — follows Filament's `.dark` class automatically; every colour is a `--fpt-*` CSS variable you can override
- **Print styles** — 58mm / 80mm thermal receipts (`.fpt-receipt`) and A4 invoices (`.fpt-invoice`); panel chrome, buttons, and pagination are stripped when printing tables/reports
- **Responsive** — horizontal table scroll on tablets, larger touch targets and a denser product grid on phones
- **POS components (v0.2)** — Blade/Livewire-ready `<x-fpt-pos-*>` components: cart drawer (sticky on desktop, slide-over + FAB on mobile), barcode/SKU search, customer select, quantity stepper, cash/bKash/card payment split with change/due summary, hold/resume sales
- **POS helpers** — opt-in `.fpt-pos-grid`, `.fpt-pos-tile`, `.fpt-cart-total`, `.fpt-money`, `.fpt-status-paid|due|partial` classes
- **Accessible touches** — focus-visible rings, `prefers-reduced-motion` support, readable muted text in both modes

## Requirements

- PHP 8.1+
- Laravel 10, 11, or 12
- Filament **v3 or v4** in your application (this package does not force a Filament version)

## Installation

```bash
composer require rabbybubun/filament-pos-theme
php artisan filament:assets
```

That's it — the service provider is auto-discovered and registers `theme.css` as a Filament CSS asset. Hard-refresh your panel and the denser layout applies.

### Filament v3 / v4 note

- **Filament v3:** asset registration via `FilamentAsset::register([Css::make(...)], package: 'rabbybubun/filament-pos-theme')` is handled by the provider; run `php artisan filament:assets` after install/update so the CSS is published to `public/`.
- **Filament v4:** the same asset registration works. If you instead build your panel theme with Vite (`->viteTheme(...)` in your panel provider), set `FILAMENT_POS_THEME_REGISTER_ASSET=false` and import the stylesheet in your theme CSS (see below) to avoid loading it twice.

### Manual / Vite import (optional)

```bash
php artisan vendor:publish --tag=filament-pos-theme-css
php artisan vendor:publish --tag=filament-pos-theme-config
```

```css
/* resources/css/filament/admin/theme.css — after Filament's imports */
@import '../../filament-pos-theme.css';
```

## Usage

### Customise density and colours

Override the CSS variables in your own stylesheet loaded after the theme:

```css
:root {
    --fpt-row-padding-y: .25rem;   /* even denser rows */
    --fpt-font-size: 13px;
    --fpt-accent: #b91c1c;         /* your brand colour */
    --fpt-sidebar-width: 13.5rem;
}
.dark {
    --fpt-accent: #f87171;
}
```

### Print a receipt or invoice

Wrap the printable markup and call `window.print()` — everything outside prints cleanly, panel chrome is hidden:

```blade
<div class="fpt-receipt" data-width="80mm"> {{-- or 58mm --}}
    <h1>{{ config('app.name') }}</h1>
    <hr>
    <table>
        @foreach ($items as $item)
            <tr><td>{{ $item->name }} × {{ $item->qty }}</td><td>{{ number_format($item->total, 2) }}</td></tr>
        @endforeach
        <tr class="fpt-receipt-total"><td>Total</td><td>{{ number_format($total, 2) }}</td></tr>
    </table>
</div>
<button class="fpt-no-print" onclick="window.print()">Print receipt</button>
```

For A4, use `<div class="fpt-invoice">` with a normal table; totals can use `.fpt-invoice-total`. Add `.fpt-page-break` / `.fpt-avoid-break` where needed.

### POS product grid

```blade
<div class="fpt-pos-grid">
    @foreach ($products as $product)
        <button class="fpt-pos-tile" wire:click="addToCart({{ $product->id }})">
            <span>{{ $product->name }}</span>
            <span class="fpt-pos-tile-price">৳{{ number_format($product->price) }}</span>
        </button>
    @endforeach
</div>
```

### POS components (v0.2)

Anonymous Blade components, registered as `<x-fpt-pos-*>`. They are
presentation only — wire them to your Livewire component state/actions.
Publish and customise the views with
`php artisan vendor:publish --tag=filament-pos-theme-views`.

```blade
<div class="fpt-pos-layout">
    <div class="fpt-pos-main">
        <div class="fpt-pos-toolbar">
            <x-fpt-pos-barcode-search wire:model="barcode" wire:keydown.enter="scan"
                hint="Scan or type a SKU, then press Enter." />
            <x-fpt-pos-customer-select :customers="$customers" wire:model.live="customerId"
                add-action="createCustomer" :meta="$customerMeta" />
        </div>
        <div class="fpt-pos-grid"> {{-- product tiles --}} </div>
        <x-fpt-pos-hold-resume :held="$heldSales" hold-action="holdSale"
            resume-action="resumeSale" discard-action="discardSale" />
    </div>

    <x-fpt-pos-cart-drawer :count="$cartCount" :subtotal="$subtotal"
        :total="$total" checkout-action="checkout" hold-action="holdSale" clear-action="clearCart">
        @foreach ($cart as $item)
            <div class="fpt-cart-item">
                <div>
                    <div class="fpt-cart-item-name">{{ $item->name }}</div>
                    <div class="fpt-cart-item-meta">{{ $item->sku }}</div>
                    <x-fpt-pos-quantity-control :value="$item->qty"
                        decrease-action="decrement({{ $item->id }})"
                        increase-action="increment({{ $item->id }})" />
                </div>
                <div class="fpt-cart-item-total">৳{{ number_format($item->total, 2) }}</div>
            </div>
        @endforeach
        <x-slot:footer>
            <x-fpt-pos-payment-split :total="$total" :amounts="$payments"
                :quick-amounts="config('filament-pos-theme.quick_amounts')"
                quick-action="quickCash" />
        </x-slot:footer>
    </x-fpt-pos-cart-drawer>
</div>
```

Bind payment inputs with `wire:model.live="payments.cash"` (`.bkash`, `.card`)
in your component — the split component computes paid / change / due from the
amounts you pass. On phones the cart becomes a slide-over drawer opened from
the floating Cart button; toggle `.fpt-open` on `.fpt-cart` /
`.fpt-cart-overlay` (the bundled buttons already do this).

## Configuration

`config/filament-pos-theme.php` (publish with `--tag=filament-pos-theme-config`):

| Key | Env | Default | Purpose |
| --- | --- | --- | --- |
| `register_asset` | `FILAMENT_POS_THEME_REGISTER_ASSET` | `true` | Auto-register the CSS asset with Filament |
| `asset_id` / `package` | — | `filament-pos-theme` / `rabbybubun/filament-pos-theme` | Filament asset registration identity |
| `density` | `FILAMENT_POS_THEME_DENSITY` | `compact` | Informational; real density is the `--fpt-*` CSS variables |
| `receipt_width` | `FILAMENT_POS_THEME_RECEIPT_WIDTH` | `80mm` | Default `.fpt-receipt` width (`58mm`, `80mm`, `a4`) |
| `payment_methods` | — | cash / bKash / card | Methods shown by `<x-fpt-pos-payment-split />` |
| `quick_amounts` | — | `[100, 500, 1000, 2000]` | Quick-cash chips under the payment split |

## Live demo

👉 **[rabbybubun.github.io/filament-pos-theme](https://rabbybubun.github.io/filament-pos-theme/)** — interactive preview: barcode search, customer select, cart drawer, payment split, hold/resume, compact orders table, light/dark toggle, receipt print preview.

## Screenshots

![POS components — cart drawer, payment split, hold/resume](screenshots/pos-components.png)

![POS components on mobile — cart FAB, barcode search](screenshots/pos-components-mobile.png)

![POS product grid + cart — light mode](screenshots/pos-grid-light.png)

![Compact orders table — dark mode](screenshots/orders-dark.png)

![80mm receipt + print styles](screenshots/receipt-print.png)

## Testing

```bash
php tests/run.php          # standalone, no dependencies
vendor/bin/phpunit         # if PHPUnit is available in your app
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

MIT — see [LICENSE](LICENSE).

## Author

**Md. Rabby Islam** — [smrabby.com](https://smrabby.com) · Founder & CEO, Faridpur Web Host · Founder & Chairman, Faridpur Skills Academy

---

⭐ If this helps you, please star the repo ❤️
