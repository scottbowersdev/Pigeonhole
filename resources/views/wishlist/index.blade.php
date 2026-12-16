<x-layout>
    <x-slot:meta_title>Wishlist - Pigeonhole | Organise your money</x-slot:meta_title>
    <x-slot:page_title>Wishlist</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('wishlist.create')" icon="plus" data-form-dialog aria-label="Add wishlist item">Add<span class="hidden sm:inline"> wishlist item</span></x-button></x-slot:buttons>

    @if(session('success'))<x-messages type="success">{{ session('success') }}</x-messages>@endif

    <div class="ui-list-toolbar">
        <div>
            <p class="ui-help">Wishlist total on this page</p>
            <p class="text-2xl font-bold tabular-nums">&pound;{{ number_format($wishlist->sum('cost'), 2) }}</p>
        </div>
        <x-search-field target="wishlist-table" label="Search wishlist" hint="Search items on this page." />
    </div>
    <x-expense-list :items="$wishlist->getCollection()" kind="wishlist"
        empty-title="Your wishlist is empty" empty-description="Add an item you want to save towards." />
    <div class="mt-6">{{ $wishlist->links() }}</div>
    <x-category-breakdown :items="$wishlist->getCollection()" />
    <x-form-dialog />
</x-layout>
