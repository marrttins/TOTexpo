<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::orderBy('sort_order')->get();
        return view('admin.speakers.index', compact('speakers'));
    }

    public function create()
    {
        return view('admin.speakers.form', ['speaker' => new Speaker()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image_path'] = $this->handleUpload($request) ?? 'images/speakers/speaker-1.jpeg';

        Speaker::create($data);
        return redirect()->route('admin.speakers.index')->with('success', 'Speaker added successfully.');
    }

    public function edit(Speaker $speaker)
    {
        return view('admin.speakers.form', compact('speaker'));
    }

    public function update(Request $request, Speaker $speaker)
    {
        $data = $this->validated($request, false);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($uploaded = $this->handleUpload($request)) {
            $data['image_path'] = $uploaded;
        }

        $speaker->update($data);
        return redirect()->route('admin.speakers.index')->with('success', 'Speaker updated successfully.');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();
        return redirect()->route('admin.speakers.index')->with('success', 'Speaker deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:keynote,speaker,panelist,guest'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function handleUpload(Request $request): ?string
    {
        if (! $request->hasFile('image') || ! $request->file('image')->isValid()) {
            return null;
        }
        $dir = public_path('uploads/speakers');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('image');
        $name = 'speaker-' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $name);
        return 'uploads/speakers/' . $name;
    }
}
