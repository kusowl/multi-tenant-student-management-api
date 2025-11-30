<?php

namespace App\Services\V1;

use Illuminate\Support\Facades\Storage;

class FileService
{
    public function upload($file, string $directory = 'uploads', string $disk = 'public'): false|string
    {
        return $file->store($directory, $disk);
    }

    public function delete(string $path, string $disk = 'public'): bool
    {
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }

    public function getImage(string $url): string
    {
        return asset('storage/'.$url);
    }
}
