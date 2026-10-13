<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProjectImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'image_path',
        'thumbnail_path',
        'type',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get full public URL for original image.
     */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->image_path) {
                    return null;
                }
                if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                    return $this->image_path;
                }
                $trimmed = ltrim($this->image_path, '/');
                if (file_exists(public_path($trimmed))) {
                    return '/' . $trimmed;
                }
                return '/storage/' . $trimmed;
            }
        );
    }

    /**
     * Get full public URL for thumbnail, falling back to original image.
     */
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                $path = $this->thumbnail_path ?: $this->image_path;
                if (!$path) {
                    return null;
                }
                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                    return $path;
                }
                $trimmed = ltrim($path, '/');
                if (file_exists(public_path($trimmed))) {
                    return '/' . $trimmed;
                }
                return '/storage/' . $trimmed;
            }
        );
    }
}
