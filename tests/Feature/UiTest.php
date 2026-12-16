<?php

use App\Models\Category;
use App\Models\Month;
use App\Models\Outgoing;
use App\Models\OutgoingsRecurring;
use App\Models\User;
use App\Models\Wishlist;

it('renders responsive expense actions without duplicating mutation forms', function () {
    $user = User::factory()->create();
    $month = Month::factory()->create(['user_id' => $user->id, 'income' => 0]);
    $outgoing = Outgoing::factory()->create([
        'month_id' => $month->id,
        'title' => 'A long recurring outgoing title for mobile layouts',
        'recurring' => true,
        'paid' => true,
    ]);

    $response = $this->actingAs($user)->get(route('months.show', $month));

    $response->assertOk()
        ->assertSee('Actions for '.$outgoing->title)
        ->assertSee('Mark unpaid: '.$outgoing->title)
        ->assertSee('Save income')
        ->assertSee('data-cancel-income', false)
        ->assertSee('data-confirm=', false)
        ->assertDontSee('onclick=')
        ->assertSee('0.00% of income');

    expect(substr_count($response->getContent(), 'action="'.route('outgoings.paid', $outgoing).'"'))->toBe(1);
    expect(substr_count($response->getContent(), 'action="'.route('outgoings.destroy', $outgoing).'"'))->toBe(1);
});

it('renders list actions for uncategorised items and paginated lists', function () {
    $user = User::factory()->create();
    OutgoingsRecurring::create(['user_id' => $user->id, 'title' => 'Rent', 'day' => 5, 'cost' => 500]);
    for ($i = 1; $i <= 11; $i++) {
        Wishlist::create(['user_id' => $user->id, 'title' => 'Wish '.$i, 'priority' => $i, 'cost' => 20, 'purchased' => false]);
        Category::create(['user_id' => $user->id, 'name' => 'Category '.$i, 'color' => 'Blue']);
    }

    $this->actingAs($user)->get(route('recurring-outgoings.index'))->assertOk()->assertSee('Actions for Rent');
    $this->get(route('wishlist.index'))->assertOk()->assertSee('Mark purchased')->assertSee('?page=2', false);
    $this->get(route('categories.index'))->assertOk()->assertSee('Search categories')->assertSee('?page=2', false);
});

it('navigates only between the owners existing months in chronological order across years', function () {
    $user = User::factory()->create();
    $january = Month::factory()->create(['user_id' => $user->id, 'year' => 2027, 'month' => 1]);
    $november = Month::factory()->create(['user_id' => $user->id, 'year' => 2026, 'month' => 11]);
    $december = Month::factory()->create(['user_id' => $user->id, 'year' => 2026, 'month' => 12]);
    $foreign = Month::factory()->create(['year' => 2026, 'month' => 12]);
    $deleted = Month::factory()->create(['user_id' => $user->id, 'year' => 2026, 'month' => 12]);
    $deleted->delete();

    $response = $this->actingAs($user)->get(route('months.show', $december));
    $response->assertOk()
        ->assertViewHas('months', fn ($months) => $months->modelKeys() === [$november->id, $december->id, $january->id])
        ->assertViewHas('previousMonth', fn ($month) => $month->is($november))
        ->assertViewHas('nextMonth', fn ($month) => $month->is($january))
        ->assertSee('aria-label="Choose month: December 2026"', false)
        ->assertDontSee('href="'.route('months.show', $foreign).'"', false)
        ->assertDontSee('href="'.route('months.show', $deleted).'"', false)
        ->assertDontSee('Pigeonhole home');

    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    expect($xpath->query('//h1')->length)->toBe(1);
    expect($xpath->query('//details[@data-month-picker]//a[@aria-current="page"]')->item(0)->getAttribute('href'))
        ->toBe(route('months.show', $december));
    expect($xpath->query('//header//a[normalize-space(.)="Back"]')->length)->toBe(0);

    $this->get(route('months.show', $november))->assertOk()
        ->assertViewHas('previousMonth', null)
        ->assertViewHas('nextMonth', fn ($month) => $month->is($december));
    $this->get(route('months.show', $january))->assertOk()
        ->assertViewHas('previousMonth', fn ($month) => $month->is($december))
        ->assertViewHas('nextMonth', null);
    $this->get(route('months.show', $foreign))->assertForbidden();
});

it('keeps a single month usable with no adjacent months', function () {
    $month = Month::factory()->create();

    $this->actingAs($month->user)->get(route('months.show', $month))->assertOk()
        ->assertViewHas('previousMonth', null)
        ->assertViewHas('nextMonth', null)
        ->assertSee('aria-label="Add outgoing"', false)
        ->assertSee('href="'.route('outgoings.create', $month).'"', false);
});

it('keeps form actions and navigation available throughout the app', function (string $url) {
    $this->actingAs(User::factory()->create())->get($url)->assertOk()
        ->assertSee('More')
        ->assertSee('Main navigation')
        ->assertSee('ui-form-grid')
        ->assertSee('ui-button--secondary', false);
})->with(['/categories/new', '/wishlist/new', '/recurring-outgoings/new', '/profile']);

