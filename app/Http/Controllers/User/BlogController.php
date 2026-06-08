<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class BlogController extends Controller
{
    use HandlesMediaUploads;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.Blog.crud');
    }

    public function store(StoreBlogRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $model = Blog::create($data);
        if ($request->hasFile('blog_cover')) {
            $this->handleMediaUpload($model, $request->file('blog_cover'), 'blog_cover');
        }

        return redirect()->route('dashboard', ['page' => 'blogs'])->with('success', 'Blog created successfully.');
    }

    public function show(string $id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->user_id !== Auth::id()) abort(403);
        return redirect()->route('portfolio.blog.show', ['username' => Auth::user()->username, 'blog' => $blog->id]);
    }

    public function edit(string $id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->user_id !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Blog.crud', compact('blog'));
    }

    public function update(UpdateBlogRequest $request, string $id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->user_id !== Auth::id()) abort(403);
        $data = $request->validated();
        $blog->update($data);
        if ($request->hasFile('blog_cover')) {
            $this->replaceMedia($blog, $request->file('blog_cover'), 'blog_cover');
        }

        return redirect()->route('dashboard', ['page' => 'blogs'])->with('success', 'Blog updated successfully.');
    }

    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->user_id !== Auth::id()) abort(403);
        $blog->delete();
        return redirect()->route('dashboard', ['page' => 'blogs'])->with('success', 'Blog deleted successfully.');
    }
}
