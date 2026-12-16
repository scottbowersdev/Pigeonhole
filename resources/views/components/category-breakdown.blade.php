@props(['items', 'income' => null])

@php
    $groups = $items->filter(fn ($item) => $item->categories->isNotEmpty())
        ->groupBy(fn ($item) => $item->categories->first()->id);
@endphp

@if($groups->isNotEmpty())
    <section class="mt-8" aria-label="Category breakdown">
        <h2 class="ui-section-title">Category breakdown</h2>
        <div class="ui-category-grid">
            @foreach($groups as $group)
                @php
                    $category = $group->first()->categories->first();
                    $total = $group->sum('cost');
                @endphp
                <div class="ui-category-card {{ $category->css_classes() }}">
                    <h3 class="font-medium break-words">{{ $category->name }}</h3>
                    <p class="mt-3 text-2xl font-bold tabular-nums">&pound;{{ number_format($total, 2) }}</p>
                    @if($income !== null)
                        <p class="mt-1 text-sm">{{ number_format($income > 0 ? $total / $income * 100 : 0, 1) }}% of income</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endif
