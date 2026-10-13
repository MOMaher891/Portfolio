<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'space_type',
        'approx_area',
        'budget_range',
        'message',
        'status',
        'internal_notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Human readable status badge classes (Warm architectural aesthetic).
     */
    protected function statusBadgeClass(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match ($this->status) {
                    'new' => 'bg-amber-100 text-amber-900 border-amber-300/60',
                    'contacted' => 'bg-stone-200 text-stone-800 border-stone-300',
                    'closed' => 'bg-stone-100 text-stone-500 border-stone-200',
                    default => 'bg-stone-100 text-stone-700 border-stone-200',
                };
            }
        );
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }

    public function scopeContacted(Builder $query): Builder
    {
        return $query->where('status', 'contacted');
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', 'closed');
    }
}
