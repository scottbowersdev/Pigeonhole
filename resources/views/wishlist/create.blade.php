<x-layout>
    <x-slot:meta_title>Add wishlist item - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Add wishlist item</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('wishlist.index')" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Add wishlist item</h2>
        @include('wishlist.form')
    </div>
</x-layout>
