<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class AdminBlogCategoryController extends Controller
{
    /**
     * Display a listing of blog categories.
     */
    public function index()
    {
        $categories = BlogCategory::withCount('blogs')
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->paginate(20);

        $totalCategories = BlogCategory::count();
        $activeCategories = BlogCategory::where('status', 1)->count();
        $inactiveCategories = BlogCategory::where('status', 0)->count();

        return view('admin.blog_categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories'
        ));
    }

    /**
     * Store a newly created blog category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|in:0,1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        BlogCategory::create([
            'name' => trim($request->name),
            'slug' => BlogCategory::generateUniqueSlug($request->name),
            'description' => $request->description,
            'status' => $request->has('status') ? (int) $request->status : 1,
            'sort_order' => (int) ($request->sort_order ?? 0),
        ]);

        return redirect()->route('admin.blog_categories.index')
            ->with('success', 'ব্লগ ক্যাটাগরি সফলভাবে যোগ করা হয়েছে! (Blog category created successfully)');
    }

    /**
     * Update an existing blog category.
     */
    public function update(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|in:0,1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $newName = trim($request->name);
        $slug = $category->slug;
        if ($newName !== $category->name) {
            $slug = BlogCategory::generateUniqueSlug($newName, $category->id);
        }

        $category->update([
            'name' => $newName,
            'slug' => $slug,
            'description' => $request->description,
            'status' => $request->has('status') ? (int) $request->status : $category->status,
            'sort_order' => (int) ($request->sort_order ?? $category->sort_order),
        ]);

        return redirect()->route('admin.blog_categories.index')
            ->with('success', 'ব্লগ ক্যাটাগরি সফলভাবে আপডেট করা হয়েছে! (Blog category updated successfully)');
    }

    /**
     * Toggle category active/inactive status.
     */
    public function toggleStatus($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->status = $category->status == 1 ? 0 : 1;
        $category->save();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => $category->status,
                'message' => 'ক্যাটাগরি স্ট্যাটাস পরিবর্তন করা হয়েছে!',
            ]);
        }

        return back()->with('success', 'ক্যাটাগরি স্ট্যাটাস পরিবর্তন করা হয়েছে!');
    }

    /**
     * Remove the specified blog category.
     */
    public function destroy($id)
    {
        $category = BlogCategory::withCount('blogs')->findOrFail($id);

        if ($category->blogs_count > 0) {
            return back()->with('error', "এই ক্যাটাগরিতে {$category->blogs_count}টি ব্লগ রয়েছে। আগে ব্লগগুলোর ক্যাটাগরি পরিবর্তন বা ডিলিট করুন।");
        }

        $category->delete();

        return redirect()->route('admin.blog_categories.index')
            ->with('success', 'ব্লগ ক্যাটাগরি সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
