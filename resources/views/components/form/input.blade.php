@props(['name', 'value' => null])
<input name="{{ $name }}" value="{{ $attributes->get('type') === 'password' ? null : old($name, $value) }}"
    @if($errors->has($name)) aria-invalid="true" @endif
    {{ $attributes->class(['ui-input'])->merge(['type' => 'text']) }}>