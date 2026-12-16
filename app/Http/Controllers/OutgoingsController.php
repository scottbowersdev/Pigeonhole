<?php

namespace App\Http\Controllers;

use App\Http\Requests\OutgoingRequest;
use App\Models\Category;
use App\Models\Month;
use App\Models\Outgoing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OutgoingsController extends Controller
{
    public function index() {}

    public function create(Month $month)
    {
        $data = [
            'month' => $month,
            'categories' => Category::where('user_id', Auth::id())->get()
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'title' => 'Add outgoing',
                'html' => view('outgoings.form', $data)->render(),
            ]);
        }

        return view('outgoings.create', $data);
    }

    public function show() {}

    public function store(OutgoingRequest $request, Month $month)
    {
        $attributes = $request->validated();

        DB::transaction(function () use ($month, $attributes) {
            $outgoing = $month->outgoings()->create([
                'recurring' => 0,
                'day' => $attributes['day'],
                'title' => $attributes['title'],
                'cost' => $attributes['cost'],
                'paid' => 0,
            ]);
            $outgoing->categories()->sync(empty($attributes['category']) ? [] : [$attributes['category']]);
        });

        $message = 'Your outgoing has been added successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('months.show', $month)]);
        }

        return redirect()->route('months.show', $month)->withSuccess($message);
    }

    public function edit(Outgoing $outgoing)
    {
        $outgoing->load('categories');
        $data = [
            'outgoing' => $outgoing,
            'month' => $outgoing->month, 
            'categories' => Category::where('user_id', Auth::id())->get()
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'title' => 'Edit outgoing',
                'html' => view('outgoings.form', $data)->render(),
            ]);
        }

        return view('outgoings.edit', $data);
    }

    public function update(OutgoingRequest $request, Outgoing $outgoing)
    {
        $attributes = $request->validated();
        $month = $outgoing->month;
        DB::transaction(function () use ($outgoing, $attributes) {
            $outgoing->update([
                'day' => $attributes['day'],
                'title' => $attributes['title'],
                'cost' => $attributes['cost'],
            ]);
            $outgoing->categories()->sync(empty($attributes['category']) ? [] : [$attributes['category']]);
        });

        $message = 'Your outgoing has been updated successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('months.show', $month)]);
        }

        return redirect()->route('months.show', $month)->withSuccess($message);
    }

    public function destroy(Outgoing $outgoing)
    {
        // Authorise

        // Delete
        $month = $outgoing->month;
        $outgoing->delete();

        // Redirect
        return redirect('/month/' . $month->id)->withSuccess('Your outgoing has been deleted successfully.');
    }

    public function delete(Outgoing $outgoing)
    {
        // Authorise

        // Delete
        $month = $outgoing->month;
        $outgoing->delete();

        // Redirect
        return redirect('/month/' . $month->id)->withSuccess('Your outgoing has been deleted successfully.');
    }

    public function paid(Request $request, Outgoing $outgoing)
    {
        $attributes = $request->validate(['paid' => ['sometimes', 'required', 'boolean']]);
        $month = $outgoing->month;
        $outgoing->update([
            'paid' => array_key_exists('paid', $attributes) ? (bool) $attributes['paid'] : !$outgoing->paid,
        ]);

        return redirect()->route('months.show', $month)
            ->withSuccess('Your outgoing has been marked as ' . ($outgoing->paid ? 'paid' : 'unpaid') . '.');
    }
}
