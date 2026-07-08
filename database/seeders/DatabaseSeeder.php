<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Comment;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $posts = Post::factory()->count(50)->create();
        $videos = Video::factory()->count(50)->create();
        $pages = Page::factory()->count(10)->create();
        $tags = Tag::factory()->count(20)->create();

        $posts->each(function ($post) use ($tags) {
            $post->comments()->saveMany(
                Comment::factory()->count(rand(1, 5))->make()
            );

            $post->tags()->attach(
                $tags->random(rand(1, 4))->pluck('id')
            );
        });

        $videos->each(function ($video) use ($tags) {
            $video->comments()->saveMany(
                Comment::factory()->count(rand(1, 3))->make()
            );

            $video->tags()->attach(
                $tags->random(rand(1, 4))->pluck('id')
            );
        });

        $pages->each(function ($page) use ($tags) {
            $page->tags()->attach(
                $tags->random(rand(1, 4))->pluck('id')
            );
        });

        Comment::all()->each(function ($comment) use ($tags) {
            $comment->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')
            );
        });
    }
}
