<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Support\Preview;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\View;

class PreviewController extends Controller
{
    public function __invoke(Request $request, string $token): Response
    {
        $payload = Preview::get($token);
        $user = $request->user();

        // Only the editor who made the preview can open it.
        abort_unless($payload && $user && $payload['user_id'] === $user->id, 404);
        abort_unless($user->canAccessPanel(Filament::getPanel('admin')), 403);

        $page = $payload['kind'] === 'settings' ? $this->settingsPage($request, $payload) : null;

        View::share('preview', [
            'token' => $token,
            'page' => $page,
            'pages' => $page ? Preview::pages() : [],
        ]);

        $view = match ($payload['kind']) {
            'settings' => $this->renderPage($page, $payload),
            'product' => app(ProductController::class)->render($this->record(Product::class, $payload)),
            'category' => app(CollectionController::class)->render($this->record(Category::class, $payload)),
            'post' => app(JournalController::class)->render($this->post($payload)),
        };

        // Rendering happens here, so the overrides can be dropped straight after.
        $response = response($view)
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'no-store');

        View::share('preview', null);
        app()->forgetInstance('settings.preview.'.($payload['group'] ?? ''));

        return $response;
    }

    protected function settingsPage(Request $request, array $payload): string
    {
        $page = $request->query('page', $payload['page'] ?? 'home');

        return array_key_exists($page, Preview::pages()) ? $page : 'home';
    }

    protected function renderPage(string $page, array $payload): \Illuminate\Contracts\View\View
    {
        app()->instance("settings.preview.{$payload['group']}", $payload['data']);

        return match ($page) {
            'about' => app(PageController::class)->about(),
            'contact' => app(PageController::class)->contact(),
            'collections' => app(CollectionController::class)->index(),
            'journal' => app(JournalController::class)->index(),
            default => app(HomeController::class)(),
        };
    }

    /**
     * The saved record (or a new one) with the unsaved form values on top. Nothing is written.
     *
     * @template T of \Illuminate\Database\Eloquent\Model
     *
     * @param  class-string<T>  $class
     * @return T
     */
    protected function record(string $class, array $payload)
    {
        $record = filled($payload['id'] ?? null) ? $class::findOrFail($payload['id']) : new $class;

        return $record->fill(Arr::only($payload['data'], $record->getFillable()));
    }

    protected function post(array $payload): Post
    {
        $post = $this->record(Post::class, $payload);
        $post->published_at ??= now();
        $post->user_id ??= $payload['user_id'];

        return $post;
    }
}
