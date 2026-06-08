<?php
namespace App\Services;

use App\Models\Post;

class PostService
{
    public function createPost(array $data)
    {
        return Post::create($data);
    }

    public function updatePost(Post $post, array $data)
    {
        $post->update($data);
        return $post;
    }
}