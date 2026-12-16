@props(['name'])

@php
    $paths = [
        'home' => 'm3 10 9-7 9 7M5 9v11h5v-6h4v6h5V9',
        'heart' => 'M20.5 5.5a5 5 0 0 0-7 0L12 7l-1.5-1.5a5 5 0 0 0-7 7L12 21l8.5-8.5a5 5 0 0 0 0-7Z',
        'repeat' => 'm17 2 4 4-4 4M3 11V9a3 3 0 0 1 3-3h15M7 22l-4-4 4-4m14-1v2a3 3 0 0 1-3 3H3',
        'tag' => 'M3 3h7l11 11-7 7L3 10V3Zm4 4h.01',
        'user' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21v-2a8 8 0 0 1 16 0v2',
        'logout' => 'M9 4H4v16h5m5-13 5 5-5 5M8 12h12',
        'plus' => 'M12 5v14M5 12h14',
        'pencil' => 'm15 5 4 4M4 20l5-1L21 7a2.8 2.8 0 0 0-4-4L5 15l-1 5Z',
        'trash' => 'M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7',
        'check' => 'm5 12 4 4L19 6',
        'close' => 'm6 6 12 12M6 18 18 6',
        'arrow-left' => 'm12 5-7 7 7 7M5 12h15',
        'chevron-down' => 'm6 9 6 6 6-6',
        'chevron-left' => 'm15 6-6 6 6 6',
        'chevron-right' => 'm9 6 6 6-6 6',
        'search' => 'm21 21-5-5M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z',
        'sun' => 'M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
    ];
@endphp

<svg {{ $attributes->class(['ui-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @if($name === 'more')
        <circle cx="5" cy="12" r="1" /><circle cx="12" cy="12" r="1" /><circle cx="19" cy="12" r="1" />
    @else
        <path d="{{ $paths[$name] ?? throw new InvalidArgumentException('Unknown UI icon: '.$name) }}" />
    @endif
</svg>
