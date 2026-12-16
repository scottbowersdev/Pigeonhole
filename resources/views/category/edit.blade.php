<x-layout>
    <x-slot:meta_title>Edit category - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Edit category</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('categories.index')" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Edit category</h2>
        @include('category.form')
        <x-button type="submit" form="delete-form" variant="ghost" icon="trash" class="ui-danger-text mt-4">Delete</x-button>
        <form id="delete-form" method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Delete this category? This cannot be undone." hidden>
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-layout>
