<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // جلب كل المستخدمين الموجودين
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found, skipping posts seeding.');
            return;
        }

        // بيانات Posts كمصفوفة (Placeholder)
        $posts = [
            [
                'title' => 'Welcome to Laravel',
                'content' => 'This is the first post content.',
                'priority' => 'medium'
            ],
            [
                'title' => 'How to use Seeders',
                'content' => 'Seeder lets you populate your database quickly.',
                'priority' => 'low'
            ],
            [
                'title' => 'Understanding PHP',
                'content' => 'PHP is a widely-used scripting language for web development.',
                'priority' => 'medium'
            ],
            [
                'title' => 'Laravel Tips',
                'content' => 'Use Eloquent ORM for simple database interactions.',
                'priority' => 'high'
            ],
        ];

        // إضافة user_id لكل Post واستخدام updateOrCreate لتجنب التكرار
        foreach ($posts as $post) {
            Post::updateOrCreate(
                [
                    'title' => $post['title'], // تحقق من عدم تكرار العنوان
                ],
                [
                    'content' => $post['content'],
                    'user_id' => $users->random()->id, // تعيين مستخدم عشوائي
                    'priority' => $post['priority'],
                ]
            );
        }
    }
}
