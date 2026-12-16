<x-layout>
    <x-slot:meta_title>{{ date('F', mktime(0, 0, 0, $month->month, 1)) }} {{ $month->year }} - Pigeonhole</x-slot:meta_title>
    <x-slot:page_title>{{ date('F', mktime(0, 0, 0, $month->month, 1)) }} <span class="text-base font-normal ui-muted">{{ $month->year }}</span></x-slot:page_title>
    <x-slot:heading>
        <nav class="ui-month-navigation" aria-label="Month navigation">
            <x-icon-button class="ui-month-step" icon="chevron-left" label="Previous month"
                :href="$previousMonth ? route('months.show', $previousMonth) : null" :disabled="!$previousMonth" />
            <details class="ui-month-picker" data-month-picker>
                <summary aria-label="Choose month: {{ date('F', mktime(0, 0, 0, $month->month, 1)) }} {{ $month->year }}">
                    <h1 class="ui-page-title ui-month-heading">
                        <span>
                            {{ date('F', mktime(0, 0, 0, $month->month, 1)) }}
                            <span class="ui-month-year">{{ $month->year }}</span>
                        </span>
                        <x-icon name="chevron-down" />
                    </h1>
                </summary>
                <div class="ui-month-options">
                    @foreach($months as $option)
                        <x-button :href="route('months.show', $option)" variant="ghost"
                            :aria-current="$option->id === $month->id ? 'page' : null">
                            {{ date('F', mktime(0, 0, 0, $option->month, 1)) }} {{ $option->year }}
                        </x-button>
                    @endforeach
                </div>
            </details>
            <x-icon-button class="ui-month-step" icon="chevron-right" label="Next month"
                :href="$nextMonth ? route('months.show', $nextMonth) : null" :disabled="!$nextMonth" />
        </nav>
    </x-slot:heading>
    <x-slot:buttons>
        <x-button :href="route('outgoings.create', $month)" icon="plus" data-form-dialog aria-label="Add outgoing">
            Add<span class="hidden sm:inline"> outgoing</span>
        </x-button>
    </x-slot:buttons>

    @php
        $total_out = $month->sumOfCosts($month->id);
        $income = (float) $month->income;
        $remaining = $income - $total_out;
    @endphp

    @if(session('success'))<x-messages type="success">{{ session('success') }}</x-messages>@endif

    <div class="ui-list-toolbar">
        <div class="min-w-0">
            <p class="ui-help">Monthly income</p>
            <x-button variant="ghost" icon="pencil" data-edit-income aria-controls="edit-monthly-income"
                :aria-expanded="$errors->has('monthly_income') ? 'true' : 'false'">
                <span class="text-xl tabular-nums">&pound;{{ number_format($income, 2) }}</span>
                <span class="sr-only">Edit monthly income</span>
            </x-button>
        </div>
        <x-search-field target="outgoings-table" label="Search outgoings" />
    </div>

    <form id="edit-monthly-income" class="ui-income-form" method="POST" action="{{ route('months.update', $month) }}"
        @if(!$errors->has('monthly_income')) hidden @endif>
        @csrf
        @method('PATCH')
        <div class="min-w-0">
            <label for="monthly_income" class="block text-sm font-medium mb-2">Monthly income (&pound;)</label>
            <x-form.input type="number" min="0.01" step="0.01" name="monthly_income" id="monthly_income"
                :value="old('monthly_income', $month->income)" required />
            <x-form.error name="monthly_income" />
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button type="submit">Save income</x-button>
            <x-button variant="secondary" data-cancel-income>Cancel</x-button>
        </div>
    </form>

    <x-expense-list :items="$month->outgoings" :month="$month"
        empty-title="No outgoings this month" empty-description="Add an outgoing to start tracking your budget." />

    <section class="mt-8" aria-label="Outgoings breakdown">
        <h2 class="ui-section-title">Outgoings breakdown</h2>
        <dl class="ui-stats-grid">
            <div class="ui-stat-card">
                <dt class="ui-muted text-sm">Total out</dt>
                <dd class="ui-stat-value">&pound;{{ number_format($total_out, 2) }}</dd>
                <dd class="ui-help">{{ number_format($income > 0 ? $total_out / $income * 100 : 0, 2) }}% of income</dd>
            </div>
            <div class="ui-stat-card">
                <dt class="ui-muted text-sm">Total remaining</dt>
                <dd class="ui-stat-value">&pound;{{ number_format($remaining, 2) }}</dd>
                <dd class="ui-help">{{ number_format($income > 0 ? $remaining / $income * 100 : 0, 2) }}% of income</dd>
            </div>
            <div class="ui-stat-card">
                <dt class="ui-muted text-sm">Weekly budget</dt>
                <dd class="ui-stat-value">&pound;{{ number_format($remaining / 4, 2) }}</dd>
                <dd class="ui-help">Based on a four-week budget</dd>
            </div>
        </dl>
    </section>
    <x-category-breakdown :items="$month->outgoings" :income="$income" />

    <section class="mt-8" aria-label="Outgoings per day">
        <h2 class="ui-section-title">Outgoings per day</h2>
        <div class="ui-chart-card">
            <canvas id="myChart" role="img" aria-label="Line chart of outgoings by day. Individual amounts are listed above."></canvas>
        </div>
    </section>
    <script>
        const dailyOutgoings = @json($month->arrayOfOutgoings($month->id));
        new Chart("myChart", {
            type: "line",
            data: {
                labels: Object.keys(dailyOutgoings),
                datasets: [{
                    data: Object.values(dailyOutgoings),
                    label: "Outgoings",
                    borderColor: "#818cf8",
                    fill: false
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    </script>
    <x-form-dialog />
</x-layout>
