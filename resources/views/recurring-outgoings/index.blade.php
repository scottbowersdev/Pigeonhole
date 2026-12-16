<x-layout>
    <x-slot:meta_title>Recurring Outgoings - Pigeonhole | Organise your money</x-slot:meta_title>
    <x-slot:page_title>Recurring<span class="hidden sm:inline"> outgoings</span></x-slot:page_title>
    <x-slot:buttons><x-button :href="route('recurring-outgoings.create')" icon="plus" data-form-dialog aria-label="Add recurring outgoing">Add<span class="hidden sm:inline"> recurring outgoing</span></x-button></x-slot:buttons>

    @if(session('success'))<x-messages type="success">{{ session('success') }}</x-messages>@endif

    <div class="ui-list-toolbar">
        <div>
            <p class="ui-help">Recurring monthly total</p>
            <p class="text-2xl font-bold tabular-nums">&pound;{{ number_format($recurring_outgoings->sum('cost'), 2) }}</p>
        </div>
        <x-search-field target="recurring-table" label="Search recurring outgoings" />
    </div>
    <x-expense-list :items="$recurring_outgoings" kind="recurring-outgoings"
        empty-title="No recurring outgoings" empty-description="Add one to apply it to future months automatically." />
    <x-category-breakdown :items="$recurring_outgoings" />
    <x-form-dialog />
</x-layout>
