@props(['label', 'editUrl', 'deleteUrl', 'formDialog' => false])

<details class="ui-action-menu">
    <summary class="ui-button ui-button--ghost ui-icon-button" aria-label="Actions for {{ $label }}" title="More actions">
        <x-icon name="more" />
    </summary>
    <div class="ui-action-panel">
        <x-button :href="$editUrl" variant="ghost" icon="pencil" :data-form-dialog="$formDialog ? 'true' : null">Edit<span class="sr-only"> {{ $label }}</span></x-button>
        <form method="POST" action="{{ $deleteUrl }}" data-confirm="Delete {{ $label }}? This cannot be undone.">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="ghost" icon="trash" class="ui-danger-text">Delete<span class="sr-only"> {{ $label }}</span></x-button>
        </form>
    </div>
</details>
