<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Setting;
use App\Models\Testimonial;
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

    public function contact(): View
    {
        return view('contact', [
            'faqs' => Faq::published()->get(),
        ]);
    }
}
