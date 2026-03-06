<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'title' => 'Laravel Basics',
            'content' => 'This post explains the basics of Laravel including routes, controllers and views.'
        ]);

        Post::create([
            'title' => 'Understanding Routing',
            'content' => 'Routing in Laravel allows you to define how your application responds to URLs.'
        ]);

        Post::create([
            'title' => 'Blade Templating Engine',
            'content' => 'Blade is Laravel’s powerful templating engine used to create dynamic views.'
        ]);
    }
}