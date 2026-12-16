@props(['target', 'label' => 'Search', 'hint' => null])

<div class="ui-search">
    <label for="{{ $target }}-search" class="sr-only">{{ $label }}</label>
    <div class="relative">
        <x-icon name="search" class="ui-search-icon" />
        <input id="{{ $target }}-search" type="search" data-table-search="{{ $target }}"
            class="ui-input ui-search-input" placeholder="{{ $label }}"
            @if($hint) aria-describedby="{{ $target }}-hint" @endif>
    </div>
    @if($hint)<p id="{{ $target }}-hint" class="ui-help">{{ $hint }}</p>@endif
</div>
