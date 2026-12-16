<x-layout>
    <x-slot:meta_title>Add category - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Add category</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('categories.index')" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Add category</h2>
        @include('category.form')
    </div>
</x-layout>
