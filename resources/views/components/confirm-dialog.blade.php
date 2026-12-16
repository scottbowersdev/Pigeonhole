<dialog id="confirm-dialog" class="ui-dialog" aria-labelledby="confirm-title" aria-describedby="confirm-description">
    <form method="dialog">
        <h2 id="confirm-title" class="text-xl font-semibold">Delete item?</h2>
        <p id="confirm-description" class="ui-muted mt-3 break-words"></p>
        <div class="ui-dialog-actions">
            <x-button type="submit" variant="secondary" value="cancel" autofocus>Cancel</x-button>
            <x-button type="submit" variant="danger" icon="trash" value="confirm">Delete</x-button>
        </div>
    </form>
</dialog>
