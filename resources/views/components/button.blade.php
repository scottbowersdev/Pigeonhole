@props(['variant' => 'primary', 'href' => null, 'icon' => null, 'type' => 'button', 'disabled' => false])

@php
    if (!in_array($variant, ['primary', 'secondary', 'ghost', 'danger'], true)) {
        throw new InvalidArgumentException('Unknown button variant: '.$variant);
    }
    $classes = 'ui-button ui-button--'.$variant;
@endphp

@if($href && !$disabled)
    <a href="{{ $href }}" {{ $attributes->class([$classes]) }}>
        @if($icon)<x-icon :name="$icon" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class([$classes]) }}>
        @if($icon)<x-icon :name="$icon" />@endif
        {{ $slot }}
    </button>
@endif
