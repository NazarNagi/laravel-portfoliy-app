<?php
$isEdit = isset($blog) && $blog !== null;
$actionUrl = $isEdit ? route('user.blogs.update', $blog->id) : route('user.blogs.store');
$title = $isEdit ? "Edit Blog Feed" : "Create New Blog Feed";
$btnText = $isEdit ? "Update Blog Feed" : "Save Blog Feed";

function escBlog($val)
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
        
        <form action="{!! $actionUrl !!}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <p class="text-sm text-gray-600 mb-6 -mt-4">Use this to create a new blog category/feed. Later,
            you can assign individual Blog Posts to this feed.</p>

            <!-- Blog Basics -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Blog feed Details</h3>

                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Blog Title *</label>
                        <input type="text" id="title" name="title" value="{!! $isEdit ? escBlog($blog->title) : '' !!}"
                            required placeholder="e.g. Tech Updates, Personal Diary" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div class="pt-2">
                        <?php
                        $editorName = 'description';
                        $editorLabel = 'Description';
                        $initialContent = $isEdit ? $blog->description : '';
                        ?>
@include('custom.partials._wysiwyg_editor')
<?php
                        ?>
                    </div>

                    <div>
                        <label for="blog_status" class="block text-sm font-semibold text-gray-700 mb-1.5">Visibility Status</label>
                        <select id="blog_status" name="blog_status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="1" {!! $isEdit && $blog->blog_status == 1 ? 'selected' : '' !!}>Active / Visible</option>
                            <option value="0" {!! $isEdit && $blog->blog_status == 0 ? 'selected' : '' !!}>Draft / Hidden</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Media Uploads via polymorphic entity_media -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Media Settings</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="blog_cover" class="block text-sm font-semibold text-gray-700 mb-0.5">Blog Cover / Banner Image</label>
                        <p class="text-xs text-gray-500 mb-2">Optional banner image for the blog. Handled dynamically via `entity_media` using role: 'blog_cover'.</p>
                        @if($isEdit)
                            <?php $blogCover = $blog->media()->wherePivot('role', 'blog_cover')->first(); ?>
                            @if($blogCover)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Cover:</p>
                                    <img src="{{ $blogCover->file_url }}" alt="Blog Cover" class="h-32 object-contain rounded border border-gray-300">
                                </div>
                            @endif
                        @endif
                        <input type="file" id="blog_cover" name="blog_cover" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('dashboard', ['page' => 'blogs']) }}" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:ring-gray-100 transition-all text-center">Cancel / Go Back</a>
                <button type="submit" class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all text-center shadow-sm hover:shadow">
                    {!! $btnText !!}
                </button>
            </div>
        </form>
    </div>
</body>
</html>
