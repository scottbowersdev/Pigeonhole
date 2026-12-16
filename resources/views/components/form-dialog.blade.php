<dialog id="form-dialog" class="ui-dialog ui-form-dialog" aria-labelledby="form-dialog-title" data-managed-form-dialog>
    <header class="ui-form-dialog-header">
        <h2 id="form-dialog-title" class="text-xl font-semibold">Edit item</h2>
        <x-icon-button icon="close" label="Close form" data-close-form-dialog autofocus />
    </header>
    <p class="p-6 ui-muted" role="status" data-form-loading hidden>Loading form...</p>
    <div class="p-6" data-form-load-error hidden>
        <p class="ui-form-error" role="alert" data-form-load-error-message></p>
        <x-button variant="secondary" class="mt-4" data-form-full-page>Open full page</x-button>
    </div>
    <div class="ui-form-dialog-content" data-form-content></div>
</dialog>
<dialog id="discard-dialog" class="ui-dialog" aria-labelledby="discard-title" aria-describedby="discard-description">
    <form method="dialog">
        <h2 id="discard-title" class="text-xl font-semibold">Discard unsaved changes?</h2>
        <p id="discard-description" class="ui-muted mt-3">Your changes have not been saved.</p>
        <div class="ui-dialog-actions">
            <x-button type="submit" variant="secondary" value="keep" autofocus>Keep editing</x-button>
            <x-button type="submit" variant="danger" value="discard">Discard changes</x-button>
        </div>
    </form>
</dialog>
