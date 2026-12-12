@props([
    'held' => [],               {{-- iterable of ['ref'=>, 'customer'=>, 'items'=>, 'total'=>, 'time'=>] --}}
    'currency' => '৳',
    'resumeAction' => 'resumeSale',   {{-- Livewire method receiving the ref --}}
    'discardAction' => null,          {{-- Livewire method receiving the ref --}}
    'holdAction' => null,             {{-- show a Hold button above the list --}}
])
{{-- Hold / resume parked sales. --}}
<div {{ $attributes }}>
    @if ($holdAction)
        <div class="fpt-hold-bar">
            <button type="button" class="fpt-btn-hold" wire:click="{{ $holdAction }}">⏸ Hold current sale</button>
            @if (count($held) > 0)
                <span class="fpt-hold-meta">{{ count($held) }} held</span>
            @endif
        </div>
    @endif

    <div class="fpt-hold-list">
        @forelse ($held as $sale)
            <div class="fpt-hold-item">
                <span class="fpt-hold-ref">#{{ $sale['ref'] ?? $loop->iteration }}</span>
                <span>{{ $sale['customer'] ?? 'Walk-in' }}</span>
                <span class="fpt-hold-meta">
                    {{ $sale['items'] ?? 0 }} items
                    @isset($sale['time']) · {{ $sale['time'] }} @endisset
                </span>
                <strong class="fpt-money">{{ $currency }}{{ number_format((float) ($sale['total'] ?? 0), 2) }}</strong>
                @if ($discardAction)
                    <button type="button" class="fpt-cart-remove" wire:click="{{ $discardAction }}('{{ $sale['ref'] ?? '' }}')">Discard</button>
                @endif
                <button type="button" class="fpt-btn-resume fpt-resume" wire:click="{{ $resumeAction }}('{{ $sale['ref'] ?? '' }}')">▶ Resume</button>
            </div>
        @empty
            <div class="fpt-cart-empty">No held sales.</div>
        @endforelse
    </div>
</div>
