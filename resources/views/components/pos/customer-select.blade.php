@props([
    'name' => 'customer_id',
    'customers' => [],          {{-- iterable of ['id' => .., 'label' => ..] or id => label --}}
    'selected' => null,
    'placeholder' => 'Walk-in customer',
    'meta' => null,             {{-- e.g. phone / due balance line under the select --}}
    'addAction' => null,        {{-- Livewire method name for the + button, e.g. "createCustomer" --}}
])
<div>
    <div class="fpt-customer">
        <select name="{{ $name }}" class="fpt-customer-select" aria-label="Customer" {{ $attributes }}>
            <option value="">{{ $placeholder }}</option>
            @foreach ($customers as $key => $customer)
                @php
                    $id = is_array($customer) ? ($customer['id'] ?? $key) : $key;
                    $label = is_array($customer) ? ($customer['label'] ?? $customer['name'] ?? $id) : $customer;
                @endphp
                <option value="{{ $id }}" @selected((string) $selected === (string) $id)>{{ $label }}</option>
            @endforeach
        </select>
        @if ($addAction)
            <button type="button" class="fpt-customer-add" wire:click="{{ $addAction }}" aria-label="Add customer">+</button>
        @endif
    </div>
    @if ($meta)
        <div class="fpt-customer-meta">{{ $meta }}</div>
    @endif
</div>
