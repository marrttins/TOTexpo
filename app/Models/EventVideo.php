<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventVideo extends Model
{
    protected $fillable = [
        'title',
        'youtube_url',
        'youtube_id',
        'category',
        'sort_order',
    ];

    /**
     * Extract a YouTube 11-character video ID from standard, short, embed, or shorts URLs.
     */
    public static function extractYoutubeId(string $url): ?string
    {
        $url = trim($url);

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts)/|.*[?&]v=)|youtu\.be/)([a-zA-Z0-9_-]{11})%i';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
