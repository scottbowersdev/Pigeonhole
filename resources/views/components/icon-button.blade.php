@props(['icon', 'label', 'href' => null, 'variant' => 'ghost'])

<x-button :href="$href" :variant="$variant" :icon="$icon" :aria-label="$label" :title="$label"
    {{ $attributes->class(['ui-icon-button']) }}><span class="sr-only">{{ $label }}</span></x-button>
