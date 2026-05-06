<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->latest('published_at')->get()
            ->map(fn($p) => $this->toArray($p))
            ->toArray();

        $categories = ['All', 'Everest', 'K2', 'Kilimanjaro', 'Training', 'Gear', 'Foundation'];
        $popularPosts = array_slice($posts, 0, 3);
        return view('blog.index', compact('posts', 'categories', 'popularPosts'));
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)->published()->firstOrFail();
        $postArr = $this->toArray($post);

        $relatedPosts = BlogPost::published()
            ->where('slug', '!=', $slug)
            ->latest('published_at')
            ->take(3)->get()
            ->map(fn($p) => $this->toArray($p))
            ->toArray();

        $post = $postArr;
        return view('blog.show', compact('post', 'relatedPosts'));
    }

    private function toArray(BlogPost $p): array
    {
        return [
            'title' => $p->title,
            'slug' => $p->slug,
            'excerpt' => $p->excerpt,
            'content' => $p->content,
            'category' => $p->category,
            'date' => $p->published_at ? $p->published_at->format('F j, Y') : '',
            'read_time' => $p->read_time,
            'author' => [
                'name' => $p->author,
                'credentials' => '',
            ],
            'gradient' => $p->gradient,
            'image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
        ];
    }
}
