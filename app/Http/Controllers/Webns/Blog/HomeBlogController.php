<?php

namespace App\Http\Controllers\Webns\Blog;

use App\Http\Controllers\Controller;
use App\Models\Admin\Blog\Blog;
use App\Models\Admin\Blog\Category;
use Illuminate\Http\Request;

class HomeBlogController extends Controller
{
    public function blog(Request $request)
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:255'],
            'q' => ['nullable', 'string', 'max:150'],
        ]);
        $category = $filters['category'] ?? null;
        $search = trim($filters['q'] ?? '');
        $publishedBlogs = Blog::with('category:id,name,category_slug,status')
            ->select(['id', 'category_id', 'title', 'slug', 'short_description', 'image', 'alt', 'created_at'])
            ->where('status', 'Publish')
            ->whereHas('category', fn ($query) => $query->where('status', 'active')
                ->when($category !== null, fn ($query) => $query->where('category_slug', $category)))
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%")))
            ->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('webns.pages.blog.index', [
            'publishedBlogs' => $publishedBlogs,
            'activeCategories' => Category::where('status', 'active')->get(),
            'selectedCategory' => $category,
            'search' => $search,
        ]);
    }

    public function blogSingle(string $slug_title)
    {
        $blog = Blog::with(['tags', 'category'])->where('status', 'Publish')
            ->where('slug', $slug_title)->firstOrFail();
        $sidebarBlogs = Blog::with('category')->where('status', 'Publish')
            ->whereKeyNot($blog->id)->latest()->orderByDesc('id')->limit(6)
            ->get(['id', 'slug', 'title', 'image', 'alt', 'created_at', 'category_id']);
        $shareButtons = \Share::page(url()->current())
            ->facebook()->whatsapp()->twitter()->pinterest()->linkedin();

        return view('webns.pages.blog.detail', compact('blog', 'sidebarBlogs', 'shareButtons'));
    }
}
