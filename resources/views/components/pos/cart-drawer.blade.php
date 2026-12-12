@props([
    'title' => 'Cart',
    'count' => 0,
    'subtotal' => null,
    'discount' => null,
    'total' => null,
    'currency' => '৳',
    'open' => false,            {{-- adds .fpt-open (slide-over visible on mobile) --}}
    'checkoutAction' => null,   {{-- Livewire method, e.g. "checkout" --}}
    'holdAction' => null,       {{-- Livewire method, e.g. "holdSale" --}}
    'clearAction' => null,
])
{{-- Cart drawer: sticky column on desktop, slide-over + overlay + FAB on
     mobile. Items go in the default slot (use .fpt-cart-item markup);
     payment split / extra footer controls go in the "footer" slot. --}}
<div class="fpt-cart-overlay {{ $open ? 'fpt-open' : '' }}" aria-hidden="true"></div>
<aside {{ $attributes->merge(['class' => 'fpt-cart'.($open ? ' fpt-open' : '')]) }} aria-label="{{ $title }}">
    <div class="fpt-cart-header">
        <h3 class="fpt-cart-title">{{ $title }}</h3>
        <span class="fpt-cart-count">{{ $count }}</span>
        <button type="button" class="fpt-cart-close fi-icon-btn" aria-label="Close cart"
            onclick="this.closest('.fpt-cart').classList.remove('fpt-open');document.querySelector('.fpt-cart-overlay')?.classList.remove('fpt-open')">✕</button>
    </div>

    <div class="fpt-cart-items">
        @if ($count === 0 && $slot->isEmpty())
            <div class="fpt-cart-empty">Cart is empty — scan a barcode or tap a product.</div>
        @else
            {{ $slot }}
        @endif
    </div>

    <div class="fpt-cart-footer">
        @isset($footer)
            {{ $footer }}
        @endisset
        @if ($subtotal !== null)
            <div class="fpt-cart-row"><span>Subtotal</span><span>{{ $currency }}{{ number_format((float) $subtotal, 2) }}</span></div>
        @endif
        @if ($discount !== null)
            <div class="fpt-cart-row"><span>Discount</span><span>−{{ $currency }}{{ number_format((float) $discount, 2) }}</span></div>
        @endif
        @if ($total !== null)
            <div class="fpt-cart-row fpt-grand"><span>Total</span><span>{{ $currency }}{{ number_format((float) $total, 2) }}</span></div>
        @endif
        <div class="fpt-cart-actions">
            @if ($holdAction)
                <button type="button" class="fpt-btn-hold" wire:click="{{ $holdAction }}">⏸ Hold sale</button>
            @endif
            @if ($clearAction)
                <button type="button" class="fpt-btn-hold" wire:click="{{ $clearAction }}">Clear</button>
            @endif
            @if ($checkoutAction)
                <button type="button" class="fi-btn fi-btn-color-primary fpt-checkout" wire:click="{{ $checkoutAction }}">Checkout</button>
            @endif
        </div>
    </div>
</aside>
<button type="button" class="fpt-cart-fab"
    onclick="document.querySelector('.fpt-cart')?.classList.add('fpt-open');document.querySelector('.fpt-cart-overlay')?.classList.add('fpt-open')">
    🛒 Cart · {{ $count }}@if ($total !== null) · {{ $currency }}{{ number_format((float) $total, 2) }}@endif
</button>
