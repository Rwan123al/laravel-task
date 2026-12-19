<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $tags = Tag::all();

        if ($users->isEmpty() || $tags->isEmpty()) {
            return;
        }

        Note::factory()
            ->count(20)
            ->create([
                'user_id' => $users->random()->id,
            ])
            ->each(function ($note) use ($tags) {
                $note->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')->toArray()
                );
            });
    }
}