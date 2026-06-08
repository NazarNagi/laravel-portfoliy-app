<?php
$isEdit = isset($project) && $project !== null;
$actionUrl = $isEdit ? route('user.projects.update', $project->id) : route('user.projects.store');
$title = $isEdit ? "Edit Project" : "Create New Project";
$btnText = $isEdit ? "Update Project" : "Save Project";

function escProject($val)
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


            <!-- Project Basics -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Project Details</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Project Name *</label>
                        <input type="text" id="name" name="name" value="{!! $isEdit ? escProject($project->name) : '' !!}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div class="pt-2">
                        <?php
                        $editorName = 'description';
                        $editorLabel = 'Description';
                        $initialContent = $isEdit ? $project->description : '';
                        ?>
@include('custom.partials._wysiwyg_editor')
<?php
                        ?>
                    </div>

                    <div>
                        <label for="project_status" class="block text-sm font-semibold text-gray-700 mb-1.5">Project Status</label>
                        <select id="project_status" name="project_status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="1" {!! $isEdit && $project->project_status == 1 ? 'selected' : '' !!}>Active / Published</option>
                            <option value="0" {!! $isEdit && $project->project_status == 0 ? 'selected' : '' !!}>Draft / Hidden</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- URLs -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Links</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="repository_url" class="block text-sm font-semibold text-gray-700 mb-1.5">Repository URL</label>
                        <input type="url" id="repository_url" name="repository_url"
                            value="{!! $isEdit ? escProject($project->repository_url) : '' !!}"
                            placeholder="https://github.com/..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div>
                        <label for="live_url" class="block text-sm font-semibold text-gray-700 mb-1.5">Live URL</label>
                        <input type="url" id="live_url" name="live_url"
                            value="{!! $isEdit ? escProject($project->live_url) : '' !!}" placeholder="https://..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Timeline</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-1.5">Start Date</label>
                        <input type="date" id="start_date" name="start_date"
                            value="{!! $isEdit ? escProject($project->start_date) : '' !!}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-1.5">End Date</label>
                        <input type="date" id="end_date" name="end_date"
                            value="{!! $isEdit ? escProject($project->end_date) : '' !!}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>
                </div>
            </div>

            <!-- Media Uploads (Approach 1) -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Media Uploads</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="main_cover" class="block text-sm font-semibold text-gray-700 mb-0.5">Main Cover Image {!! $isEdit ? '' : '*' !!}</label>
                        <p class="text-xs text-gray-500 mb-2">This will be the primary thumbnail for the project.</p>
                        @if($isEdit)
                            <?php $mainCover = $project->media()->wherePivot('role', 'main_cover')->first(); ?>
                            @if($mainCover)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Cover Image:</p>
                                    <img src="{{ $mainCover->file_url }}" alt="Main Cover" class="h-32 object-contain rounded border border-gray-300">
                                </div>
                            @endif
                        @endif
                        <input type="file" id="main_cover" name="main_cover" accept="image/*" {!! $isEdit ? '' : 'required' !!} class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>

                    <div>
                        <label for="gallery_images" class="block text-sm font-semibold text-gray-700 mb-0.5">Additional Screenshots / Gallery</label>
                        <p class="text-xs text-gray-500 mb-2">Hold CTRL (or CMD) to select multiple files.</p>
                        @if($isEdit)
                            <?php $galleryImages = $project->media()->wherePivot('role', 'gallery')->get(); ?>
                            @if($galleryImages->isNotEmpty())
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Gallery Images:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($galleryImages as $img)
                                            <img src="{{ $img->file_url }}" alt="Gallery Image" class="h-24 w-24 object-cover rounded border border-gray-300">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('dashboard', ['page' => 'projects']) }}" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:ring-gray-100 transition-all text-center">Cancel / Go Back</a>
                <button type="submit" class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all text-center shadow-sm hover:shadow">
                    {!! $btnText !!}
                </button>
            </div>
        </form>
    </div>
</body>
</html>
