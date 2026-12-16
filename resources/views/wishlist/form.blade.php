@php
    $wishlist = $wishlist ?? null;
    $selectedCategory = old('category', $wishlist?->categories->first()?->id);
@endphp

<x-editor-form :action="$wishlist ? route('wishlist.update', $wishlist) : route('wishlist.store')"
    :method="$wishlist ? 'PATCH' : 'POST'" :cancel-url="route('wishlist.index')" save-label="Save wishlist item"
    description="Plan something to save towards. Lower priority numbers appear first.">
    <div class="sm:col-span-2">
        <x-form.label for="wishlist-title">Name</x-form.label>
        <x-form.input name="title" id="wishlist-title" :value="$wishlist?->title" maxlength="255"
            placeholder="New headphones" required aria-describedby="wishlist-title-error" class="mt-2" />
        <p id="wishlist-title-error" class="ui-field-error" data-field-error="title" @if(!$errors->has('title')) hidden @endif>{{ $errors->first('title') }}</p>
    </div>
    <div>
        <x-form.label for="wishlist-cost">Cost (&pound;)</x-form.label>
        <x-form.input type="number" name="cost" id="wishlist-cost" :value="$wishlist?->cost"
            min="0.01" step="0.01" inputmode="decimal" placeholder="200.00" required aria-describedby="wishlist-cost-error" class="mt-2" />
        <p id="wishlist-cost-error" class="ui-field-error" data-field-error="cost" @if(!$errors->has('cost')) hidden @endif>{{ $errors->first('cost') }}</p>
    </div>
    <div>
        <x-form.label for="wishlist-priority">Priority</x-form.label>
        <x-form.input type="number" name="priority" id="wishlist-priority" :value="$wishlist?->priority"
            step="1" placeholder="5" required aria-describedby="wishlist-priority-error" class="mt-2" />
        <p id="wishlist-priority-error" class="ui-field-error" data-field-error="priority" @if(!$errors->has('priority')) hidden @endif>{{ $errors->first('priority') }}</p>
    </div>
    <div class="sm:col-span-2">
        <x-form.label for="wishlist-url">URL (optional)</x-form.label>
        <x-form.input type="url" name="url" id="wishlist-url" :value="$wishlist?->url" maxlength="255"
            placeholder="https://example.com" aria-describedby="wishlist-url-error" class="mt-2" />
        <p id="wishlist-url-error" class="ui-field-error" data-field-error="url" @if(!$errors->has('url')) hidden @endif>{{ $errors->first('url') }}</p>
    </div>
    <div class="sm:col-span-2">
        <x-form.label for="wishlist-category">Category</x-form.label>
        <div class="mt-2 grid grid-cols-1">
            <select name="category" id="wishlist-category" class="ui-input col-start-1 row-start-1 appearance-none pr-10"
                aria-describedby="wishlist-category-error" @if($errors->has('category')) aria-invalid="true" @endif>
                <option value="">No category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none col-start-1 row-start-1 mr-3 self-center justify-self-end ui-muted" />
        </div>
        <p id="wishlist-category-error" class="ui-field-error" data-field-error="category" @if(!$errors->has('category')) hidden @endif>{{ $errors->first('category') }}</p>
    </div>
</x-editor-form>
