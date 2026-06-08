<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload New Media - Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-8 font-sans">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-50 border-b border-gray-200 px-8 py-5">
            <h2 class="text-2xl font-bold text-gray-800 m-0">Upload New Media</h2>
        </div>
        
        <form action="{{ route('user.media.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
            @csrf

            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">File Upload</h3>

                <div class="space-y-6">
                    <div>
                        <label for="media_file" class="block text-sm font-semibold text-gray-700 mb-0.5">Select File *</label>
                        <p class="text-xs text-gray-500 mb-2">Accepted formats: Images, Videos, Audio, PDF. Maximum size depends on server settings.</p>
                        <input type="file" id="media_file" name="media_file" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('dashboard', ['page' => 'media']) }}" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:ring-gray-100 transition-all text-center">Cancel / Go Back</a>
                <button type="submit" class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all text-center shadow-sm hover:shadow">
                    Upload Media
                </button>
            </div>
        </form>
    </div>
</body>
</html>
