@props([
    'label' => 'Price',
    'currency' => 'Rs',
    'name' => 'price',
    'value' => '',
    'placeholder' => 'Enter your asking price',
])

@php
    $inputId = 'post-ad-price-' . \Illuminate\Support\Str::uuid();
@endphp

<div class="post-ad-price-field mb-4">
    <label class="post-ad-price-label" for="{{ $inputId }}">{{ $label }}</label>
    <div class="post-ad-price-input-group">
        <span class="post-ad-currency">{{ $currency }}</span>
        <input
            id="{{ $inputId }}"
            type="number"
            name="{{ $name }}"
            min="0"
            step="any"
            inputmode="decimal"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'form-control post-ad-price-input']) }}
        >
    </div>
    <small class="post-ad-price-hint">Enter the amount in Pakistani rupees.</small>
</div>
