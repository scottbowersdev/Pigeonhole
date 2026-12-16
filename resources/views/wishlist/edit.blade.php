<x-layout>
    <x-slot:meta_title>Edit wishlist item - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>Edit wishlist item</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('wishlist.index')" variant="secondary" icon="arrow-left">Back</x-button></x-slot:buttons>

    <div class="ui-form-shell ui-form-card">
        <h2 class="ui-section-title">Edit wishlist item</h2>
        @include('wishlist.form')
        <x-button type="submit" form="delete-form" variant="ghost" icon="trash" class="ui-danger-text mt-4">Delete</x-button>
        <form id="delete-form" method="POST" action="{{ route('wishlist.destroy', $wishlist) }}" data-confirm="Delete this wishlist item? This cannot be undone." hidden>
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-layout>
