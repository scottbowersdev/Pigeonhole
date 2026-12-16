<?php

namespace App\Http\Controllers;

use App\Http\Requests\OutgoingRequest;
use App\Models\Category;
use App\Models\Outgoing;
use App\Models\OutgoingsRecurring;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OutgoingsRecurringController extends Controller
{
    public function index()
    {
        return view('recurring-outgoings.index', [
            'recurring_outgoings' => OutgoingsRecurring::where('user_id', Auth::id())
                ->with('categories')
                ->orderBy('day', 'asc')
                ->orderBy('cost', 'asc')
                ->get(),
        ]);
    }

    public function create()
    {
        $data = [
            'categories' => Category::where('user_id', Auth::id())->get()
        ];

        if (request()->expectsJson()) {
            return response()->json(['title' => 'Add recurring outgoing', 'html' => view('recurring-outgoings.form', $data)->render()]);
        }

        return view('recurring-outgoings.create', $data);
    }

    public function store(OutgoingRequest $request)
    {
        $attributes = $request->validated();
        DB::transaction(function () use ($attributes) {
            $outgoingRecurring = OutgoingsRecurring::create([
                'user_id' => Auth::id(),
                'day' => $attributes['day'],
                'title' => $attributes['title'],
                'cost' => $attributes['cost'],
            ]);
            $categoryIds = empty($attributes['category']) ? [] : [(int) $attributes['category']];
            $outgoingRecurring->categories()->sync($categoryIds);

            $currentYear = (int) date('Y');
            $currentMonth = (int) date('n');
            $months = Auth::user()->months()->where(function ($query) use ($currentYear, $currentMonth) {
                $query->where('year', '>', $currentYear)
                    ->orWhere(function ($query) use ($currentYear, $currentMonth) {
                        $query->where('year', $currentYear)->where('month', '>', $currentMonth);
                    });
            })->get();

            foreach ($months as $month) {
                $newOutgoing = $month->outgoings()->create([
                    'title' => $outgoingRecurring->title,
                    'cost' => $outgoingRecurring->cost,
                    'day' => $outgoingRecurring->day,
                    'recurring' => true,
                ]);
                $newOutgoing->categories()->sync($categoryIds);
            }
        });

        $message = 'Your recurring outgoing has been added successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('recurring-outgoings.index')]);
        }

        return redirect()->route('recurring-outgoings.index')->withSuccess($message);
    }

    public function edit(OutgoingsRecurring $outgoingsRecurring)
    {
        $outgoingsRecurring->load('categories');
        $data = [
            'recurring_outgoings' => $outgoingsRecurring, 
            'categories' => Category::where('user_id', Auth::id())->get()
        ];

        if (request()->expectsJson()) {
            return response()->json(['title' => 'Edit recurring outgoing', 'html' => view('recurring-outgoings.form', $data)->render()]);
        }

        return view('recurring-outgoings.edit', $data);
    }

    public function update(OutgoingRequest $request, OutgoingsRecurring $outgoingsRecurring)
    {
        $attributes = $request->validated();
        DB::transaction(function () use ($outgoingsRecurring, $attributes) {
            $currentYear = (int) date('Y');
            $currentMonth = (int) date('n');
            $months = Auth::user()->months()->where(function ($query) use ($currentYear, $currentMonth) {
                $query->where('year', '>', $currentYear)
                    ->orWhere(function ($query) use ($currentYear, $currentMonth) {
                        $query->where('year', $currentYear)->where('month', '>', $currentMonth);
                    });
            })->whereHas('outgoings', function ($query) use ($outgoingsRecurring) {
                $query->where('recurring', true)->where('day', $outgoingsRecurring->day)
                    ->where('title', $outgoingsRecurring->title)->where('cost', $outgoingsRecurring->cost);
            })->get();
            $categoryIds = empty($attributes['category']) ? [] : [(int) $attributes['category']];
            $categoryChanged = $outgoingsRecurring->categories()->pluck('categories.id')
                ->map(fn ($id) => (int) $id)->all() !== $categoryIds;
            $details = [
                'day' => $attributes['day'],
                'title' => $attributes['title'],
                'cost' => $attributes['cost'],
            ];

            foreach ($months as $month) {
                $existingOutgoing = $month->outgoings()->where('recurring', true)
                    ->where('day', $outgoingsRecurring->day)->where('title', $outgoingsRecurring->title)
                    ->where('cost', $outgoingsRecurring->cost)->firstOrFail();
                $existingOutgoing->update($details);
                // Preserve per-month overrides unless the recurring category changes.
                if ($categoryChanged) {
                    $existingOutgoing->categories()->sync($categoryIds);
                }
            }

            $outgoingsRecurring->update($details);
            $outgoingsRecurring->categories()->sync($categoryIds);
        });

        $message = 'Your recurring outgoing has been updated successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('recurring-outgoings.index')]);
        }

        return redirect()->route('recurring-outgoings.index')->withSuccess($message);
    }

    public function destroy(OutgoingsRecurring $outgoingsRecurring)
    {

        // Update recurring outgoing for all future monthly outgoings
        $user = Auth::user();
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $months = $user->months()->where(function ($query) use ($currentYear, $currentMonth) {
            $query->where('year', '>', $currentYear)
                ->orWhere(function ($query) use ($currentYear, $currentMonth) {
                    $query->where('year', $currentYear)
                        ->where('month', '>', $currentMonth);
                });
        })->whereHas('outgoings', function($query) use($outgoingsRecurring) {
                $query->where('recurring', 1)->where('day', $outgoingsRecurring->day)->where('title', $outgoingsRecurring->title)->where('cost', $outgoingsRecurring->cost);
            })->get();

        foreach($months as $month) {

            $existing_outgoing = Outgoing::where('month_id', $month->id)->where('recurring', 1)->where('day', $outgoingsRecurring->day)->where('title', $outgoingsRecurring->title)->where('cost', $outgoingsRecurring->cost)->first();
            
            $existing_outgoing->delete();
            $existing_outgoing->categories()->detach();

        }

        // Delete
        $outgoingsRecurring->delete();

        // Redirect
        return redirect('/recurring-outgoings')->withSuccess('Your recurring outgoing has been deleted successfully.');
    }

    public function delete(OutgoingsRecurring $outgoingsRecurring)
    {

        // Update recurring outgoing for all future monthly outgoings
        $user = Auth::user();
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $months = $user->months()->whereHas('outgoings', function($query) use($outgoingsRecurring) {
                $query->where('recurring', 1)->where('day', $outgoingsRecurring->day)->where('title', $outgoingsRecurring->title)->where('cost', $outgoingsRecurring->cost);
            })->where(function ($query) use ($currentYear, $currentMonth) {
                $query->where('year', '>', $currentYear)
                    ->orWhere(function ($query) use ($currentYear, $currentMonth) {
                        $query->where('year', $currentYear)
                            ->where('month', '>', $currentMonth);
                    });
            })->get();

        foreach($months as $month) {

            $existing_outgoing = Outgoing::where('month_id', $month->id)->where('recurring', 1)->where('day', $outgoingsRecurring->day)->where('title', $outgoingsRecurring->title)->where('cost', $outgoingsRecurring->cost)->first();
            
            $existing_outgoing->delete();
            $existing_outgoing->categories()->detach();

        }

        // Delete
        $outgoingsRecurring->delete();

        // Redirect
        return redirect('/recurring-outgoings')->withSuccess('Your recurring outgoing has been deleted successfully.');
    }
}
