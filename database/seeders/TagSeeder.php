<?php

namespace Database\Seeders;
use App\Models\Tag;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = ['flutter_slimane', 'laravel_slimane', 'nodejs_slimane', 'django_slimane', 'mongo_slimane', 'mysql_slimane', 'react_slimane'];
        foreach ($tags as $tag) {
            Tag::create(['title'=>$tag]);   
        }
    }
}
