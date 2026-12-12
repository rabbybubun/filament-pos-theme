@props([
    'name' => null,
    'value' => 1,
    'min' => 1,
    'max' => null,
    'step' => 1,
    'decreaseAction' => null,   {{-- Livewire method, e.g. "decrement(5)" --}}
    'increaseAction' => null,   {{-- Livewire method, e.g. "increment(5)" --}}
])
{{-- Quantity stepper. With Livewire pass decrease/increase actions and
     wire:model on the input; without, it is a plain number input. --}}
<div class="fpt-qty" role="group" aria-label="Quantity">
    <button type="button" class="fpt-qty-btn" aria-label="Decrease quantity"
        @if ($decreaseAction) wire:click="{{ $decreaseAction }}" @endif
        @disabled($value <= $min)>−</button>
    <input
        type="number"
        @if ($name) name="{{ $name }}" @endif
        class="fpt-qty-input"
        value="{{ $value }}"
        min="{{ $min }}"
        @if ($max !== null) max="{{ $max }}" @endif
        step="{{ $step }}"
        inputmode="numeric"
        aria-label="Quantity value"
        {{ $attributes }}
    >
    <button type="button" class="fpt-qty-btn" aria-label="Increase quantity"
        @if ($increaseAction) wire:click="{{ $increaseAction }}" @endif
        @disabled($max !== null && $value >= $max)>+</button>
</div>
