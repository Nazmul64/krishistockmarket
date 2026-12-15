<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class AdminBlogController extends Controller
{
    /**
     * Display a listing of blogs in Admin Panel.
     */
    public function index(Request $request)
    {
        $query = Blog::with(['category', 'tagItems', 'author']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('blog_category_id', $request->category_id);
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int) $request->status);
        }

        $blogs = $query->latest()->paginate(15)->withQueryString();
        $categories = BlogCategory::orderBy('name')->get();

        $totalBlogs = Blog::count();
        $publishedBlogs = Blog::where('status', 1)->count();
        $draftBlogs = Blog::where('status', 0)->count();
        $totalCategories = BlogCategory::count();

        return view('admin.blogs.index', compact(
            'blogs',
            'categories',
            'totalBlogs',
            'publishedBlogs',
            'draftBlogs',
            'totalCategories'
        ));
    }

    /**
     * Show the form for creating a new blog post.
     */
    public function create()
    {
        $categories = BlogCategory::active()->orderBy('sort_order')->orderBy('name')->get();
        $existingTags = BlogTag::orderBy('name')->pluck('name');

        return view('admin.blogs.create', compact('categories', 'existingTags'));
    }

    /**
     * Store a newly created blog post in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'blog_category_id' => 'required|exists:blog_categories,id',
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string',
            'tags' => 'nullable|string|max:500',
            'status' => 'nullable|in:0,1',
            'is_featured' => 'nullable',
        ], [
            'blog_category_id.required' => 'অনুগ্রহ করে একটি ব্লগ ক্যাটাগরি নির্বাচন করুন।',
            'title.required' => 'ব্লগের টাইটেল দেওয়া আবশ্যক।',
            'image.required' => 'ব্লগের একটি পিকচার আপলোড করুন।',
            'description.required' => 'ব্লগের বিস্তারিত ডেসক্রিপশন লিখুন।',
        ]);

        $imageName = $this->uploadBlogImage($request->file('image'));

        $status = $request->has('status') ? (int) $request->status : 1;

        $blog = Blog::create([
            'blog_category_id' => $request->blog_category_id,
            'user_id' => Auth::id(),
            'title' => trim($request->title),
            'slug' => Blog::generateUniqueSlug($request->title),
            'image' => $imageName,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'tags' => $this->normalizeTagsString($request->tags),
            'status' => $status,
            'is_featured' => $request->has('is_featured'),
            'published_at' => $status === 1 ? now() : null,
        ]);

        $blog->syncTagsFromString($blog->tags);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'নতুন ব্লগ সফলভাবে যোগ করা হয়েছে! (Blog created successfully)');
    }

    /**
     * Show the form for editing the specified blog post.
     */
    public function edit($id)
    {
        $blog = Blog::with('tagItems')->findOrFail($id);
        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();
        $existingTags = BlogTag::orderBy('name')->pluck('name');

        return view('admin.blogs.edit', compact('blog', 'categories', 'existingTags'));
    }

    /**
     * Update the specified blog post in storage.
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'blog_category_id' => 'required|exists:blog_categories,id',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string',
            'tags' => 'nullable|string|max:500',
            'status' => 'nullable|in:0,1',
            'is_featured' => 'nullable',
        ]);

        $imageName = $blog->image;
        if ($request->hasFile('image')) {
            $this->deleteBlogImage($blog->image);
            $imageName = $this->uploadBlogImage($request->file('image'));
        }

        $newTitle = trim($request->title);
        $slug = $blog->slug;
        if ($newTitle !== $blog->title) {
            $slug = Blog::generateUniqueSlug($newTitle, $blog->id);
        }

        $status = $request->has('status') ? (int) $request->status : $blog->status;

        $blog->update([
            'blog_category_id' => $request->blog_category_id,
            'title' => $newTitle,
            'slug' => $slug,
            'image' => $imageName,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'tags' => $this->normalizeTagsString($request->tags),
            'status' => $status,
            'is_featured' => $request->has('is_featured'),
            'published_at' => ($status === 1 && !$blog->published_at) ? now() : $blog->published_at,
        ]);

        $blog->syncTagsFromString($blog->tags);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'ব্লগ সফলভাবে আপডেট করা হয়েছে! (Blog updated successfully)');
    }

    /**
     * Toggle publish/draft status of a blog post.
     */
    public function toggleStatus($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = $blog->status == 1 ? 0 : 1;
        if ($blog->status == 1 && !$blog->published_at) {
            $blog->published_at = now();
        }
        $blog->save();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => $blog->status,
                'message' => 'ব্লগের স্ট্যাটাস পরিবর্তন করা হয়েছে!',
            ]);
        }

        return back()->with('success', 'ব্লগের স্ট্যাটাস পরিবর্তন করা হয়েছে!');
    }

    /**
     * Remove the specified blog post from storage.
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $this->deleteBlogImage($blog->image);
        $blog->tagItems()->detach();
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'ব্লগ সফলভাবে মুছে ফেলা হয়েছে!');
    }

    /**
     * Upload blog cover image to public/upload/blogs/.
     */
    private function uploadBlogImage($file): string
    {
        $uploadPath = public_path('upload/blogs');
        if (!File::isDirectory($uploadPath)) {
            File::makeDirectory($uploadPath, 0777, true, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = 'blog_' . time() . '_' . Str::random(8) . '.' . $ext;

        try {
            $img = Image::make($file->getRealPath());
            $img->orientate();
            $img->save($uploadPath . '/' . $filename, 88);
        } catch (\Throwable $e) {
            $file->move($uploadPath, $filename);
        }

        return $filename;
    }

    /**
     * Delete existing blog cover image from disk.
     */
    private function deleteBlogImage(?string $image): void
    {
        if (!$image) {
            return;
        }
        $filePath = public_path('upload/blogs/' . $image);
        if (File::exists($filePath)) {
            @unlink($filePath);
        }
    }

    /**
     * Clean comma-separated tags string.
     */
    private function normalizeTagsString(?string $rawTags): ?string
    {
        if (!$rawTags || trim($rawTags) === '') {
            return null;
        }

        $clean = collect(explode(',', $rawTags))
            ->map(fn($t) => trim($t))
            ->filter(fn($t) => $t !== '')
            ->unique(fn($t) => mb_strtolower($t, 'UTF-8'))
            ->implode(', ');

        return $clean !== '' ? $clean : null;
    }
}
