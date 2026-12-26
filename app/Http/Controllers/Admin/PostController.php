<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');

        $posts = Post::query()
            ->with('author:id,name')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
            ->when(in_array($category, ['berita', 'pengumuman'], true), fn ($q) => $q->where('category', $category))
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search', 'category', 'status'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['status' => 'published', 'category' => 'berita'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = SlugHelper::unique(Post::class, $validated['title']);
        $validated['author_id'] = $request->user()->id;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['published_at'] = $validated['published_at'] ?: ($validated['status'] === 'published' ? now() : null);

        if ($request->hasFile('image')) {
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'posts');
        }
        unset($validated['image']);

        Post::query()->create($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatePost($request);
        if ($validated['title'] !== $post->title) {
            $validated['slug'] = SlugHelper::unique(Post::class, $validated['title'], $post->id);
        }
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['published_at'] = $validated['published_at'] ?: ($validated['status'] === 'published' ? ($post->published_at ?? now()) : null);

        if ($request->hasFile('image')) {
            MediaStorage::delete($post->image_path);
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'posts');
        }
        unset($validated['image']);

        $post->update($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        MediaStorage::delete($post->image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Publikasi berhasil dihapus.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'category' => ['required', Rule::in(['berita', 'pengumuman'])],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['required', 'string', 'max:400'],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul publikasi wajib diisi.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'body.required' => 'Isi konten wajib diisi.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
