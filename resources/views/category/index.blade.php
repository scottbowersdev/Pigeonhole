<x-layout>
    <x-slot:meta_title>Categories - Pigeonhole | Organise your money</x-slot:meta_title>
    <x-slot:page_title>Categories</x-slot:page_title>
    <x-slot:buttons><x-button :href="route('categories.create')" icon="plus" data-form-dialog aria-label="Add category">Add<span class="hidden sm:inline"> category</span></x-button></x-slot:buttons>

    @if(session('success'))<x-messages type="success">{{ session('success') }}</x-messages>@endif

    <div class="ui-list-toolbar">
        <p class="ui-muted">Organise your spending.</p>
        <x-search-field target="categories-table" label="Search categories" hint="Search categories on this page." />
    </div>
    <div class="ui-list-surface">
        <table id="categories-table" class="ui-category-table" aria-label="Categories">
            <thead><tr><th scope="col">Name</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse($categories as $category)
                    <tr data-search-row>
                        <td><x-badge :class="$category->css_classes()">{{ $category->name }}</x-badge></td>
                        <td class="text-right"><x-action-menu :label="$category->name"
                            :edit-url="route('categories.edit', $category)" :delete-url="route('categories.destroy', $category)" :form-dialog="true" /></td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="ui-empty-state">
                        <p class="font-semibold">No categories yet</p>
                        <p class="ui-muted mt-2">Create categories to organise your spending.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
        <p data-search-empty="categories-table" class="ui-empty-state" role="status" hidden>No matching categories. Try another search.</p>
        <p data-search-count="categories-table" class="sr-only" role="status"></p>
    </div>
    <div class="mt-6">{{ $categories->links() }}</div>
    <x-form-dialog />
</x-layout>
