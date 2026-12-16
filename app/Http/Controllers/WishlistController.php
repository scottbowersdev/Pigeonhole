<?php

namespace App\Http\Controllers;

use App\Http\Requests\WishlistRequest;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index()
    {
        return view('wishlist.index', [
            'wishlist' => Wishlist::where('purchased', '0')
                ->where('user_id', Auth::id())
                ->with('categories')
                ->orderBy('priority', 'asc')
                ->orderBy('cost', 'asc')
                ->paginate(10),
        ]);
    }

    public function create()
    {
        $data = [
            'categories' => Category::where('user_id', Auth::id())->get()
        ];

        if (request()->expectsJson()) {
            return response()->json(['title' => 'Add wishlist item', 'html' => view('wishlist.form', $data)->render()]);
        }

        return view('wishlist.create', $data);
    }

    public function store(WishlistRequest $request)
    {
        $attributes = $request->validated();
        DB::transaction(function () use ($attributes) {
            $wishlist = Wishlist::create([
                'user_id' => Auth::id(),
                'priority' => $attributes['priority'],
                'title' => $attributes['title'],
                'cost' => $attributes['cost'],
                'url' => $attributes['url'] ?? null,
                'purchased' => false,
            ]);
            $wishlist->categories()->sync(empty($attributes['category']) ? [] : [$attributes['category']]);
        });

        $message = 'Your wishlist item has been added successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('wishlist.index')]);
        }

        return redirect()->route('wishlist.index')->withSuccess($message);
    }

    public function show() {}

    public function edit(Wishlist $wishlist)
    {
        $wishlist->load('categories');
        $data = [
            'wishlist' => $wishlist, 
            'categories' => Category::where('user_id', Auth::id())->get()
        ];

        if (request()->expectsJson()) {
            return response()->json(['title' => 'Edit wishlist item', 'html' => view('wishlist.form', $data)->render()]);
        }

        return view('wishlist.edit', $data);
    }

    public function update(WishlistRequest $request, Wishlist $wishlist)
    {
        $attributes = $request->validated();
        DB::transaction(function () use ($wishlist, $attributes) {
            $wishlist->update([
                'priority' => $attributes['priority'],
                'title' => $attributes['title'],
                'cost' => $attributes['cost'],
                'url' => $attributes['url'] ?? null,
            ]);
            $wishlist->categories()->sync(empty($attributes['category']) ? [] : [$attributes['category']]);
        });

        $message = 'Your wishlist item has been updated successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('wishlist.index')]);
        }

        return redirect()->route('wishlist.index')->withSuccess($message);
    }

    public function destroy(Wishlist $wishlist)
    {
        // Authorise

        // Delete
        $wishlist->delete();

        // Redirect
        return redirect('/wishlist')->withSuccess('Your wishlist item has been deleted successfully.');
    }

    public function delete(Wishlist $wishlist)
    {
        // Authoris

        // Delete
        $wishlist->delete();

        // Redirect
        return redirect('/wishlist')->withSuccess('Your wishlist item has been deleted successfully.');
    }

    public function paid(Wishlist $wishlist)
    {
        // Authorise

        // Delete
        $wishlist->update([
            'purchased' => 1,
            'date_purchased' => date('Y-m-d H:i:s')
        ]);

        // Redirect
        return redirect('/wishlist')->withSuccess('Your wishlist item has been marked as purchased');
    }
}
