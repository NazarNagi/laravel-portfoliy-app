<?php
namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function uploadMedia(UploadedFile $file, int $userId = null): ?Media
    {
        $path = $file->store('uploads', 'public');
        
        return Media::create([
            'uploaded_by' => $userId,
            'file_url' => '/storage/' . $path,
            'file_name' => $file->getClientOriginalName(),
            'media_type' => $file->getClientMimeType(),
            'file_size_bytes' => $file->getSize(),
            'media_status' => true,
        ]);
    }
}