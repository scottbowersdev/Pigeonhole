<x-layout>
    <x-slot:meta_title>Add outgoing - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Add outgoing</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('months.show', $month)" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Add outgoing</h2>
        @include('outgoings.form')
    </div>
</x-layout>
