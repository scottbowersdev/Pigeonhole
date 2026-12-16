@php
    $recurring_outgoings = $recurring_outgoings ?? null;
    $selectedCategory = old('category', $recurring_outgoings?->categories->first()?->id);
@endphp

<x-editor-form :action="$recurring_outgoings ? route('recurring-outgoings.update', $recurring_outgoings) : route('recurring-outgoings.store')"
    :method="$recurring_outgoings ? 'PATCH' : 'POST'" :cancel-url="route('recurring-outgoings.index')" save-label="Save recurring outgoing"
    description="Applies to future months only. Your current month is unchanged.">
    <div class="sm:col-span-2">
        <x-form.label for="recurring-title">Name</x-form.label>
        <x-form.input name="title" id="recurring-title" :value="$recurring_outgoings?->title" maxlength="255"
            placeholder="Car payment" required aria-describedby="recurring-title-error" class="mt-2" />
        <p id="recurring-title-error" class="ui-field-error" data-field-error="title" @if(!$errors->has('title')) hidden @endif>{{ $errors->first('title') }}</p>
    </div>
    <div>
        <x-form.label for="recurring-cost">Cost (&pound;)</x-form.label>
        <x-form.input type="number" name="cost" id="recurring-cost" :value="$recurring_outgoings?->cost"
            min="0.01" step="0.01" inputmode="decimal" placeholder="200.00" required aria-describedby="recurring-cost-error" class="mt-2" />
        <p id="recurring-cost-error" class="ui-field-error" data-field-error="cost" @if(!$errors->has('cost')) hidden @endif>{{ $errors->first('cost') }}</p>
    </div>
    <div>
        <x-form.label for="recurring-day">Day of the month</x-form.label>
        <x-form.input type="number" name="day" id="recurring-day" :value="$recurring_outgoings?->day"
            min="1" max="31" step="1" inputmode="numeric" placeholder="5" required aria-describedby="recurring-day-error" class="mt-2" />
        <p id="recurring-day-error" class="ui-field-error" data-field-error="day" @if(!$errors->has('day')) hidden @endif>{{ $errors->first('day') }}</p>
    </div>
    <div class="sm:col-span-2">
        <x-form.label for="recurring-category">Category</x-form.label>
        <div class="mt-2 grid grid-cols-1">
            <select name="category" id="recurring-category" class="ui-input col-start-1 row-start-1 appearance-none pr-10"
                aria-describedby="recurring-category-error" @if($errors->has('category')) aria-invalid="true" @endif>
                <option value="">No category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none col-start-1 row-start-1 mr-3 self-center justify-self-end ui-muted" />
        </div>
        <p id="recurring-category-error" class="ui-field-error" data-field-error="category" @if(!$errors->has('category')) hidden @endif>{{ $errors->first('category') }}</p>
    </div>
</x-editor-form>
