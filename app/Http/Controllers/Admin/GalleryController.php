<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $items = GalleryItem::orderBy('sort_order')->latest()->get();
        return view('admin.gallery.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'max:8192'],
        ]);

        $dir = public_path('uploads/gallery');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('image');
        $name = 'gallery-' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $name);

        GalleryItem::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'sort_order' => $data['sort_order'] ?? 0,
            'image_path' => 'uploads/gallery/' . $name,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery photo uploaded.');
    }

    public function update(Request $request, GalleryItem $gallery)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $gallery->update($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery photo deleted.');
    }
}
