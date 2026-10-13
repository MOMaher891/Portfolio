<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageOptimizationService
{
    /**
     * Storage disk for project assets.
     */
    protected string $disk = 'public';

    /**
     * Optimize an uploaded high-resolution architectural image,
     * convert to modern WebP, scale down 4K assets, and generate a crisp thumbnail.
     *
     * @param UploadedFile|string $file Uploaded file or local absolute path
     * @param string $folder Target subfolder in disk
     * @return array{image_path: string, thumbnail_path: string}
     */
    public function processProjectImage(UploadedFile|string $file, string $folder = 'projects'): array
    {
        $uniqueId = Str::random(24);
        $filename = "{$uniqueId}.webp";
        $thumbFilename = "thumb_{$uniqueId}.webp";

        // Read image using Intervention Image v3
        $imageInstance = Image::read($file);

        // 1. High-resolution optimized version (Scale down if larger than 2560px, maintaining aspect ratio)
        $fullImage = clone $imageInstance;
        $fullImage->scaleDown(width: 2560, height: 2560);
        $encodedFull = $fullImage->toWebp(quality: 84);

        $imagePath = "{$folder}/{$filename}";
        Storage::disk($this->disk)->put($imagePath, $encodedFull->toString());

        // 2. Automated Thumbnail generation (800x600 cover fit for masonry / grid cards)
        $thumbnailImage = clone $imageInstance;
        $thumbnailImage->cover(width: 800, height: 600);
        $encodedThumb = $thumbnailImage->toWebp(quality: 80);

        $thumbnailPath = "{$folder}/thumbnails/{$thumbFilename}";
        Storage::disk($this->disk)->put($thumbnailPath, $encodedThumb->toString());

        return [
            'image_path' => $imagePath,
            'thumbnail_path' => $thumbnailPath,
        ];
    }

    /**
     * Optimize avatar or profile photo (square 800x800 webp).
     */
    public function processAvatar(UploadedFile|string $file): string
    {
        $uniqueId = Str::random(20);
        $filename = "avatars/{$uniqueId}.webp";

        $image = Image::read($file);
        $image->cover(width: 800, height: 800);
        $encoded = $image->toWebp(quality: 85);

        Storage::disk($this->disk)->put($filename, $encoded->toString());

        return $filename;
    }

    /**
     * Delete files from storage safely.
     */
    public function deleteImage(?string $imagePath, ?string $thumbnailPath = null): void
    {
        if ($imagePath && Storage::disk($this->disk)->exists($imagePath)) {
            Storage::disk($this->disk)->delete($imagePath);
        }

        if ($thumbnailPath && Storage::disk($this->disk)->exists($thumbnailPath)) {
            Storage::disk($this->disk)->delete($thumbnailPath);
        }
    }
}
