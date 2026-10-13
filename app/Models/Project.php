<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'concept',
        'location',
        'area_sqm',
        'architectural_style',
        'service_type',
        'year',
        'client_name',
        'is_published',
        'is_featured',
        'sort_order',
        'cover_image',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'area_sqm' => 'float',
        'sort_order' => 'integer',
        'year' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $base = Str::slug($project->title);
                $slug = $base;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$counter}";
                    $counter++;
                }
                $project->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order', 'asc');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(ProjectImage::class)
            ->where('type', 'gallery')
            ->orderBy('sort_order', 'asc');
    }

    public function floorPlanImages(): HasMany
    {
        return $this->hasMany(ProjectImage::class)
            ->where('type', 'floor_plan')
            ->orderBy('sort_order', 'asc');
    }

    public function beforeImage(): HasOne
    {
        return $this->hasOne(ProjectImage::class)
            ->where('type', 'before')
            ->latest('id');
    }

    public function afterImage(): HasOne
    {
        return $this->hasOne(ProjectImage::class)
            ->where('type', 'after')
            ->latest('id');
    }

    /**
     * Checks if project has both Before and After images for the split slider.
     */
    protected function hasBeforeAfter(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->beforeImage()->exists() && $this->afterImage()->exists();
            }
        );
    }

    /**
     * Public cover image URL.
     */
    protected function coverUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->cover_image) {
                    if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
                        return $this->cover_image;
                    }
                    return '/storage/' . ltrim($this->cover_image, '/');
                }

                // Fallback to after image, or first gallery image
                $firstImage = $this->images()->first();
                return $firstImage ? $firstImage->url : null;
            }
        );
    }

    /**
     * Formatted area in m².
     */
    protected function formattedArea(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->area_sqm ? number_format($this->area_sqm, 0) . ' m²' : null
        );
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }
}
