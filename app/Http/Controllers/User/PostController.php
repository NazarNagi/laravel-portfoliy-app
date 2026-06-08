<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class PostController extends Controller
{
    use HandlesMediaUploads;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.BlogPost.crud');
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $model = Post::create($data);
        
        if ($request->has('mentioned_projects')) {
            $model->mentionedProjects()->sync($request->input('mentioned_projects'));
        }

        if ($request->hasFile('featured_media')) {
            $this->handleMediaUpload($model, $request->file('featured_media'), 'featured_media');
        }
        if ($request->hasFile('inline_images')) {
            foreach ($request->file('inline_images') as $fileItem) {
                $this->handleMediaUpload($model, $fileItem, 'inline_images');
            }
        }

        return redirect()->route('dashboard', ['page' => 'blogs'])->with('success', 'Post created successfully.');
    }

    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->blog->user_id !== Auth::id()) abort(403);
        return redirect()->route('portfolio.post.show', ['username' => Auth::user()->username, 'post' => $post->id]);
    }

    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->blog->user_id !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.BlogPost.crud', compact('post'));
    }

    public function update(UpdatePostRequest $request, string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->blog->user_id !== Auth::id()) abort(403);
        $data = $request->validated();
        $post->update($data);
        
        if ($request->has('mentioned_projects')) {
            $post->mentionedProjects()->sync($request->input('mentioned_projects'));
        } else {
            $post->mentionedProjects()->sync([]);
        }

        if ($request->hasFile('featured_media')) {
            $this->replaceMedia($post, $request->file('featured_media'), 'featured_media');
        }
        if ($request->hasFile('inline_images')) {
            foreach ($request->file('inline_images') as $fileItem) {
                $this->handleMediaUpload($post, $fileItem, 'inline_images');
            }
        }

        return redirect()->route('dashboard', ['page' => 'blogs'])->with('success', 'Post updated successfully.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->blog->user_id !== Auth::id()) abort(403);
        $post->delete();
        return redirect()->route('dashboard', ['page' => 'blogs'])->with('success', 'Post deleted successfully.');
    }
}
