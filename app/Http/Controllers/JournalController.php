<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(): View
    {
        return view('journal.index', [
            'posts' => Post::published()->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        return $this->render($post);
    }

    public function render(Post $post): View
    {
        return view('journal.show', [
            'post' => $post,
            'more' => Post::published()->whereKeyNot($post->getKey())->take(3)->get(),
        ]);
    }
}
