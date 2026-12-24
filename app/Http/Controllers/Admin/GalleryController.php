<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    public function index()
    {
        $items = GalleryItem::with('galleryCategory')->orderBy('sort_order')->latest()->get();
        $categories = GalleryCategory::withCount('items')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.gallery.index', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'gallery_category_id' => ['required', 'exists:gallery_categories,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $category = GalleryCategory::findOrFail($data['gallery_category_id']);

        $dir = public_path('uploads/gallery');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('image');
        $name = 'gallery-' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $name);

        GalleryItem::create([
            'gallery_category_id' => $category->id,
            'title' => $data['title'],
            'category' => $category->title,
            'sort_order' => $data['sort_order'] ?? 0,
            'image_path' => 'uploads/gallery/' . $name,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery photo uploaded.');
    }

    public function update(Request $request, GalleryItem $gallery)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'gallery_category_id' => ['required', 'exists:gallery_categories,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $category = GalleryCategory::findOrFail($data['gallery_category_id']);

        $gallery->update([
            'title' => $data['title'],
            'gallery_category_id' => $category->id,
            'category' => $category->title,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery)
    {
        if (str_starts_with($gallery->image_path, 'uploads/gallery/')) {
            $path = public_path($gallery->image_path);
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery photo deleted.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($data['title']);
        if (GalleryCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        GalleryCategory::create([
            'title' => $data['title'],
            'slug' => $slug,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery category created.');
    }

    public function updateCategory(Request $request, GalleryCategory $category)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $newSlug = Str::slug($data['title']);
        $slugExists = GalleryCategory::where('slug', $newSlug)->where('id', '!=', $category->id)->exists();

        $category->update([
            'title' => $data['title'],
            'slug' => $slugExists ? $newSlug . '-' . $category->id : $newSlug,
            'sort_order' => $data['sort_order'] ?? $category->sort_order,
        ]);

        GalleryItem::where('gallery_category_id', $category->id)->update(['category' => $category->title]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery category updated.');
    }

    public function destroyCategory(GalleryCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery category deleted.');
    }
}
