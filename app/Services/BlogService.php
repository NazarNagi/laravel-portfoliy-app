<?php
namespace App\Services;

use App\Models\Blog;

class BlogService
{
    public function createBlog(array $data, int $userId)
    {
        $data['user_id'] = $userId;
        return Blog::create($data);
    }

    public function updateBlog(Blog $blog, array $data)
    {
        $blog->update($data);
        return $blog;
    }
}