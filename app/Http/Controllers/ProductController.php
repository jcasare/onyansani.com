<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_published, 404);

        $product->load('category');

        return view('products.show', [
            'product' => $product,
            'related' => Product::published()->with('category')
                ->whereKeyNot($product->getKey())
                ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
                ->take(4)
                ->get(),
        ]);
    }
}
