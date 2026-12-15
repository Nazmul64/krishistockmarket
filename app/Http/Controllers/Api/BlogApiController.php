<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BlogApiController extends Controller
{
    /**
     * GET /api/blogs
     * Supports ?category={slug}, ?tag={slug}, ?q={search}, ?per_page={int}
     */
    public function index(Request $request)
    {
        $query = Blog::published()->with(['category', 'tagItems', 'author']);

        $activeCategory = null;
        if ($request->filled('category')) {
            $catParam = trim($request->category);
            $activeCategory = BlogCategory::active()
                ->where('slug', $catParam)
                ->orWhere('id', ctype_digit($catParam) ? (int) $catParam : 0)
                ->first();
            if ($activeCategory) {
                $query->where('blog_category_id', $activeCategory->id);
            }
        }

        $activeTag = null;
        if ($request->filled('tag')) {
            $tagParam = trim($request->tag);
            $activeTag = BlogTag::where('slug', $tagParam)
                ->orWhere('name', $tagParam)
                ->first();
            if ($activeTag) {
                $query->whereHas('tagItems', function ($q) use ($activeTag) {
                    $q->where('blog_tags.id', $activeTag->id);
                });
            }
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        $perPage = min(50, max(1, (int) $request->input('per_page', 12)));
        $paginator = $query->orderByDesc('is_featured')
            ->latest('published_at')
            ->latest()
            ->paginate($perPage);

        $categories = BlogCategory::active()
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('status', 1)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'blogs_count' => $c->published_blogs_count,
            ]);

        $tags = BlogTag::whereHas('blogs', fn($q) => $q->where('blogs.status', 1))
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('blogs.status', 1)])
            ->orderByDesc('published_blogs_count')
            ->take(30)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'slug' => $t->slug,
                'blogs_count' => $t->published_blogs_count,
            ]);

        return response()->json([
            'success' => true,
            'blogs' => collect($paginator->items())->map(fn($b) => $this->formatBlog($b))->values(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'categories' => $categories,
            'tags' => $tags,
            'active_category' => $activeCategory ? [
                'id' => $activeCategory->id,
                'name' => $activeCategory->name,
                'slug' => $activeCategory->slug,
            ] : null,
            'active_tag' => $activeTag ? [
                'id' => $activeTag->id,
                'name' => $activeTag->name,
                'slug' => $activeTag->slug,
            ] : null,
        ]);
    }

    /**
     * GET /api/blogs/categories
     */
    public function categories()
    {
        $categories = BlogCategory::active()
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('status', 1)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'blogs_count' => $c->published_blogs_count,
            ]);

        return response()->json([
            'success' => true,
            'categories' => $categories,
        ]);
    }

    /**
     * GET /api/blogs/tags
     */
    public function tags()
    {
        $tags = BlogTag::whereHas('blogs', fn($q) => $q->where('blogs.status', 1))
            ->withCount(['blogs as published_blogs_count' => fn($q) => $q->where('blogs.status', 1)])
            ->orderByDesc('published_blogs_count')
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'slug' => $t->slug,
                'blogs_count' => $t->published_blogs_count,
            ]);

        return response()->json([
            'success' => true,
            'tags' => $tags,
        ]);
    }

    /**
     * GET /api/blogs/{slug}
     */
    public function show(string $slug)
    {
        $blog = Blog::published()
            ->with(['category', 'tagItems', 'author'])
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (ctype_digit($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->first();

        if (!$blog) {
            return response()->json([
                'success' => false,
                'message' => 'ব্লগটি পাওয়া যায়নি।',
            ], 404);
        }

        $blog->increment('views');

        $related = Blog::published()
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
            ->take(4)
            ->get()
            ->map(fn($b) => $this->formatBlog($b))
            ->values();

        return response()->json([
            'success' => true,
            'blog' => $this->formatBlog($blog, true),
            'related_blogs' => $related,
        ]);
    }

    private function formatBlog(Blog $blog, bool $includeFullDescription = false): array
    {
        return [
            'id' => $blog->id,
            'title' => $blog->title,
            'slug' => $blog->slug,
            'image' => $blog->image_url,
            'short_description' => $blog->short_description,
            'description' => $includeFullDescription ? $blog->description : \Illuminate\Support\Str::limit(strip_tags($blog->short_description ?: $blog->description), 140),
            'views' => (int) $blog->views,
            'is_featured' => (bool) $blog->is_featured,
            'published_at' => ($blog->published_at ?? $blog->created_at)?->format('d M, Y'),
            'author_name' => $blog->author?->name ?? 'E-Krishi Sheba',
            'category' => $blog->category ? [
                'id' => $blog->category->id,
                'name' => $blog->category->name,
                'slug' => $blog->category->slug,
            ] : null,
            'tags' => $blog->tagItems->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'slug' => $t->slug,
            ])->values(),
        ];
    }
}
