<x-layout>
    <x-slot:meta_title>Edit outgoing - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Edit outgoing</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('months.show', $month)" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Edit outgoing</h2>
        @include('outgoings.form')
        <x-button type="submit" form="delete-form" variant="ghost" icon="trash" class="ui-danger-text mt-4">Delete</x-button>
        <form id="delete-form" method="POST" action="{{ route('outgoings.destroy', $outgoing) }}" data-confirm="Delete this outgoing? This cannot be undone." hidden>
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-layout>
