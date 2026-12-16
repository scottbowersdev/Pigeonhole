<?php

use App\Models\Category;
use App\Models\Month;
use App\Models\Outgoing;
use App\Models\OutgoingsRecurring;
use App\Models\User;
use App\Models\Wishlist;

dataset('list editors', [
    'wishlist' => ['wishlist', Wishlist::class, ['priority' => 2, 'title' => 'Headphones', 'cost' => 30, 'url' => 'https://example.com/product'], 'wishlist item'],
    'recurring' => ['recurring-outgoings', OutgoingsRecurring::class, ['day' => 5, 'title' => 'Subscription', 'cost' => 30], 'recurring outgoing'],
    'category' => ['categories', Category::class, ['name' => 'Travel', 'color' => 'Blue'], 'category'],
]);

it('serves each shared editor as a standalone page and a dialog fragment', function ($kind, $model, $attributes, $label) {
    $user = User::factory()->create();
    $item = $model::create([...$attributes, 'user_id' => $user->id]);
    $this->actingAs($user);

    foreach (['create' => 'Add', 'edit' => 'Edit'] as $action => $title) {
        $url = route($kind.'.'.$action, $action === 'edit' ? $item : []);
        $this->get($url)->assertOk()->assertSee('Main navigation')->assertSee('data-editor-form', false);
        $response = $this->getJson($url)->assertOk()->assertJsonPath('title', $title.' '.$label);
        expect($response->json('html'))->toContain('data-editor-form', 'data-form-error', 'data-save-form')
            ->not->toContain('Main navigation');
        if ($action === 'edit') {
            expect($response->json('html'))->toContain('value="PATCH"', route($kind.'.update', $item));
        }
    }

    $response = $this->get(route($kind.'.index'))->assertOk()
        ->assertSee('id="form-dialog"', false)->assertSee('data-form-dialog', false);
    expect(substr_count($response->getContent(), 'id="form-dialog"'))->toBe(1);
    expect(preg_match_all('/<a\b[^>]*\sdata-form-dialog(?:[=\s>])/', $response->getContent()))->toBe(2);
})->with('list editors');

it('keeps editor authentication and ownership checks on JSON endpoints', function ($kind, $model, $attributes) {
    $owner = User::factory()->create();
    $item = $model::create([...$attributes, 'user_id' => $owner->id]);
    $this->getJson(route($kind.'.create'))->assertUnauthorized();
    $this->postJson(route($kind.'.store'), $attributes)->assertUnauthorized();

    $this->actingAs(User::factory()->create())
        ->getJson(route($kind.'.edit', $item))->assertForbidden();
    $this->patchJson(route($kind.'.update', $item), $attributes)->assertForbidden();
    expect($item->fresh()->only(array_keys($attributes)))->toEqual($item->only(array_keys($attributes)));
})->with('list editors');

it('returns validation errors without partially creating or updating an item', function ($kind, $model, $attributes) {
    $user = User::factory()->create();
    $item = $model::create([...$attributes, 'user_id' => $user->id]);
    $foreignCategory = Category::factory()->create(['user_id' => User::factory()->create()->id]);
    $invalid = match ($kind) {
        'categories' => ['name' => '', 'color' => 'Not a colour'],
        'wishlist' => ['title' => '', 'cost' => 0, 'priority' => 1.5, 'url' => 'javascript:alert(1)', 'category' => $foreignCategory->id],
        'recurring-outgoings' => ['title' => '', 'cost' => 0, 'day' => 32, 'category' => $foreignCategory->id],
    };
    $this->actingAs($user);
    $this->postJson(route($kind.'.store'), $invalid)->assertUnprocessable()->assertJsonValidationErrors(array_keys($invalid));
    $this->patchJson(route($kind.'.update', $item), $invalid)->assertUnprocessable()->assertJsonValidationErrors(array_keys($invalid));

    expect($model::where('user_id', $user->id)->count())->toBe(1);
    expect($item->fresh()->only(array_keys($attributes)))->toEqual($item->only(array_keys($attributes)));
})->with('list editors');

it('saves each editor through JSON while keeping standalone submissions working', function ($kind, $model, $attributes) {
    $user = User::factory()->create();
    $category = Category::factory()->create(['user_id' => $user->id]);
    $this->actingAs($user);
    $data = $kind === 'categories' ? $attributes : [...$attributes, 'category' => $category->id];

    $this->postJson(route($kind.'.store'), $data)->assertOk()
        ->assertJsonPath('redirect', route($kind.'.index'))->assertSessionHas('success');
    $item = $model::where('user_id', $user->id)->where($kind === 'categories' ? 'name' : 'title', $attributes[$kind === 'categories' ? 'name' : 'title'])->sole();
    if ($kind !== 'categories') {
        expect($item->categories()->pluck('categories.id')->all())->toBe([$category->id]);
    }

    $updated = $kind === 'categories'
        ? ['name' => 'Updated category', 'color' => 'Purple']
        : [...$attributes, 'title' => 'Updated item', 'cost' => 40, 'category' => '', ...($kind === 'wishlist' ? ['url' => ''] : [])];
    $this->patchJson(route($kind.'.update', $item), $updated)->assertOk()
        ->assertJsonPath('redirect', route($kind.'.index'))->assertSessionHas('success');
    if ($kind !== 'categories') {
        expect($item->categories()->count())->toBe(0);
    }
    if ($kind === 'wishlist') {
        expect($item->fresh()->url)->toBeNull();
    }
    $this->get(route($kind.'.index'))->assertOk()->assertSee($updated[$kind === 'categories' ? 'name' : 'title']);
    $this->post(route($kind.'.store'), $attributes)->assertRedirect(route($kind.'.index'));
    $this->patch(route($kind.'.update', $item), $attributes)->assertRedirect(route($kind.'.index'));
    $this->assertDatabaseHas($item->getTable(), ['id' => $item->id, ...$attributes]);
})->with('list editors');

