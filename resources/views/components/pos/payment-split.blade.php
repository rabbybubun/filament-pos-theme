@props([
    'methods' => ['cash' => 'Cash', 'bkash' => 'bKash', 'card' => 'Card'],
    'amounts' => [],            {{-- method => amount already entered --}}
    'total' => 0,
    'currency' => '৳',
    'quickAmounts' => [],       {{-- e.g. [500, 1000, 2000] cash chips --}}
    'quickAction' => null,      {{-- Livewire method receiving the chip amount --}}
])
@php
    $paid = array_sum(array_map('floatval', $amounts));
    $change = max(0, $paid - (float) $total);
    $due = max(0, (float) $total - $paid);
@endphp
{{-- Split payment across cash / bKash / card. Bind each input in Livewire
     with wire:model.live="payments.cash" etc. via naming convention
     payments[{method}]; summary (paid / change / due) is computed here. --}}
<div class="fpt-pay" {{ $attributes }}>
    @foreach ($methods as $key => $label)
        <label class="fpt-pay-row fpt-pay-{{ $key }}">
            <span class="fpt-pay-label"><span class="fpt-pay-dot" aria-hidden="true"></span>{{ $label }}</span>
            <input
                type="number" min="0" step="0.01" inputmode="decimal"
                name="payments[{{ $key }}]"
                class="fpt-pay-input"
                value="{{ $amounts[$key] ?? '' }}"
                placeholder="0.00"
                aria-label="{{ $label }} amount"
            >
        </label>
    @endforeach

    @if ($quickAmounts !== [])
        <div class="fpt-pay-quick">
            @foreach ($quickAmounts as $amount)
                <button type="button" class="fpt-pay-chip"
                    @if ($quickAction) wire:click="{{ $quickAction }}({{ $amount }})" @endif>
                    {{ $currency }}{{ number_format((float) $amount) }}
                </button>
            @endforeach
        </div>
    @endif

    <div class="fpt-pay-summary" aria-live="polite">
        <div class="fpt-cart-row"><span>Paid</span><span>{{ $currency }}{{ number_format($paid, 2) }}</span></div>
        @if ($change > 0)
            <div class="fpt-cart-row fpt-pay-change"><span>Change</span><span>{{ $currency }}{{ number_format($change, 2) }}</span></div>
        @endif
        @if ($due > 0)
            <div class="fpt-cart-row fpt-pay-due"><span>Due</span><span>{{ $currency }}{{ number_format($due, 2) }}</span></div>
        @endif
    </div>
</div>
