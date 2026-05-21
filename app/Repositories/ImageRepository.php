<?php

namespace App\Repositories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageRepository
{
    public function uploadImage(
        Model $model,
        UploadedFile $file,
        string $directory,
        string $disk = 'public'
    ): Image {
        $oldImage = $model->image;
        $oldPath = $oldImage?->path;
        $oldDisk = $oldImage?->disk;

        $path = $file->store($directory, $disk);

        $image = $model->image()->updateOrCreate([
            'collection' => 'primary',
        ], [
            'disk' => $disk,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        if ($oldPath) {
            Storage::disk($oldDisk ?? $disk)->delete($oldPath);
        }

        return $image;
    }

    public function deleteImage(Model $model): bool
    {
        $image = $model->image;

        if (! $image) {
            return false;
        }

        Storage::disk($image->disk)->delete($image->path);

        return $image->delete();
    }
}
