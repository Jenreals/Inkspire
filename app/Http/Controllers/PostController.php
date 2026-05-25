<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index()
    {
        $featured = Post::with('author')->latest()->first();

        $posts = Post::with('author')
            ->latest()
            ->skip(1)
            ->take(3)
            ->get();

        return Inertia::render('Home', [
            'featured' => $featured,
            'posts' => $posts,
        ]);
    }
}