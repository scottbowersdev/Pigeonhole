@php
    $outgoing = $outgoing ?? null;
    $selectedCategory = old('category', $outgoing?->categories->first()?->id);
@endphp

<x-editor-form :action="$outgoing ? route('outgoings.update', $outgoing) : route('outgoings.store', $month)"
    :method="$outgoing ? 'PATCH' : 'POST'" :cancel-url="route('months.show', $month)" save-label="Save outgoing"
    :description="'Plan an outgoing for '.date('F', mktime(0, 0, 0, $month->month, 1)).' '.$month->year.'.'">
    <div class="sm:col-span-2">
        <x-form.label for="outgoing-title">Name</x-form.label>
        <x-form.input name="title" id="outgoing-title" :value="$outgoing?->title" maxlength="255"
            placeholder="Car payment" required aria-describedby="outgoing-title-error" class="mt-2" />
        <p id="outgoing-title-error" class="ui-field-error" data-field-error="title" @if(!$errors->has('title')) hidden @endif>{{ $errors->first('title') }}</p>
    </div>
    <div>
        <x-form.label for="outgoing-cost">Cost (&pound;)</x-form.label>
        <x-form.input type="number" name="cost" id="outgoing-cost" :value="$outgoing?->cost"
            min="0.01" step="0.01" inputmode="decimal" placeholder="200.00" required aria-describedby="outgoing-cost-error" class="mt-2" />
        <p id="outgoing-cost-error" class="ui-field-error" data-field-error="cost" @if(!$errors->has('cost')) hidden @endif>{{ $errors->first('cost') }}</p>
    </div>
    <div>
        <x-form.label for="outgoing-day">Day of the month</x-form.label>
        <x-form.input type="number" name="day" id="outgoing-day" :value="$outgoing?->day"
            min="1" max="31" step="1" inputmode="numeric" placeholder="5" required aria-describedby="outgoing-day-error" class="mt-2" />
        <p id="outgoing-day-error" class="ui-field-error" data-field-error="day" @if(!$errors->has('day')) hidden @endif>{{ $errors->first('day') }}</p>
    </div>
    <div class="sm:col-span-2">
        <x-form.label for="outgoing-category">Category</x-form.label>
        <div class="mt-2 grid grid-cols-1">
            <select name="category" id="outgoing-category" class="ui-input col-start-1 row-start-1 appearance-none pr-10"
                aria-describedby="outgoing-category-error" @if($errors->has('category')) aria-invalid="true" @endif>
                <option value="">No category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none col-start-1 row-start-1 mr-3 self-center justify-self-end ui-muted" />
        </div>
        <p id="outgoing-category-error" class="ui-field-error" data-field-error="category" @if(!$errors->has('category')) hidden @endif>{{ $errors->first('category') }}</p>
    </div>
</x-editor-form>
