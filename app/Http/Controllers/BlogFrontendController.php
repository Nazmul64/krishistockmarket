<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BlogFrontendController extends Controller
{
    /**
     * Display public blog listing with search, category, and tag filters.
     */
    public function index(Request $request)
    {
        return $this->renderBlogList($request);
    }

    /**
     * Filter public blogs by category slug.
     */
    public function category(Request $request, string $slug)
    {
        $category = BlogCategory::active()->where('slug', $slug)->firstOrFail();
        return $this->renderBlogList($request, $category, null);
    }

    /**
     * Filter public blogs by tag slug (when user clicks on a tag).
     */
    public function tag(Request $request, string $slug)
    {
        $tag = BlogTag::where('slug', $slug)->firstOrFail();
        return $this->renderBlogList($request, null, $tag);
    }

    /**
     * Display single blog details page.
     */
    public function show(Request $request, string $slug)
    {
        $siteTheme = $request->cookie('ekrishi_theme', 'light');
        $siteLang = $request->cookie('ekrishi_lang', 'en');
        $isBn = ($siteLang === 'bn');

        $blog = Blog::published()
            ->with(['category', 'tagItems', 'author'])
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (ctype_digit($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->firstOrFail();

        $blog->increment('views');

        $categories = BlogCategory::active()
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('status', 1)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $allTags = BlogTag::whereHas('blogs', fn($q) => $q->where('blogs.status', 1))
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('blogs.status', 1)])
            ->orderByDesc('published_blogs_count')
            ->take(25)
            ->get();

        $recentBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->latest()
            ->take(5)
            ->get();

        $relatedBlogs = Blog::published()
            ->with(['category', 'tagItems'])
            ->where('id', '!=', $blog->id)
            ->where(function ($q) use ($blog) {
                $q->where('blog_category_id', $blog->blog_category_id);
                $tagIds = $blog->tagItems->pluck('id')->all();
                if (!empty($tagIds)) {
                    $q->orWhereHas('tagItems', fn($tq) => $tq->whereIn('blog_tags.id', $tagIds));
                }
            })
            ->latest('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.blogs.show', compact(
            'blog',
            'categories',
            'allTags',
            'recentBlogs',
            'relatedBlogs',
            'isBn',
            'siteTheme'
        ));
    }

    /**
     * Shared list renderer for index, category, and tag routes.
     */
    private function renderBlogList(Request $request, ?BlogCategory $activeCategory = null, ?BlogTag $activeTag = null)
    {
        $siteTheme = $request->cookie('ekrishi_theme', 'light');
        $siteLang = $request->cookie('ekrishi_lang', 'en');
        $isBn = ($siteLang === 'bn');

        $query = Blog::published()->with(['category', 'tagItems', 'author']);

        // Category via route or query string
        if (!$activeCategory && $request->filled('category')) {
            $activeCategory = BlogCategory::active()->where('slug', $request->category)->first();
        }
        if ($activeCategory) {
            $query->where('blog_category_id', $activeCategory->id);
        }

        // Tag via route or query string
        if (!$activeTag && $request->filled('tag')) {
            $activeTag = BlogTag::where('slug', $request->tag)->first();
        }
        if ($activeTag) {
            $query->whereHas('tagItems', function ($q) use ($activeTag) {
                $q->where('blog_tags.id', $activeTag->id);
            });
        }

        // Search filter
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        $blogs = $query->orderByDesc('is_featured')
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = BlogCategory::active()
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('status', 1)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $allTags = BlogTag::whereHas('blogs', fn($q) => $q->where('blogs.status', 1))
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('blogs.status', 1)])
            ->orderByDesc('published_blogs_count')
            ->take(30)
            ->get();

        $recentBlogs = Blog::published()
            ->latest('published_at')
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.blogs.index', compact(
            'blogs',
            'categories',
            'allTags',
            'recentBlogs',
            'activeCategory',
            'activeTag',
            'isBn',
            'siteTheme'
        ));
    }
}
