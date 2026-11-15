<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(): View
    {
        return view('collections.index', [
            'categories' => Category::published()->withCount(['products' => fn ($q) => $q->where('is_published', true)])->get(),
            'products' => Product::published()->with('category')->paginate(12),
        ]);
    }

    public function show(Category $category): View
    {
        abort_unless($category->is_published, 404);

        return $this->render($category);
    }

    public function render(Category $category): View
    {
        return view('collections.show', [
            'category' => $category,
            'categories' => Category::published()->get(),
            'products' => $category->products()->published()->with('category')->paginate(12),
        ]);
    }
}
