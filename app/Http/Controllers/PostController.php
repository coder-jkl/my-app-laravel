<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function getPosts() {
        dd(Post::all());
    }

    public function createPost(): void {
        $postArr = [
            [
                'title' => 'title of post 1',
                'content' => 'content of post 1',
                'image' => 'adsad',
                'likes' => 2,
                'is_published' => 1,
            ],
            [
                'title' => 'title of post 2',
                'content' => 'content of post 2',
                'image' => 'wqe23',
                'likes' => 40,
                'is_published' => 0,
            ]
        ];

        foreach ($postArr as $post) {
            Post::create($post);
        }
    }

    public function updatePost(): void {
        $post = Post::find(4);

        $post->update([
            'title' => 'updated title',
            'content' => 'updated content',
        ]);
    }

    public function deletePost(): void {
        $post = Post::find(6);

        $post->delete();
    }

    public function restorePost(): void {
        $post = Post::withTrashed()->find(6);

        $post->restore();
    }

    public function firstOrCreatePost(): void {
        $anotherPost = [
            'title' => 'title of post phpstorm',
            'content' => 'updated',
            'image' => 'updated',
            'likes' => 40,
            'is_published' => 0,
        ];

        $post = Post::firstOrCreate([
            'title' => 'title of post phpstorm',
        ],
            $anotherPost
        );

        dd($post->content);
    }

    public function updateOrCreatePost(): void
    {
        $anotherPost = [
            'title' => 'update or create of post phpstorm',
            'content' => 'updated',
        ];

        Post::updateOrCreate([
            'title' => 'title of post 1',
        ], $anotherPost);
    }
}
