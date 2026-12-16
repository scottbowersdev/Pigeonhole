@props(['items', 'kind' => 'outgoings', 'month' => null, 'emptyTitle', 'emptyDescription'])

@php
    $wishlist = $kind === 'wishlist';
    $recurring = $kind === 'recurring-outgoings';
    $tableId = $wishlist ? 'wishlist-table' : ($recurring ? 'recurring-table' : 'outgoings-table');
@endphp

@if(!$wishlist && !$recurring && $items->contains(fn ($item) => !$item->paid))
    <p class="ui-help mb-3" data-swipe-help hidden>Swipe right to mark paid, or use the button.</p>
@endif
<div class="ui-list-surface">
    <table id="{{ $tableId }}" class="ui-expense-table" role="table" aria-label="{{ $wishlist ? 'Wishlist items' : ($recurring ? 'Recurring outgoings' : 'Monthly outgoings') }}">
        <thead role="rowgroup">
            <tr role="row">
                <th scope="col" role="columnheader">{{ $wishlist ? 'Priority' : 'Day' }}</th>
                <th scope="col" role="columnheader">Name</th>
                <th scope="col" role="columnheader" class="text-right">Cost</th>
                <th scope="col" role="columnheader"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody role="rowgroup">
            @forelse($items as $item)
                @php
                    $isPaid = !$wishlist && !$recurring && $item->paid;
                    $canSwipe = !$wishlist && !$recurring && !$isPaid;
                    $isOverdue = !$wishlist && !$recurring && !$isPaid
                        && $month->year == now()->year && $month->month == now()->month && $item->day < now()->day;
                @endphp
                <tr role="row" data-search-row @if($canSwipe) data-swipe-paid @endif>
                    <td role="cell" class="ui-row-meta">
                        <div class="ui-swipe-content">
                            <span class="lg:hidden">{{ $wishlist ? 'Priority' : 'Day' }} </span>{{ $wishlist ? $item->priority : $item->day }}
                        </div>
                    </td>
                    <td role="cell" class="ui-row-name">
                        <div class="ui-swipe-content">
                            @if($wishlist && $item->url)
                                <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="ui-text-link">{{ $item->title }}<span class="sr-only"> (opens in a new tab)</span></a>
                            @else
                                <span class="font-semibold">{{ $item->title }}</span>
                            @endif
                            <div class="ui-row-badges">
                                @foreach($item->categories as $category)
                                    <x-badge :class="$category->css_classes()">{{ $category->name }}</x-badge>
                                @endforeach
                                @if(!$wishlist && ($recurring || $item->recurring))
                                    <x-badge class="ui-badge-neutral"><x-icon name="repeat" />Recurring</x-badge>
                                @endif
                                @if($isOverdue)<x-badge class="ui-badge-danger">Overdue</x-badge>@endif
                            </div>
                        </div>
                    </td>
                    <td role="cell" class="ui-row-cost"><div class="ui-swipe-content">&pound;{{ number_format($item->cost, 2) }}</div></td>
                    <td role="cell" class="ui-row-actions">
                        @if($canSwipe)
                            <span class="ui-swipe-feedback" aria-hidden="true">
                                <x-icon name="check" />
                                <span data-swipe-label>Swipe right to mark paid</span>
                            </span>
                        @endif
                        <div class="ui-swipe-content flex items-center justify-end gap-2">
                            @if(!$recurring)
                                <form method="POST" action="{{ route($wishlist ? 'wishlist.purchased' : 'outgoings.paid', $item) }}" @if(!$wishlist) id="outgoing-payment-{{ $item->id }}" data-payment-form @endif>
                                    @csrf
                                    @method('PATCH')
                                    @if(!$wishlist)<input type="hidden" name="paid" value="{{ $isPaid ? 0 : 1 }}">@endif
                                    <x-button type="submit" variant="secondary" :icon="$isPaid ? 'check' : null"
                                        :class="$isPaid ? 'ui-paid-button' : ''"
                                        :aria-label="($wishlist ? 'Mark purchased: ' : ($isPaid ? 'Mark unpaid: ' : 'Mark paid: ')).$item->title">
                                        {{ $wishlist ? 'Mark purchased' : ($isPaid ? 'Paid' : 'Mark paid') }}
                                    </x-button>
                                </form>
                            @endif
                            <x-action-menu :label="$item->title" :edit-url="route($kind.'.edit', $item)" :delete-url="route($kind.'.destroy', $item)" :form-dialog="true" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr role="row"><td role="cell" colspan="4" class="ui-empty-state">
                    <p class="font-semibold">{{ $emptyTitle }}</p>
                    <p class="ui-muted mt-2">{{ $emptyDescription }}</p>
                </td></tr>
            @endforelse
        </tbody>
    </table>
    <p data-search-empty="{{ $tableId }}" class="ui-empty-state" role="status" hidden>No matching items. Try another search.</p>
    <p data-search-count="{{ $tableId }}" class="sr-only" role="status"></p>
</div>
