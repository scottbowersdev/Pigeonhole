<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{

    public function index()
    {
        return view('category.index', [
            'categories' => Category::where('user_id', Auth::id())->orderBy('name', 'asc')->paginate(10),
        ]);
    }

    public function create()
    {
        if (request()->expectsJson()) {
            return response()->json(['title' => 'Add category', 'html' => view('category.form')->render()]);
        }

        return view('category.create');
    }

    public function store(CategoryRequest $request)
    {
        Category::create([...$request->validated(), 'user_id' => Auth::id()]);
        $message = 'Your category has been added successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('categories.index')]);
        }

        return redirect()->route('categories.index')->withSuccess($message);
    }

    public function show() {}

    public function edit(Category $category)
    {
        if (request()->expectsJson()) {
            return response()->json(['title' => 'Edit category', 'html' => view('category.form', ['category' => $category])->render()]);
        }

        return view('category.edit', [
            'category' => $category
        ]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        $message = 'Your category has been updated successfully.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);
            return response()->json(['redirect' => route('categories.index')]);
        }

        return redirect()->route('categories.index')->withSuccess($message);
    }

    public function destroy(Category $category)
    {
        // Authorise

        // Delete
        $category->delete();

        // Redirect
        return redirect('/categories')->withSuccess('Your category has been deleted successfully.');
    }

    public function delete(Category $category)
    {
        // Authoris

        // Delete
        $category->delete();

        // Redirect
        return redirect('/categories')->withSuccess('Your category has been deleted successfully.');
    }

}
