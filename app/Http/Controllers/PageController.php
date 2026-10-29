<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('about', [
            'about' => Setting::group('about'),
            'testimonials' => Testimonial::published()->take(3)->get(),
        ]);
    }

    public function contact(Request $request): View
    {
        return view('contact', [
            'faqs' => Faq::published()->get(),
            'product' => $request->filled('product')
                ? Product::published()->where('slug', $request->string('product'))->first()
                : null,
        ]);
    }
}
