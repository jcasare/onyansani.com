<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_published, 404);

        return $this->render($product);
    }

    /**
     * The product page for a record that may be unsaved, as dashboard previews need.
     */
    public function render(Product $product): View
    {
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
