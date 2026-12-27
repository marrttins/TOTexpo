<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventVideo;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = EventVideo::orderBy('sort_order')->latest()->get();

        return view('admin.videos.index', compact('videos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['required', 'string', 'max:500'],
            'category' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $youtubeId = EventVideo::extractYoutubeId($validated['youtube_url']);
        if (! $youtubeId) {
            return back()
                ->withInput()
                ->withErrors(['youtube_url' => 'Please enter a valid YouTube video URL (e.g. https://youtu.be/... or https://www.youtube.com/watch?v=...).']);
        }

        EventVideo::create([
            'title' => $validated['title'],
            'youtube_url' => $validated['youtube_url'],
            'youtube_id' => $youtubeId,
            'category' => $validated['category'] ?: 'Previous Program & Event',
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.videos.index')->with('success', 'Event video added successfully.');
    }

    public function destroy(EventVideo $video)
    {
        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Event video deleted successfully.');
    }
}
