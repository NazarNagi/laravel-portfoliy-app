<?php
$isEdit = isset($lecture) && $lecture !== null;
$actionUrl = $isEdit ? route('user.lectures.update', $lecture->id) : route('user.lectures.store');
$title = $isEdit ? "Edit Lecture" : "Create New Lecture";
$btnText = $isEdit ? "Update Lecture" : "Save Lecture";

$courses = \App\Models\Course::where('user_id', auth()->id())->get();

if ($courses->isEmpty()) {
    header("Location: " . route('dashboard', ['page' => 'courses', 'error' => urlencode("You must create a Course before you can add a Lecture.")]));
    exit;
}

function escLecture($val)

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
    <link rel="stylesheet" href=asset('assets/admin.css">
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


            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Lecture Details</h3>

                <div class="space-y-6">
                    <div>
                        <label for="course_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Select Parent Course *</label>
                        <select id="course_id" name="course_id" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="">-- Select a Course --</option>
                            @foreach($courses as $c)
                                <option value="{!! $c->id !!}" {!! ($isEdit && $lecture->course_id == $c->id) ? 'selected' : '' !!}>
                                    {!! escLecture($c->title) !!}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Lecture Title *</label>
                        <input type="text" id="title" name="title"
                            value="{!! $isEdit ? escLecture($lecture->title) : '' !!}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div>
                        <label for="order_index" class="block text-sm font-semibold text-gray-700 mb-1.5">Lecture Order (e.g., 1, 2, 3)</label>
                        <input type="number" id="order_index" name="order_index"
                            value="{!! $isEdit ? (int) $lecture->order_index : '0' !!}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div class="pt-2">
                        <?php
                        $editorName = 'content';
                        $editorLabel = 'Content';
                        $initialContent = $isEdit ? $lecture->content : '';
                        ?>
@include('custom.partials._wysiwyg_editor')
<?php
                        ?>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Publishing Settings</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="lecture_status" class="block text-sm font-semibold text-gray-700 mb-1.5">Visibility Status</label>
                        <select id="lecture_status" name="lecture_status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                            <option value="1" {!! $isEdit && $lecture->lecture_status == 1 ? 'selected' : '' !!}>Active / Visible</option>
                            <option value="0" {!! $isEdit && $lecture->lecture_status == 0 ? 'selected' : '' !!}>Hidden / Archive</option>
                        </select>
                    </div>

                    <div>
                        <label for="lecture_video" class="block text-sm font-semibold text-gray-700 mb-1.5">Lecture Video (Optional)</label>
                        @if($isEdit)
                            <?php $lectureVideo = $lecture->media()->wherePivot('role', 'lecture_video')->first(); ?>
                            @if($lectureVideo)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Video:</p>
                                    <video controls class="h-32 rounded border border-gray-300">
                                        <source src="{{ $lectureVideo->file_url }}">
                                    </video>
                                </div>
                            @endif
                        @endif
                        <input type="file" id="lecture_video" name="lecture_video" accept="video/*" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                        <p class="text-xs text-gray-500 mt-1">Leave blank to keep existing video, if any.</p>
                    </div>

                    <div>
                        <label for="lecture_files" class="block text-sm font-semibold text-gray-700 mb-1.5">Supplementary Files (Optional, PDF/ZIP)</label>
                        @if($isEdit)
                            <?php $lectureFiles = $lecture->media()->wherePivot('role', 'lecture_files')->get(); ?>
                            @if($lectureFiles->isNotEmpty())
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Files:</p>
                                    <ul class="list-disc pl-5 text-sm text-blue-600">
                                        @foreach($lectureFiles as $file)
                                            <li><a href="{{ $file->file_url }}" target="_blank">{{ basename($file->file_name) }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endif
                        <input type="file" id="lecture_files" name="lecture_files[]" multiple accept=".pdf,.zip,.doc,.docx,.xls,.xlsx" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                        <p class="text-xs text-gray-500 mt-1">Upload multiple files. Existing files will be replaced.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('dashboard', ['page' => 'courses']) }}" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:ring-gray-100 transition-all text-center">Cancel / Go Back</a>
                <button type="submit" class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all text-center shadow-sm hover:shadow">
                    {!! $btnText !!}
                </button>
            </div>
        </form>
    </div>
</body>
</html>
