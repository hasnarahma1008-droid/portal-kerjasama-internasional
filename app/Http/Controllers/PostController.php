<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function news(Request $request): View
    {
        return $this->listing($request, 'berita');
    }

    public function announcements(Request $request): View
    {
        return $this->listing($request, 'pengumuman');
    }

    public function showNews(string $slug): View
    {
        return $this->detail($slug, 'berita');
    }

    public function showAnnouncement(string $slug): View
    {
        return $this->detail($slug, 'pengumuman');
    }

    private function listing(Request $request, string $category): View
    {
        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->published()
            ->category($category)
            ->with('author:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like);
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.posts.index', compact('posts', 'category', 'search'));
    }

    private function detail(string $slug, string $category): View
    {
        $post = Post::query()
            ->published()
            ->category($category)
            ->with('author:id,name')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->category($category)
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.posts.show', compact('post', 'category', 'related'));
    }
}
