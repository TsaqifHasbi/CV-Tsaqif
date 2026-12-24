<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'tech_stack',
        'image',
        'github_link',
        'demo_link',
        'category',
        'completion_date',
        'is_featured',
        'order',
        'is_active',
    ];

    protected $hidden = ['image'];

    protected $appends = ['image_url'];

    protected $casts = [
        'completion_date' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Scope for active projects
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured projects
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for ordered projects
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('completion_date', 'desc');
    }

    /**
     * Scope to exclude raw base64 image column while preserving metadata for URL generation.
     */
    public function scopeWithoutBlob($query)
    {
        return $query->select([
            'id',
            'title',
            'description',
            'tech_stack',
            'github_link',
            'demo_link',
            'category',
            'completion_date',
            'is_featured',
            'order',
            'is_active',
            'updated_at',
        ])->selectRaw('CASE WHEN image IS NULL OR image = "" THEN NULL WHEN image LIKE "data:%" THEN "blob" ELSE image END as image_ref');
    }

    /**
     * Get the project image URL
     */
    public function getImageUrlAttribute(): ?string
    {
        $ref = array_key_exists('image_ref', $this->attributes)
            ? $this->attributes['image_ref']
            : ($this->attributes['image'] ?? null);

        if (!$ref) {
            return null;
        }

        if ($ref === 'blob' || str_starts_with($ref, 'data:')) {
            $version = $this->updated_at ? $this->updated_at->timestamp : 1;
            return route('projects.image', ['project' => $this->id, 'v' => $version], false);
        }

        if (str_starts_with($ref, 'http://') || str_starts_with($ref, 'https://') || str_starts_with($ref, '/')) {
            return $ref;
        }

        return asset('storage/' . $ref);
    }

    /**
     * Get tech stack as array
     */
    public function getTechStackArrayAttribute(): array
    {
        if (!$this->tech_stack) {
            return [];
        }
        return array_map('trim', explode(',', $this->tech_stack));
    }
}