it('preserves selected colours and categories when a standalone edit has validation errors', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['user_id' => $user->id, 'color' => 'Blue']);
    $otherCategory = Category::factory()->create(['user_id' => $user->id]);
    $wishlist = Wishlist::create(['user_id' => $user->id, 'priority' => 1, 'title' => 'Wish', 'cost' => 10]);
    $wishlist->categories()->attach($category);
    $this->actingAs($user);

    $url = route('categories.edit', $category);
    $this->from($url)->patch(route('categories.update', $category), ['name' => '', 'color' => 'Red'])
        ->assertRedirect($url)->assertSessionHasErrors('name');
    $response = $this->get($url)->assertOk();
    expect($response->getContent())->toContain('value="Red" selected')->not->toContain('value="Blue" selected');

    $url = route('wishlist.edit', $wishlist);
    $this->from($url)->patch(route('wishlist.update', $wishlist), [
        'priority' => 1, 'title' => 'Keep these edits', 'cost' => 0, 'category' => $otherCategory->id,
    ])->assertRedirect($url)->assertSessionHasErrors('cost');
    $response = $this->get($url)->assertOk()->assertSee('value="Keep these edits"', false);
    expect($response->getContent())->toContain('value="'.$otherCategory->id.'" selected')->not->toContain('value="'.$category->id.'" selected');
});

it('adds and clears recurring categories in future months without changing current or past entries', function () {
    $user = User::factory()->create();
    $currentDate = now()->startOfMonth();
    $pastDate = $currentDate->copy()->subMonth();
    $futureDate = $currentDate->copy()->addMonth();
    $current = Month::factory()->create(['user_id' => $user->id, 'year' => $currentDate->year, 'month' => $currentDate->month]);
    $past = Month::factory()->create(['user_id' => $user->id, 'year' => $pastDate->year, 'month' => $pastDate->month]);
    $future = Month::factory()->create(['user_id' => $user->id, 'year' => $futureDate->year, 'month' => $futureDate->month]);
    $otherUserMonth = Month::factory()->create(['year' => $futureDate->year, 'month' => $futureDate->month]);
    $category = Category::factory()->create(['user_id' => $user->id]);
    $original = ['day' => 10, 'title' => 'Subscription', 'cost' => 15];
    $this->actingAs($user)->postJson(route('recurring-outgoings.store'), $original)->assertOk();
    $recurring = OutgoingsRecurring::where('user_id', $user->id)->sole();
    $futureOutgoing = $future->outgoings()->sole();
    expect($current->outgoings()->count())->toBe(0);
    expect($past->outgoings()->count())->toBe(0);
    expect($otherUserMonth->outgoings()->count())->toBe(0);

    $currentOutgoing = Outgoing::factory()->create([...$original, 'month_id' => $current->id, 'recurring' => true]);
    $pastOutgoing = Outgoing::factory()->create([...$original, 'month_id' => $past->id, 'recurring' => true]);
    $updated = ['day' => 12, 'title' => 'Updated subscription', 'cost' => 20, 'category' => $category->id];
    $this->patchJson(route('recurring-outgoings.update', $recurring), $updated)->assertOk();
    expect($futureOutgoing->fresh()->title)->toBe('Updated subscription');
    expect($futureOutgoing->categories()->pluck('categories.id')->all())->toBe([$category->id]);
    expect($recurring->categories()->pluck('categories.id')->all())->toBe([$category->id]);

    $monthlyCategory = Category::factory()->create(['user_id' => $user->id]);
    $futureOutgoing->categories()->sync([$monthlyCategory->id]);
    $this->patchJson(route('recurring-outgoings.update', $recurring), [...$updated, 'cost' => 25])->assertOk();
    expect($futureOutgoing->categories()->pluck('categories.id')->all())->toBe([$monthlyCategory->id]);

    $this->patchJson(route('recurring-outgoings.update', $recurring), [...$updated, 'category' => ''])->assertOk();
    expect($futureOutgoing->categories()->count())->toBe(0);
    expect($recurring->categories()->count())->toBe(0);
    expect($currentOutgoing->fresh()->title)->toBe('Subscription');
    expect($pastOutgoing->fresh()->title)->toBe('Subscription');
    expect($currentOutgoing->fresh()->cost)->toBe('15.00');
    expect($otherUserMonth->outgoings()->count())->toBe(0);
});
