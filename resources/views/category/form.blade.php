@php
    $category = $category ?? null;
    $selectedColor = old('color', $category?->color);
@endphp

<x-editor-form :action="$category ? route('categories.update', $category) : route('categories.store')"
    :method="$category ? 'PATCH' : 'POST'" :cancel-url="route('categories.index')" save-label="Save category"
    description="Give your category a name and a colour to recognise it at a glance.">
    <div class="sm:col-span-2">
        <x-form.label for="category-name">Name</x-form.label>
        <x-form.input name="name" id="category-name" :value="$category?->name" maxlength="255"
            placeholder="Eating out" required aria-describedby="category-name-error" class="mt-2" />
        <p id="category-name-error" class="ui-field-error" data-field-error="name" @if(!$errors->has('name')) hidden @endif>{{ $errors->first('name') }}</p>
    </div>
    <div class="sm:col-span-2">
        <x-form.label for="category-color">Colour</x-form.label>
        <div class="mt-2 grid grid-cols-1">
            <select name="color" id="category-color" required class="ui-input col-start-1 row-start-1 appearance-none pr-10"
                aria-describedby="category-color-error" @if($errors->has('color')) aria-invalid="true" @endif>
                <option value="">Choose a colour</option>
                @foreach(\App\Models\Category::COLORS as $color)
                    <option value="{{ $color }}" @selected($selectedColor === $color)>{{ $color }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none col-start-1 row-start-1 mr-3 self-center justify-self-end ui-muted" />
        </div>
        <p id="category-color-error" class="ui-field-error" data-field-error="color" @if(!$errors->has('color')) hidden @endif>{{ $errors->first('color') }}</p>
    </div>
</x-editor-form>
