<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\CategoryRequestCreate;

class CategoryController extends Controller
{
    public function getAll(): View
    {
        $categories = Category::with('user')->cursorPaginate(10);
        return view('categories.full', compact('categories'));
    }

    public function create(CategoryRequestCreate $request): RedirectResponse
    {
        $request->user()->categories()->create($request->validated());
        return redirect()->route('categories.full');
    }

    public function edit(Category $category): View
    {
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequestCreate $request, Category $category): RedirectResponse
    {

        $category->update($request->validated());
        return redirect()->route('categories.full');
    }
}
