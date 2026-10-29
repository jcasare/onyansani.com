<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $journal = config('onyansani.features.journal');

            $urls = collect(array_filter([
                [route('home'), null, '1.0'],
                [route('collections.index'), null, '0.9'],
                [route('about'), null, '0.7'],
                [route('contact'), null, '0.7'],
                $journal ? [route('journal.index'), null, '0.6'] : null,
            ]))
                ->merge(Category::published()->get()->map(fn ($c) => [route('collections.show', $c), $c->updated_at, '0.8']))
                ->merge(Product::published()->get()->map(fn ($p) => [route('products.show', $p), $p->updated_at, '0.8']))
                ->merge($journal ? Post::published()->get()->map(fn ($p) => [route('journal.show', $p), $p->updated_at, '0.6']) : []);

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', 'Disallow: /*?*product=', '', 'Sitemap: '.route('sitemap')]
            // Keep staging and local copies out of search results.
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
