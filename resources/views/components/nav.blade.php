@props(['active' => false, 'icon'])

<a {{ $attributes->class(['ui-nav-link', 'is-active' => $active]) }}
    @if($active) aria-current="page" @endif>
    <x-icon :name="$icon" />
    <span>{{ $slot }}</span>
</a>
