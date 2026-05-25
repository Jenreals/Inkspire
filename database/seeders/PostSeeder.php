<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $posts = [
            [
                'title'     => 'Why is the Tesla Cybertruck Designed This Way?',
                'excerpt'   => 'An exploration into the truck\'s polarising design and what makes it stand out from the crowd.',
                'body'      => 'Full article content here...',
                'category'  => 'Technology',
                'thumbnail' => 'https://picsum.photos/seed/cybertruck/800/400',
            ],
            [
                'title'     => 'How to Keep Going When You Don\'t Know What\'s Next',
                'excerpt'   => 'The future can be scary, but there are ways to deal with that fear and keep moving forward.',
                'body'      => 'Full article content here...',
                'category'  => 'Lifestyle',
                'thumbnail' => 'https://picsum.photos/seed/lifestyle/800/400',
            ],
            [
                'title'     => '10 Rules of Dashboard Design',
                'excerpt'   => 'Good dashboard design follows simple rules that most developers and designers tend to ignore.',
                'body'      => 'Full article content here...',
                'category'  => 'Arts & Culture',
                'thumbnail' => 'https://picsum.photos/seed/dashboard/800/400',
            ],
            [
                'title'     => 'The Best Street Foods You Must Try in Southeast Asia',
                'excerpt'   => 'From banh mi to pad thai, Southeast Asia offers some of the most exciting street food in the world.',
                'body'      => 'Full article content here...',
                'category'  => 'Food',
                'thumbnail' => 'https://picsum.photos/seed/streetfood/800/400',
            ],
            [
                'title'     => 'A Beginner\'s Guide to Mindful Living',
                'excerpt'   => 'Mindfulness doesn\'t have to be complicated. Here\'s how to start living more intentionally today.',
                'body'      => 'Full article content here...',
                'category'  => 'Health & Wellness',
                'thumbnail' => 'https://picsum.photos/seed/mindful/800/400',
            ],
            [
                'title'     => 'Hidden Gems: Places You Haven\'t Visited Yet',
                'excerpt'   => 'Skip the tourist traps and discover destinations that will genuinely take your breath away.',
                'body'      => 'Full article content here...',
                'category'  => 'Travel',
                'thumbnail' => 'https://picsum.photos/seed/travel/800/400',
            ],
        ];

        foreach ($posts as $post) {
            Post::create([
                'user_id'   => $user->id,
                'title'     => $post['title'],
                'slug'      => Str::slug($post['title']),
                'excerpt'   => $post['excerpt'],
                'body'      => $post['body'],
                'category'  => $post['category'],
                'thumbnail' => $post['thumbnail'],
            ]);
        }
    }
}