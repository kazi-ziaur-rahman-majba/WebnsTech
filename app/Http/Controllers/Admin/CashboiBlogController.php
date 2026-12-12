<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashboiBlog;
use App\Models\CashboiBlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CashboiBlogController extends Controller
{
    public function index()
    {
        $blogs = CashboiBlog::with('category')->latest()->get();
        $categories = CashboiBlogCategory::orderBy('name')->get();

        return view('admin.cashboi.blog.index', compact('blogs', 'categories'));
    }

    public function create()
    {
        $categories = CashboiBlogCategory::where('status', 'active')->orderBy('name')->get();

        return view('admin.cashboi.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:cashboi_blog_categories,id',
            'author' => 'nullable|string|max:120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'alt' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'reading_minutes' => 'nullable|integer|min:1|max:120',
            'status' => 'required|in:Publish,Draft',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $slugSource = !empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $slug = $this->generateUniqueSlug($slugSource);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

        CashboiBlog::create([
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $slug,
            'author' => $validated['author'] ?: 'CashBoi Team',
            'image' => $imagePath,
            'alt' => $validated['alt'] ?: $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'reading_minutes' => $validated['reading_minutes'] ?? 3,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'Publish' ? now() : null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
        ]);

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'CashBoi blog post created successfully.');
    }

    public function edit($id)
    {
        $blog = CashboiBlog::findOrFail($id);
        $categories = CashboiBlogCategory::orderBy('name')->get();

        return view('admin.cashboi.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $blog = CashboiBlog::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:cashboi_blog_categories,id',
            'author' => 'nullable|string|max:120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'alt' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'reading_minutes' => 'nullable|integer|min:1|max:120',
            'status' => 'required|in:Publish,Draft',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $slugSource = !empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $slug = $this->generateUniqueSlug($slugSource, $blog->id);

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            $this->deleteImageFile($blog->image);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $blog->update([
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $slug,
            'author' => $validated['author'] ?: 'CashBoi Team',
            'image' => $imagePath,
            'alt' => $validated['alt'] ?: $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'reading_minutes' => $validated['reading_minutes'] ?? 3,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'Publish' ? ($blog->published_at ?? now()) : $blog->published_at,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
        ]);

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'CashBoi blog post updated successfully.');
    }

    public function destroy($id)
    {
        $blog = CashboiBlog::findOrFail($id);
        $this->deleteImageFile($blog->image);
        $blog->delete();

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'CashBoi blog post deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $blog = CashboiBlog::findOrFail($id);
        $blog->status = $blog->status === 'Publish' ? 'Draft' : 'Publish';
        if ($blog->status === 'Publish' && !$blog->published_at) {
            $blog->published_at = now();
        }
        $blog->save();

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'Blog status updated.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'status' => 'nullable|in:active,inactive',
        ]);

        $slug = Str::slug($validated['name']);
        if (empty($slug)) {
            $slug = 'cat-' . time();
        }
        $baseSlug = $slug;
        $counter = 1;
        while (CashboiBlogCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        CashboiBlogCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = CashboiBlogCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'status' => 'required|in:active,inactive',
        ]);

        $category->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory($id)
    {
        $category = CashboiBlogCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.cashboi.blog.index')->with('success', 'Category deleted successfully.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        if (empty($slug)) {
            $slug = 'post-' . time();
        }

        $baseSlug = $slug;
        $counter = 1;
        while (
            CashboiBlog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/cashboi/blogs');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/cashboi/blogs/' . $filename;
    }

    private function deleteImageFile(?string $path): void
    {
        if (!$path) {
            return;
        }
        $fullPath = public_path(ltrim($path, '/'));
        if (file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
