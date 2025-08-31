<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $club = Club::first();
        if (! $club) {
            return;
        }

        $events = [
            [
                'title' => 'Welcome Fair',
                'description' => 'Meet student clubs and sign up.',
                'starts_at' => Carbon::now()->addWeek(),
                'ends_at' => Carbon::now()->addWeek()->addHours(4),
                'location' => 'Main Hall',
                'capacity' => 200,
                'is_published' => true,
            ],
            [
                'title' => 'Robotics Workshop',
                'description' => 'Intro to Arduino and sensors.',
                'starts_at' => Carbon::now()->addWeeks(2)->setTime(18, 0),
                'ends_at' => Carbon::now()->addWeeks(2)->setTime(20, 0),
                'location' => 'Lab 204',
                'capacity' => 30,
                'is_published' => true,
            ],
        ];

        foreach ($events as $e) {
            Event::updateOrCreate(
                ['slug' => Str::slug($e['title'])],
                array_merge($e, [
                    'club_id' => $club->id,
                    'slug' => Str::slug($e['title']),
                ])
            );
        }
    }
}

