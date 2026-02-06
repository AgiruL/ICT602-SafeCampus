<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'ali@gmail.com')->first();
        if (! $admin) return;

        News::create([
            'user_id' => $admin->id,
            'title' => 'Welcome to SafeCampus',
            'body' => 'We have launched the SafeCampus admin panel. Stay tuned for updates.',
            'published_at' => now(),
        ]);

        News::create([
            'user_id' => $admin->id,
            'title' => 'Emergency Contacts',
            'body' => 'Remember to save local emergency numbers and check our campus facilities.',
            'published_at' => now()->subDay(),
        ]);
    }
}
