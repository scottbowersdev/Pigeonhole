<?php

use App\Models\Category;
use App\Models\Month;
use App\Models\Outgoing;
use App\Models\User;

it('serves shared outgoing forms as dialog fragments and standalone pages', function () {
    $user = User::factory()->create();
    $month = Month::factory()->create(['user_id' => $user->id]);
    $category = Category::factory()->create(['user_id' => $user->id]);
    $outgoing = Outgoing::factory()->create(['month_id' => $month->id, 'title' => 'Train ticket']);
    $outgoing->categories()->attach($category);
    $this->actingAs($user);

    foreach ([
        route('outgoings.create', $month) => 'Add outgoing',
        route('outgoings.edit', $outgoing) => 'Edit outgoing',
    ] as $url => $title) {
        $this->get($url)->assertOk()->assertSee('Main navigation')->assertSee('data-editor-form', false);
        $response = $this->getJson($url)->assertOk()->assertJsonPath('title', $title);
        expect($response->json('html'))->toContain('data-editor-form', $category->name)->not->toContain('Main navigation');
    }

    $this->get(route('months.show', $month))->assertOk()->assertSee('id="form-dialog"', false);
    $this->get('/profile')->assertOk()->assertDontSee('id="form-dialog"', false)->assertDontSee('data-form-dialog', false);
});

it('restricts all outgoing form endpoints to the month owner', function () {
    $month = Month::factory()->create();
    $outgoing = Outgoing::factory()->create(['month_id' => $month->id]);
    $data = ['day' => 5, 'title' => 'Not allowed', 'cost' => 10];
    $this->actingAs(User::factory()->create());

    $this->getJson(route('outgoings.create', $month))->assertForbidden();
    $this->getJson(route('outgoings.edit', $outgoing))->assertForbidden();
    $this->postJson(route('outgoings.store', $month), $data)->assertForbidden();
    $this->patchJson(route('outgoings.update', $outgoing), $data)->assertForbidden();
    expect($outgoing->fresh()->title)->not->toBe('Not allowed');
    expect($month->outgoings()->count())->toBe(1);
});

it('returns inline validation errors without writing invalid outgoings', function () {
    $month = Month::factory()->create();
    $otherCategory = Category::factory()->create(['user_id' => User::factory()->create()->id]);
    $this->actingAs($month->user)
        ->postJson(route('outgoings.store', $month), [
            'day' => 1.5, 'title' => str_repeat('x', 256), 'cost' => 0, 'category' => $otherCategory->id,
        ])->assertUnprocessable()->assertJsonValidationErrors(['day', 'title', 'cost', 'category']);

    expect($month->outgoings()->count())->toBe(0);
});

it('creates and edits an outgoing through JSON and refreshes the month totals and categories', function () {
    $month = Month::factory()->create(['income' => 1000]);
    $category = Category::factory()->create(['user_id' => $month->user_id, 'name' => 'Travel']);
    $this->actingAs($month->user);

    $this->postJson(route('outgoings.store', $month), [
        'day' => 12, 'title' => 'Train ticket', 'cost' => 125, 'category' => $category->id,
    ])->assertOk()->assertJsonPath('redirect', route('months.show', $month))->assertSessionHas('success');

    $outgoing = $month->outgoings()->sole();
    expect($outgoing->categories()->pluck('categories.id')->all())->toBe([$category->id]);
    $this->get(route('months.show', $month))->assertOk()->assertSee('Train ticket')->assertSee('Travel')->assertSee('875.00');

    $this->patchJson(route('outgoings.update', $outgoing), [
        'day' => 13, 'title' => 'Updated ticket', 'cost' => 200, 'category' => '',
    ])->assertOk()->assertJsonPath('redirect', route('months.show', $month))->assertSessionHas('success');

    expect($outgoing->fresh()->title)->toBe('Updated ticket');
    expect($outgoing->categories()->count())->toBe(0);
    $this->get(route('months.show', $month))->assertOk()->assertSee('Updated ticket')->assertSee('800.00')->assertDontSee('Travel');
});

it('preserves edits on failed validation and supports standalone saves', function () {
    $month = Month::factory()->create();
    $outgoing = Outgoing::factory()->create(['month_id' => $month->id, 'title' => 'Original']);
    $category = Category::factory()->create(['user_id' => $month->user_id]);
    $this->actingAs($month->user);
    $url = route('outgoings.edit', $outgoing);

    $this->from($url)->patch(route('outgoings.update', $outgoing), [
        'day' => 32, 'title' => 'Keep this text', 'cost' => '12.34', 'category' => $category->id,
    ])->assertRedirect($url)->assertSessionHasErrors('day');
    expect($outgoing->fresh()->title)->toBe('Original');
    $this->get($url)->assertOk()->assertSee('value="Keep this text"', false)->assertSee('value="12.34"', false);

    $this->post(route('outgoings.store', $month), ['day' => 1, 'title' => 'Standalone', 'cost' => 10])
        ->assertRedirect(route('months.show', $month));
    $this->patch(route('outgoings.update', $outgoing), ['day' => 2, 'title' => 'Standalone update', 'cost' => 20])
        ->assertRedirect(route('months.show', $month));
    expect($outgoing->fresh()->title)->toBe('Standalone update');
});
