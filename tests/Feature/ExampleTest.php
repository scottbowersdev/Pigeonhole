<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});

it('shows the dashboard to authenticated users', function () {
    $user = \App\Models\User::factory()->create();

    $response = $this->actingAs($user)->get('/');

    $response->assertOk();
    $response->assertSee('Dashboard');
});

it('shows a month without lazy-loading categories', function () {
    $user = \App\Models\User::factory()->create();
    $month = \App\Models\Month::factory()->create([
        'user_id' => $user->id,
        'month' => now()->month,
        'year' => now()->year,
        'income' => 2000,
    ]);
    $outgoing = \App\Models\Outgoing::factory()->create([
        'month_id' => $month->id,
        'title' => 'Rent',
        'cost' => 500,
    ]);

    $category = \App\Models\Category::factory()->create([
        'user_id' => $user->id,
        'name' => 'Housing',
        'color' => 'Blue',
    ]);
    $outgoing->categories()->attach($category);

    $response = $this->actingAs($user)->get(route('months.show', $month));

    $response->assertOk();
    $response->assertSee('Rent');
    $response->assertSee('Housing');
});
