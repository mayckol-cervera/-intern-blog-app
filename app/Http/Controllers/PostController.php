<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        $posts = [
            [
                'id' => 1,
                'title' => 'First Post',
                'content' => 'This is the first blog post.'
            ],
            [
                'id' => 2,
                'title' => 'Second Post',
                'content' => 'This is the second blog post.'
            ],
            [
                'id' => 3,
                'title' => 'Third Post',
                'content' => 'This is the third blog post.'
            ]
        ];

        return view('posts.index', compact('posts'));
    }

    public function show($id)
    {
        $posts = [
            [
                'id' => 1,
                'title' => 'First Post',
                'content' => 'This is the first blog post.'
            ],
            [
                'id' => 2,
                'title' => 'Second Post',
                'content' => 'This is the second blog post.'
            ],
            [
                'id' => 3,
                'title' => 'Third Post',
                'content' => 'This is the third blog post.'
            ]
        ];

    $post = collect($posts)->firstWhere('id', $id);

    if(!$post){
        return redirect('/posts')->with('error','Post not found');
    }

    return view('posts.show', compact('post'));
    }
}