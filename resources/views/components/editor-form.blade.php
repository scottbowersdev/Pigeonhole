@props(['action', 'cancelUrl', 'method' => 'POST', 'saveLabel' => 'Save', 'description'])

<form method="POST" action="{{ $action }}" data-editor-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div class="ui-editor-fields">
        <p class="ui-muted text-sm">{{ $description }}</p>
        <p class="ui-form-error mt-4" role="alert" tabindex="-1" data-form-error @if(!$errors->any()) hidden @endif>
            {{ $errors->any() ? 'Check the highlighted fields below.' : '' }}
        </p>
        <fieldset class="ui-form-grid" data-form-fields>
            <legend class="sr-only">Item details</legend>
            {{ $slot }}
        </fieldset>
    </div>
    <div class="ui-form-actions">
        <x-button :href="$cancelUrl" variant="secondary" data-close-form-dialog>Cancel</x-button>
        <x-button type="submit" data-save-form>{{ $saveLabel }}</x-button>
    </div>
</form>
