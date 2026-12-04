<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->latest('published_at')->paginate(9);

        return view('public.blog.index', compact('posts'));
    }

    public function show(BlogPost $post)
    {
        abort_unless($post->status === 'published' && $post->published_at?->isPast(), 404);

        $related = BlogPost::published()->whereKeyNot($post->id)->latest('published_at')->limit(3)->get();

        return view('public.blog.show', compact('post', 'related'));
    }
}