it('keeps payment and confirmed deletion endpoints working for list forms', function () {
    $user = User::factory()->create();
    $month = Month::factory()->create(['user_id' => $user->id]);
    $outgoing = Outgoing::factory()->create(['month_id' => $month->id, 'paid' => false]);

    $this->actingAs($user)->patch(route('outgoings.paid', $outgoing))->assertRedirect(route('months.show', $month));
    expect($outgoing->fresh()->paid)->toBeTrue();

    $this->delete(route('outgoings.destroy', $outgoing))->assertRedirect(route('months.show', $month));
    $this->assertSoftDeleted($outgoing);
});

it('offers swipe-to-paid only for unpaid monthly outgoings while retaining payment buttons', function () {
    $user = User::factory()->create();
    $month = Month::factory()->create(['user_id' => $user->id]);
    $unpaid = Outgoing::factory()->create(['month_id' => $month->id, 'paid' => false]);
    $paid = Outgoing::factory()->create(['month_id' => $month->id, 'paid' => true]);
    OutgoingsRecurring::create(['user_id' => $user->id, 'title' => 'Rent', 'day' => 5, 'cost' => 500]);
    Wishlist::create(['user_id' => $user->id, 'title' => 'Wish', 'priority' => 1, 'cost' => 20, 'purchased' => false]);

    $response = $this->actingAs($user)->get(route('months.show', $month))->assertOk()
        ->assertSee('Mark paid: '.$unpaid->title)->assertSee('Mark unpaid: '.$paid->title)
        ->assertSee('id="outgoing-payment-'.$unpaid->id.'"', false)
        ->assertSee('id="outgoing-payment-'.$paid->id.'"', false)
        ->assertSee('name="paid" value="1"', false)->assertSee('name="paid" value="0"', false)
        ->assertSee('data-swipe-help hidden', false);
    expect(substr_count($response->getContent(), 'data-swipe-paid'))->toBe(1);
    expect(substr_count($response->getContent(), 'action="'.route('outgoings.paid', $unpaid).'"'))->toBe(1);

    $this->get(route('wishlist.index'))->assertOk()->assertDontSee('data-swipe-paid', false)->assertDontSee('data-payment-form', false);
    $this->get(route('recurring-outgoings.index'))->assertOk()->assertDontSee('data-swipe-paid', false);
});

it('sets payment state idempotently and rejects invalid or unauthorised payment changes', function () {
    $month = Month::factory()->create();
    $outgoing = Outgoing::factory()->create(['month_id' => $month->id, 'paid' => false]);
    $url = route('outgoings.paid', $outgoing);
    $this->actingAs($month->user);

    foreach ([true, true, false, false] as $paid) {
        $this->patch($url, ['paid' => $paid ? '1' : '0'])->assertRedirect(route('months.show', $month))->assertSessionHas('success');
        expect($outgoing->fresh()->paid)->toBe($paid);
    }

    $this->patchJson($url, ['paid' => 'invalid'])->assertUnprocessable()->assertJsonValidationErrors('paid');
    expect($outgoing->fresh()->paid)->toBeFalse();
    $this->actingAs(User::factory()->create())->patchJson($url, ['paid' => 1])->assertForbidden();
    expect($outgoing->fresh()->paid)->toBeFalse();
});

it('renders edit forms with working external delete buttons and shared controls', function () {
    $user = User::factory()->create();
    $month = Month::factory()->create(['user_id' => $user->id]);
    $outgoing = Outgoing::factory()->create(['month_id' => $month->id]);
    $category = Category::factory()->create(['user_id' => $user->id]);
    $recurring = OutgoingsRecurring::create(['user_id' => $user->id, 'title' => 'Rent', 'day' => 5, 'cost' => 500]);
    $wishlist = Wishlist::create(['user_id' => $user->id, 'title' => 'Wish', 'priority' => 1, 'cost' => 20, 'purchased' => false]);

    $this->actingAs($user);
    foreach ([
        route('outgoings.edit', $outgoing),
        route('categories.edit', $category),
        route('recurring-outgoings.edit', $recurring),
        route('wishlist.edit', $wishlist),
    ] as $url) {
        $this->get($url)->assertOk()
            ->assertSee('form="delete-form"', false)
            ->assertSee('data-confirm=', false)
            ->assertSee('ui-button--secondary', false)
            ->assertSee('id="confirm-dialog"', false);
    }
});

it('preserves invalid form input when returning to a shared form', function () {
    $this->actingAs(User::factory()->create())
        ->withSession(['_old_input' => ['cost' => '12.34', 'title' => 'My original title']])
        ->get(route('wishlist.create'))->assertOk()
        ->assertSee('value="12.34"', false)
        ->assertSee('value="My original title"', false);
});
