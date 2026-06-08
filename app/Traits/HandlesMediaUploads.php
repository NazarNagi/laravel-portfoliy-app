<?php

namespace App\Traits;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

trait HandlesMediaUploads
{
    /**
     * Handle the upload of a file and attach it to the parent model.
     *
     * @param Model $model The parent eloquent model (e.g., Project, Blog)
     * @param UploadedFile $file The file uploaded by the user
     * @param string $role The role in the pivot table (e.g., 'main_cover', 'profile_photo')
     * @param string $disk The storage disk to use (default: 'public')
     * @param string $path The folder path within the disk (default: 'uploads')
     * @return Media The generated Media model
     */
    public function handleMediaUpload(Model $model, UploadedFile $file, string $role = null, string $disk = 'public', string $path = 'uploads')
    {
        // Generate a unique filename using time to avoid conflicts
        $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9.\-_]/', '_', $file->getClientOriginalName());
        
        // Store the file
        $filePath = $file->storeAs($path, $fileName, $disk);
        
        // Determine media type
        $mimeType = $file->getMimeType();
        $mediaType = 'document';
        if (strpos($mimeType, 'image/') === 0) {
            $mediaType = 'image';
        } elseif (strpos($mimeType, 'video/') === 0) {
            $mediaType = 'video';
        } elseif (strpos($mimeType, 'audio/') === 0) {
            $mediaType = 'audio';
        }

        // Generate full URL
        $fileUrl = Storage::disk($disk)->url($filePath);

        // Create the Media record
        $media = Media::create([
            'file_url' => $fileUrl,
            'file_name' => $fileName,
            'media_type' => $mediaType,
            'file_size_bytes' => $file->getSize(),
            'uploaded_by' => auth()->id() ?? null,
        ]);

        // Attach to the parent model using the polymorphic relationship
        if (method_exists($model, 'media')) {
            $model->media()->attach($media->id, ['role' => $role]);
        }

        return $media;
    }

    /**
     * Handle replacing an existing media role with a new file.
     * It deletes the old media record (which cascades to pivot) and uploads the new one.
     */
    public function replaceMedia(Model $model, UploadedFile $file, string $role, string $disk = 'public', string $path = 'uploads')
    {
        if (method_exists($model, 'media')) {
            // Find existing media with this role
            $existingMedia = $model->media()->wherePivot('role', $role)->get();
            
            foreach ($existingMedia as $media) {
                // Remove the file from storage if it exists on the public disk
                $filePath = str_replace(Storage::disk($disk)->url(''), '', $media->file_url);
                if (Storage::disk($disk)->exists($filePath)) {
                    Storage::disk($disk)->delete($filePath);
                }
                
                // Delete the DB record
                $media->delete();
            }
        }

        // Upload the new one
        return $this->handleMediaUpload($model, $file, $role, $disk, $path);
    }
}
