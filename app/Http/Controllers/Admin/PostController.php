<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['author', 'category']);

        if ($request->filled('search')) {
            $query->whereHas('translations', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(20)->withQueryString();
        $categories = Category::all();
        
        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = Category::all();
        $tags = Tag::all();
        $authors = User::all();
        $defaultType = $request->query('type', 'article');
        $selectablePosts = Post::where('status', 'published')->latest('published_at')->take(50)->get(['id', 'slug']);
        return view('admin.posts.create', compact('categories', 'tags', 'authors', 'defaultType', 'selectablePosts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title.en' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
            'content.en' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:users,id',
            'status' => 'required|in:draft,published,scheduled',
            'type' => 'required|in:article,news,magazine',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:255',
            'robots' => ['nullable', Rule::in(['index,follow', 'noindex,follow', 'noindex,nofollow'])],
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|url|max:255',
            'twitter_card' => ['nullable', Rule::in(['summary', 'summary_large_image'])],
            'focus_keyword' => 'nullable|string|max:255',
        ]);

        $post = Post::create([
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
            'slug' => $request->slug,
            'status' => $request->status,
            'type' => $request->type,
            'published_at' => $request->published_at ?? now(),
            'reading_time' => Post::calculateReadingTime($request->input('content.en')),
            'is_sponsored' => $request->has('is_sponsored'),
            'is_trending' => $request->has('is_trending'),
            'is_featured' => $request->has('is_featured'),
        ]);

        // Translations
        foreach ($request->input('title') as $locale => $title) {
            $post->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'excerpt' => $request->input("excerpt.$locale"),
                'content' => $request->input("content.$locale"),
            ]);
        }

        // Tags
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        // Media
        if ($request->hasFile('featured_image')) {
            $post->addMediaFromRequest('featured_image')
                ->withCustomProperties(['alt' => $request->featured_image_alt])
                ->toMediaCollection('featured_image');
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $post->addMedia($file)->toMediaCollection('gallery');
            }
        }

        // SEO Meta — save provided fields + auto-generate canonical if missing
        $rawSeo = $request->only(['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'og_title', 'og_description', 'og_image', 'twitter_card', 'robots', 'focus_keyword']);
        $seoFields = [];
        foreach ($rawSeo as $key => $val) {
            if (is_string($val)) {
                $trimmed = trim($val);
                $seoFields[$key] = ($trimmed !== '') ? $trimmed : null;
            } else {
                $seoFields[$key] = $val;
            }
        }
        if (empty($seoFields['canonical_url'])) {
            $seoFields['canonical_url'] = app(\App\Services\SeoService::class)->articleCanonical($post->slug);
        }
        if (empty($seoFields['robots'])) {
            $seoFields['robots'] = 'index,follow';
        }
        $internalPosts = array_filter(array_map('intval', (array) $request->input('internal_link_posts', [])));
        $internalSections = array_filter(array_map('intval', (array) $request->input('internal_link_sections', [])));
        $seoFields['internal_links'] = [
            'posts'    => array_values($internalPosts),
            'sections' => array_values($internalSections),
        ];

        $post->seoMeta()->updateOrCreate(
            ['seoable_id' => $post->id, 'seoable_type' => Post::class],
            $seoFields
        );

        return redirect()->route('admin.posts.index')->with('success', 'Article created successfully.');
    }

    public function edit(Post $post)
    {
        $post->load(['translations', 'tags', 'seoMeta']);
        $categories = Category::all();
        $tags = Tag::all();
        $authors = User::all();
        $defaultType = $post->type;
        $selectablePosts = Post::where('id', '!=', $post->id)->where('status', 'published')->latest('published_at')->take(50)->get(['id', 'slug']);
        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'authors', 'defaultType', 'selectablePosts'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title.en' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug,' . $post->id,
            'content.en' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:users,id',
            'status' => 'required|in:draft,published,scheduled',
            'type' => 'required|in:article,news,magazine',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:255',
            'robots' => ['nullable', Rule::in(['index,follow', 'noindex,follow', 'noindex,nofollow'])],
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|url|max:255',
            'twitter_card' => ['nullable', Rule::in(['summary', 'summary_large_image'])],
            'focus_keyword' => 'nullable|string|max:255',
        ]);

        $post->update([
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
            'slug' => $request->slug,
            'status' => $request->status,
            'type' => $request->type,
            'published_at' => $request->published_at,
            'reading_time' => Post::calculateReadingTime($request->input('content.en')),
            'is_sponsored' => $request->has('is_sponsored'),
            'is_trending' => $request->has('is_trending'),
            'is_featured' => $request->has('is_featured'),
        ]);

        // Translations
        foreach ($request->input('title') as $locale => $title) {
            $post->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $title,
                    'excerpt' => $request->input("excerpt.$locale"),
                    'content' => $request->input("content.$locale"),
                ]
            );
        }

        // Tags
        $post->tags()->sync($request->tags ?? []);

        // Media
        if ($request->hasFile('featured_image')) {
            $post->clearMediaCollection('featured_image');
            $post->addMediaFromRequest('featured_image')
                ->withCustomProperties(['alt' => $request->featured_image_alt])
                ->toMediaCollection('featured_image');
        }

        // SEO Meta — save provided fields + auto-generate canonical if missing
        $rawSeo = $request->only(['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'og_title', 'og_description', 'og_image', 'twitter_card', 'robots', 'focus_keyword']);
        $seoFields = [];
        foreach ($rawSeo as $key => $val) {
            if (is_string($val)) {
                $trimmed = trim($val);
                $seoFields[$key] = ($trimmed !== '') ? $trimmed : null;
            } else {
                $seoFields[$key] = $val;
            }
        }
        if (empty($seoFields['canonical_url'])) {
            $seoFields['canonical_url'] = app(\App\Services\SeoService::class)->articleCanonical($post->slug);
        }
        if (empty($seoFields['robots'])) {
            $seoFields['robots'] = 'index,follow';
        }
        $internalPosts = array_filter(array_map('intval', (array) $request->input('internal_link_posts', [])));
        $internalSections = array_filter(array_map('intval', (array) $request->input('internal_link_sections', [])));
        $seoFields['internal_links'] = [
            'posts'    => array_values($internalPosts),
            'sections' => array_values($internalSections),
        ];

        $post->seoMeta()->updateOrCreate(
            ['seoable_id' => $post->id, 'seoable_type' => Post::class],
            $seoFields
        );

        return redirect()->route('admin.posts.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Article deleted successfully.');
    }
}
