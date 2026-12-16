<x-layout>
    <x-slot:meta_title>Edit recurring outgoing - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Edit recurring outgoing</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('recurring-outgoings.index')" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Edit recurring outgoing</h2>
        @include('recurring-outgoings.form')
        <x-button type="submit" form="delete-form" variant="ghost" icon="trash" class="ui-danger-text mt-4">Delete</x-button>
        <form id="delete-form" method="POST" action="{{ route('recurring-outgoings.destroy', $recurring_outgoings) }}" data-confirm="Delete this recurring outgoing? This cannot be undone." hidden>
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-layout>
