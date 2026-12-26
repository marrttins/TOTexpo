<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TotEvent;
use App\Models\TotEventImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        $events = TotEvent::orderBy('sort_order')->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.form', ['event' => new TotEvent()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['accent_color'] = $data['accent_color'] ?? '#F97316';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['image_path'] = $this->handleUpload($request) ?? 'images/gallery/event-01.jpg';

        $event = TotEvent::create($data);
        $this->handleGalleryUploads($request, $event);

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(TotEvent $event)
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, TotEvent $event)
    {
        $data = $this->validated($request, $event->id);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['accent_color'] = $data['accent_color'] ?? $event->accent_color ?? '#F97316';
        $data['sort_order'] = $data['sort_order'] ?? $event->sort_order ?? 0;

        if ($uploaded = $this->handleUpload($request)) {
            $data['image_path'] = $uploaded;
        }

        $event->update($data);
        $this->handleGalleryUploads($request, $event);

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    public function destroyGalleryImage(TotEvent $event, TotEventImage $image)
    {
        if ($image->tot_event_id !== $event->id) {
            abort(404);
        }
        if (str_starts_with($image->image_path, 'uploads/events/')) {
            $path = public_path($image->image_path);
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $image->delete();

        return redirect()->route('admin.events.edit', $event)->with('success', 'Gallery image removed.');
    }

    public function destroy(TotEvent $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('tot_events', 'slug')->ignore($ignoreId)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'date_label' => ['required', 'string', 'max:100'],
            'time_label' => ['nullable', 'string', 'max:100'],
            'venue' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:10000'],
            'highlights' => ['nullable', 'string', 'max:5000'],
            'value_proposition' => ['nullable', 'string', 'max:5000'],
            'external_url' => ['nullable', 'string', 'max:255'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);
    }

    private function handleGalleryUploads(Request $request, TotEvent $event): void
    {
        if (! $request->hasFile('gallery_images')) {
            return;
        }
        $dir = public_path('uploads/events');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $order = (int) $event->galleryImages()->max('sort_order');
        foreach ($request->file('gallery_images') as $file) {
            if ($file && $file->isValid()) {
                $name = 'event-gallery-' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
                $file->move($dir, $name);
                $event->galleryImages()->create([
                    'image_path' => 'uploads/events/' . $name,
                    'sort_order' => ++$order,
                ]);
            }
        }
    }

    private function handleUpload(Request $request): ?string
    {
        if (! $request->hasFile('image') || ! $request->file('image')->isValid()) {
            return null;
        }
        $dir = public_path('uploads/events');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('image');
        $name = 'event-' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $name);
        return 'uploads/events/' . $name;
    }
}
