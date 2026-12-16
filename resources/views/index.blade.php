<x-layout>

    <x-slot:meta_title>Pigeonhole | Organise your money</x-slot:meta_title>
    <x-slot:page_title>Dashboard</x-slot:page_title>
    <x-slot:buttons></x-slot:buttons>

    <ul role="list" class="ui-list-surface">
        @forelse ($months as $month)
        <li class="border-b border-slate-200 last:border-0 dark:border-slate-700">
            <a href="{{ route('months.show', $month) }}" class="flex justify-between gap-4 p-5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700">
                <div class="flex min-w-0 gap-x-4">
                    <div class="min-w-0 flex-auto">
                        <p class="text-md/6 font-semibold dark:text-white">{{ date("F", mktime(0, 0, 0, $month['month'], 1)) }}</p>
                        <p class="mt-1 text-sm ui-muted">{{ $month['year'] }}</p>
                    </div>
                </div>
                <div class="min-w-0 text-right">
                    <p class="text-md/6 dark:text-gray-100">&pound;{{ number_format($month['income'],2) }}</p>
                    <p class="mt-1 text-sm ui-muted">{{ count($month->outgoings) }} Outgoing{{ (count($month->outgoings) == 1 ? FALSE : 's') }}</p>
                </div>
            </a>
        </li>
        @empty
        <li class="px-6 py-12 text-center text-slate-500 dark:text-slate-300">
            <p class="font-medium text-slate-700 dark:text-slate-100">No months available</p>
            <p class="mt-1 text-sm">Monthly budgeting periods will appear here.</p>
        </li>
        @endforelse
    </ul>

</x-layout>