<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'home' => Setting::group('home'),
            'occasions' => Category::published()->where('is_featured', true)->take(3)->get(),
            'featured' => Product::published()->with('category')->reorder()->orderByDesc('is_featured')->orderBy('sort_order')->latest()->take(8)->get(),
            'posts' => config('onyansani.features.journal') ? Post::published()->take(3)->get() : collect(),
            'testimonials' => Testimonial::published()->take(3)->get(),
        ]);
    }
}
