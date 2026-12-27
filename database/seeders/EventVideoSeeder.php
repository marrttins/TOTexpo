<?php

namespace Database\Seeders;

use App\Models\EventVideo;
use Illuminate\Database\Seeder;

class EventVideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Titans of Tech Conference & Expo Highlights I',
                'youtube_url' => 'https://youtu.be/j8vnhJpYDs0',
                'youtube_id' => 'j8vnhJpYDs0',
                'category' => 'Previous Program & Event',
                'sort_order' => 1,
            ],
            [
                'title' => 'Titans of Tech Conference & Expo Highlights II',
                'youtube_url' => 'https://youtu.be/ywaNOXeKuyE',
                'youtube_id' => 'ywaNOXeKuyE',
                'category' => 'Previous Program & Event',
                'sort_order' => 2,
            ],
            [
                'title' => 'Titans of Tech Africa Awards & Gala Highlights',
                'youtube_url' => 'https://youtu.be/UTjHhIazcwA',
                'youtube_id' => 'UTjHhIazcwA',
                'category' => 'Previous Program & Event',
                'sort_order' => 3,
            ],
            [
                'title' => 'Titans of Tech Executive Forum & Tech Expo Recap',
                'youtube_url' => 'https://youtu.be/hh_taMnBVmI',
                'youtube_id' => 'hh_taMnBVmI',
                'category' => 'Previous Program & Event',
                'sort_order' => 4,
            ],
        ];

        foreach ($videos as $video) {
            EventVideo::updateOrCreate(
                ['youtube_id' => $video['youtube_id']],
                $video
            );
        }
    }
}
