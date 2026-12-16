<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\MonthController;
use App\Http\Controllers\OutgoingsController;
use App\Http\Controllers\OutgoingsRecurringController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\UserController;
use App\Models\Month;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//Dashboard
Route::get('/', function () {

    Auth::user()->generateMonths();

    $now   = now(); 
    $year  = (int) $now->year;
    $month = (int) $now->month;

    return view('index', [
        'months' => Month::where('user_id', Auth::id())
            ->where(function ($q) use ($year, $month) {
                $q->where('year', '>', $year)
                    ->orWhere(function ($q) use ($year, $month) {
                        $q->where('year', $year)
                            ->where('month', '>=', $month);
                    });
            })
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->with('outgoings.categories')
            ->get()
    ]);
})->middleware('auth')->name('dashboard');

// Months
Route::get('/month/{month}', function (Month $month) {
    $month->load('outgoings.categories');
    $months = Month::where('user_id', Auth::id())
        ->orderBy('year')->orderBy('month')->orderBy('id')
        ->get(['id', 'month', 'year']);
    $monthIndex = $months->search(fn (Month $candidate) => $candidate->id === $month->id);

    return view('outgoings.index', [
        'month' => $month,
        'months' => $months,
        'previousMonth' => $months->get($monthIndex - 1),
        'nextMonth' => $months->get($monthIndex + 1),
    ]);
})
    ->middleware('auth')
    ->can('access', 'month')
    ->name('months.show');

Route::patch('/month/{month}', [MonthController::class, 'update'])
    ->middleware('auth')
    ->can('access', 'month')
    ->name('months.update');

//Categories
Route::get('/categories', [CategoryController::class, 'index'])
    ->middleware('auth')
    ->name('categories.index');

Route::get('/categories/new', [CategoryController::class, 'create'])
    ->middleware('auth')
    ->name('categories.create');

Route::post('/categories', [CategoryController::class, 'store'])
    ->middleware('auth')
    ->name('categories.store');

Route::get('/categories/edit/{category}', [CategoryController::class, 'edit'])
    ->middleware('auth')
    ->can('access', 'category')
    ->name('categories.edit');

Route::patch('/categories/{category}', [CategoryController::class, 'update'])
    ->middleware('auth')
    ->can('access', 'category')
    ->name('categories.update');

Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->middleware('auth')
    ->can('access', 'category')
    ->name('categories.destroy');

//Outgoings
Route::get('/month/{month}/new-outgoing', [OutgoingsController::class, 'create'])
    ->middleware('auth')
    ->can('access', 'month')
    ->name('outgoings.create');

Route::post('/month/{month}/outgoings', [OutgoingsController::class, 'store'])
    ->middleware('auth')
    ->can('access', 'month')
    ->name('outgoings.store');

Route::get('/outgoings/edit/{outgoing}', [OutgoingsController::class, 'edit'])
    ->middleware('auth')
    ->can('access', 'outgoing')
    ->name('outgoings.edit');

Route::patch('/outgoings/{outgoing}', [OutgoingsController::class, 'update'])
    ->middleware('auth')
    ->can('access', 'outgoing')
    ->name('outgoings.update');

Route::delete('/outgoings/{outgoing}', [OutgoingsController::class, 'destroy'])
    ->middleware('auth')
    ->can('access', 'outgoing')
    ->name('outgoings.destroy');

Route::patch('/outgoings/{outgoing}/paid', [OutgoingsController::class, 'paid'])
    ->middleware('auth')
    ->can('access', 'outgoing')
    ->name('outgoings.paid');


// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])
    ->middleware('auth')
    ->name('wishlist.index');

Route::get('/wishlist/new', [WishlistController::class, 'create'])
    ->middleware('auth')
    ->name('wishlist.create');

Route::post('/wishlist', [WishlistController::class, 'store'])
    ->middleware('auth')
    ->name('wishlist.store');

Route::get('/wishlist/edit/{wishlist}', [WishlistController::class, 'edit'])
    ->middleware('auth')
    ->can('access', 'wishlist')
    ->name('wishlist.edit');

Route::patch('/wishlist/{wishlist}', [WishlistController::class, 'update'])
    ->middleware('auth')
    ->can('access', 'wishlist')
    ->name('wishlist.update');

Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])
    ->middleware('auth')
    ->can('access', 'wishlist')
    ->name('wishlist.destroy');

Route::patch('/wishlist/{wishlist}/purchased', [WishlistController::class, 'paid'])
    ->middleware('auth')
    ->can('access', 'wishlist')
    ->name('wishlist.purchased');


// Recurring Outgoings
Route::get('/recurring-outgoings', [OutgoingsRecurringController::class, 'index'])
    ->middleware('auth')
    ->name('recurring-outgoings.index');

Route::get('/recurring-outgoings/new', [OutgoingsRecurringController::class, 'create'])
    ->middleware('auth')
    ->name('recurring-outgoings.create');

Route::post('/recurring-outgoings', [OutgoingsRecurringController::class, 'store'])
    ->middleware('auth')
    ->name('recurring-outgoings.store');

Route::get('/recurring-outgoings/edit/{outgoingsRecurring}', [OutgoingsRecurringController::class, 'edit'])
    ->middleware('auth')
    ->can('access', 'outgoingsRecurring')
    ->name('recurring-outgoings.edit');

Route::patch('/recurring-outgoings/{outgoingsRecurring}', [OutgoingsRecurringController::class, 'update'])
    ->middleware('auth')
    ->can('access', 'outgoingsRecurring')
    ->name('recurring-outgoings.update');

Route::delete('/recurring-outgoings/{outgoingsRecurring}', [OutgoingsRecurringController::class, 'destroy'])
    ->middleware('auth')
    ->can('access', 'outgoingsRecurring')
    ->name('recurring-outgoings.destroy');

// Auth
Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('/login', [SessionController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [SessionController::class, 'store'])->middleware('guest');

Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('guest')->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'view'])->middleware('guest')->name('password.reset');
Route::patch('/reset-password', [ForgotPasswordController::class, 'update'])->middleware('guest')->name('password.update');

Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');

// Profile
Route::get('/profile', [UserController::class, 'index'])->middleware('auth');
Route::patch('/profile', [UserController::class, 'update'])->middleware('auth');
