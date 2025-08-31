<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            ['name' => 'Robotics Club', 'description' => 'Robotics, IoT, and AI projects', 'contact_email' => 'robotics@example.test'],
            ['name' => 'Gaming Society', 'description' => 'LAN parties, tournaments, and game dev', 'contact_email' => 'gaming@example.test'],
        ];

        foreach ($clubs as $c) {
            Club::updateOrCreate(
                ['slug' => Str::slug($c['name'])],
                array_merge($c, ['slug' => Str::slug($c['name'])])
            );
        }
    }
}

