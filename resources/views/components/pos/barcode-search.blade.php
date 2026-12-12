@props([
    'name' => 'barcode',
    'placeholder' => 'Scan barcode or type SKU, then press Enter…',
    'hint' => null,
])
{{-- Barcode / SKU search. Livewire: wire:model on the input via $attributes,
     e.g. <x-fpt-pos-barcode-search wire:model="barcode" wire:keydown.enter="scan" /> --}}
<div {{ $attributes->only('class')->merge(['class' => 'fpt-barcode']) }}>
    <span class="fpt-barcode-icon" aria-hidden="true">▦</span>
    <input
        type="search"
        name="{{ $name }}"
        class="fpt-barcode-input"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        autocapitalize="off"
        spellcheck="false"
        inputmode="search"
        aria-label="Barcode or SKU search"
        {{ $attributes->except('class') }}
    >
    @if ($hint)
        <div class="fpt-barcode-hint">{{ $hint }}</div>
    @endif
</div>
