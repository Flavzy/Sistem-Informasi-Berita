<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin User',
            'email' => 'admin@portal.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $authorId = DB::table('users')->insertGetId([
            'name' => 'Jane Doe',
            'email' => 'jane@portal.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Authors
        $adminAuthorId = DB::table('authors')->insertGetId([
            'user_id' => $adminId,
            'name' => 'Admin User',
            'slug' => 'admin-user',
            'email' => 'admin@portal.test',
            'bio' => 'Chief Editor at Portal Berita CMS.',
            'position' => 'Chief Editor',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $janeAuthorId = DB::table('authors')->insertGetId([
            'user_id' => $authorId,
            'name' => 'Jane Doe',
            'slug' => 'jane-doe',
            'email' => 'jane@portal.test',
            'bio' => 'Senior Tech Reporter.',
            'position' => 'Senior Reporter',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Categories
        $techId = DB::table('categories')->insertGetId([
            'name' => 'Technology',
            'slug' => 'technology',
            'description' => 'Latest tech news',
            'icon' => '💻',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $healthId = DB::table('categories')->insertGetId([
            'name' => 'Health',
            'slug' => 'health',
            'description' => 'Health and wellness',
            'icon' => '❤️',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Tags
        $tagAiId = DB::table('tags')->insertGetId(['name' => 'AI', 'slug' => 'ai', 'created_at' => now(), 'updated_at' => now()]);
        $tagWebId = DB::table('tags')->insertGetId(['name' => 'Web Dev', 'slug' => 'web-dev', 'created_at' => now(), 'updated_at' => now()]);

        // Articles
        $article1Id = DB::table('articles')->insertGetId([
            'title' => 'The Future of AI in Web Development',
            'slug' => Str::slug('The Future of AI in Web Development'),
            'excerpt' => 'AI is revolutionizing how we build websites.',
            'content' => '<p>Artificial Intelligence is changing the landscape of web development. From automated code generation to intelligent design tools, the future is here.</p><p>Developers must adapt to these new technologies to stay relevant in the fast-paced tech industry.</p>',
            'status' => 'published',
            'author_id' => $janeAuthorId,
            'category_id' => $techId,
            'published_at' => now(),
            'is_featured' => true,
            'views' => 150,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $article2Id = DB::table('articles')->insertGetId([
            'title' => 'Healthy Habits for Programmers',
            'slug' => Str::slug('Healthy Habits for Programmers'),
            'excerpt' => 'How to stay healthy while coding all day.',
            'content' => '<p>Sitting at a desk all day can take a toll on your health. Here are some tips to stay healthy:</p><ul><li>Take frequent breaks.</li><li>Drink plenty of water.</li><li>Use an ergonomic chair.</li></ul>',
            'status' => 'published',
            'author_id' => $adminAuthorId,
            'category_id' => $healthId,
            'published_at' => now()->subDays(2),
            'views' => 75,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Article_Tag
        DB::table('article_tag')->insert([
            ['article_id' => $article1Id, 'tag_id' => $tagAiId],
            ['article_id' => $article1Id, 'tag_id' => $tagWebId],
        ]);

        // Comments
        DB::table('comments')->insert([
            'article_id' => $article1Id,
            'name' => 'John Reader',
            'email' => 'john@example.com',
            'content' => 'Great article! AI is definitely the future.',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Advertisements
        DB::table('advertisements')->insert([
            'title' => 'Web Hosting Banner',
            'position' => 'sidebar',
            'is_active' => true,
            'image' => 'https://via.placeholder.com/300x250.png?text=Ad+Banner',
            'url' => '#',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
