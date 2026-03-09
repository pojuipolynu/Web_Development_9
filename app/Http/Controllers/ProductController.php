<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProductRequestCreate;

class ProductController extends Controller
{

    public function create(ProductRequestCreate $request): RedirectResponse
    {
        $request->user()->products()->create($request->validated());
        return redirect()->route('products.full');
    }

    public function getAll(): View
    {
        $products = Product::with(['category', 'user'])->cursorPaginate(10);
        return view('products.full', compact('products'));
    }

    public function getByCategory(Category $category): View
    {
        $products = $category->products()->with('user')->cursorPaginate(10);
        return view('products.full', compact('products'));
    }

    public function edit(Product $product): View
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequestCreate $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());
        return redirect()->route('products.full');
    }

    public function createForm(): View
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }
}
