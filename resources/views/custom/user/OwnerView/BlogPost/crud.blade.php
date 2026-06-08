<?php
$isEdit = isset($post) && $post !== null;
$actionUrl = $isEdit ? route('user.posts.update', $post->id) : route('user.posts.store');
$title = $isEdit ? "Edit Blog Post" : "Create New Blog Post";
$btnText = $isEdit ? "Update Blog Post" : "Save Blog Post";

// Fetch the user's blogs to populate the dropdown
if (session_status() === PHP_SESSION_NONE)
    session_start();
$blogs = \App\Models\Blog::where('user_id', auth()->id())->get();

$projects = \App\Models\Project::where('user_id', auth()->id())->get();

$mentionedProjectIds = [];
if ($isEdit) {
    $mentionedProjectIds = $post->mentionedProjects()->pluck('projects.id')->toArray();
}

if ($blogs->isEmpty()) {
    header("Location: " . route('dashboard', ['page' => 'blogs', 'error' => "You must create a Blog Feed before you can write a Post."]));
    exit;
}

function escPost($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{!! $title !!} - Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen p-4 md:p-8 font-sans">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gray-50 border-b border-gray-200 px-8 py-5">
            <h2 class="text-2xl font-bold text-gray-800 m-0">{!! $title !!}</h2>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 m-8 mb-0">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">There were errors with your submission:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <form action="{!! $actionUrl !!}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif


            <!-- Post Basics -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Post Details</h3>

                <div class="space-y-6">
                    <div>
                        <label for="blog_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Select Blog category / Parent Blog *</label>
                        <select id="blog_id" name="blog_id" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="">-- Select a Blog --</option>
                            @foreach($blogs as $b)
                                <option value="{!! $b->id !!}" {!! ($isEdit && $post->blog_id == $b->id) ? 'selected' : '' !!}>
                                    {!! escPost($b->title) !!}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Post Title *</label>
                        <input type="text" id="title" name="title" value="{!! $isEdit ? escPost($post->title) : '' !!}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-semibold text-gray-700 mb-0.5">URL Slug (Optional)</label>
                        <p class="text-xs text-gray-500 mb-2">Leave blank to auto-generate from title (e.g., my-first-post).</p>
                        <input type="text" id="slug" name="slug" value="{!! $isEdit ? escPost($post->slug) : '' !!}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none font-mono text-sm">
                    </div>

                    <div class="pt-2">
                        <?php
                        $editorName = 'content';
                        $editorLabel = 'Content *';
                        $initialContent = $isEdit ? $post->content : '';
                        ?>
@include('custom.partials._wysiwyg_editor')
<?php
                        ?>
                    </div>
                </div>
            </div>

            <!-- Status & Visibility -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Publishing Settings</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="publish_state" class="block text-sm font-semibold text-gray-700 mb-1.5">Publish State</label>
                        <select id="publish_state" name="publish_state" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="draft" {!! $isEdit && $post->publish_state === 'draft' ? 'selected' : '' !!}>Draft</option>
                            <option value="published" {!! $isEdit && $post->publish_state === 'published' ? 'selected' : '' !!}>Published</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="post_status" class="block text-sm font-semibold text-gray-700 mb-1.5">Visibility Status</label>
                        <select id="post_status" name="post_status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="1" {!! $isEdit && $post->post_status == 1 ? 'selected' : '' !!}>Active / Visible</option>
                            <option value="0" {!! $isEdit && $post->post_status == 0 ? 'selected' : '' !!}>Hidden / Archive</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="published_at" class="block text-sm font-semibold text-gray-700 mb-1.5">Publish Date & Time</label>
                        <?php
                        $pubAt = '';
                        if ($isEdit && $post->published_at) {
                            $pubAt = date('Y-m-d\TH:i', strtotime($post->published_at));
                        }
                        ?>
                        <input type="datetime-local" id="published_at" name="published_at" value="{!! $pubAt !!}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>
                </div>
            </div>

            <!-- Mentions & Connections -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Mentions & Connections</h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mention Projects</label>
                        <p class="text-xs text-gray-500 mb-3">Select any projects you'd like to link to this blog post. They will appear at the end of the article.</p>
                        
                        @if ($projects->isEmpty())
                            <p class="text-sm text-gray-500 italic">No projects found. Create a project first to mention it here.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-60 overflow-y-auto p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                @foreach($projects as $p)
                                    <label class="flex items-start space-x-3 cursor-pointer">
                                        <input type="checkbox" name="mentioned_projects[]" value="{!! $p->id !!}" {!! in_array($p->id, $mentionedProjectIds) ? 'checked' : '' !!} class="mt-1 w-4 h-4 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-500">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-medium text-gray-900">{{ $p->name }}</span>
                                            <span class="text-xs text-gray-500 line-clamp-1">{{ strip_tags($p->description ?? '') }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Media Uploads -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Media Uploads</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="featured_media" class="block text-sm font-semibold text-gray-700 mb-0.5">Featured Image</label>
                        <p class="text-xs text-gray-500 mb-2">This will be used as the main header image and thumbnail.</p>
                        @if($isEdit)
                            <?php $featuredMedia = $post->media()->wherePivot('role', 'featured_media')->first(); ?>
                            @if($featuredMedia)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Image:</p>
                                    <img src="{{ $featuredMedia->file_url }}" alt="Featured Media" class="h-32 object-contain rounded border border-gray-300">
                                </div>
                            @endif
                        @endif
                        <input type="file" id="featured_media" name="featured_media" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>

                    <div>
                        <label for="inline_images" class="block text-sm font-semibold text-gray-700 mb-0.5">Additional / Inline Images</label>
                        <p class="text-xs text-gray-500 mb-2">Upload extra images for the article body.</p>
                        @if($isEdit)
                            <?php $inlineImages = $post->media()->wherePivot('role', 'inline_images')->get(); ?>
                            @if($inlineImages->isNotEmpty())
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Images:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($inlineImages as $img)
                                            <img src="{{ $img->file_url }}" alt="Inline Image" class="h-24 w-24 object-cover rounded border border-gray-300">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                        <input type="file" id="inline_images" name="inline_images[]" accept="image/*" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('dashboard', ['page' => 'blogs']) }}" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:ring-gray-100 transition-all text-center">
                    Cancel / Go Back
                </a>
                <button type="submit" class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all text-center shadow-sm hover:shadow">
                    {!! $btnText !!}
                </button>
            </div>
        </form>
    </div>
</body>
</html>
