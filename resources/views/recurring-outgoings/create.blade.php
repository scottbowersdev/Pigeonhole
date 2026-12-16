<x-layout>
    <x-slot:meta_title>Add recurring outgoing - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Add recurring outgoing</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('recurring-outgoings.index')" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Add recurring outgoing</h2>
        @include('recurring-outgoings.form')
    </div>
</x-layout>
