<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $table = 'skills_with_logos';

    protected $fillable = [
        'name',
        'category',
        'logo',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Hide the raw base64 logo from JSON serialization.
     * Use the logo_url accessor instead.
     */
    protected $hidden = ['logo'];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['logo_url'];

    /**
     * Scope for active skills
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered skills
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Scope to group by category
     */
    public function scopeGroupedByCategory($query)
    {
        return $query->orderBy('category', 'asc')->orderBy('order', 'asc');
    }

    /**
     * Scope to exclude raw base64 logo column while preserving metadata for URL generation.
     */
    public function scopeWithoutBlob($query)
    {
        return $query->select([
            'id',
            'name',
            'category',
            'order',
            'is_active',
            'updated_at',
        ])->selectRaw('CASE WHEN logo IS NULL OR logo = "" THEN NULL WHEN logo LIKE "http%" OR logo LIKE "/%" THEN logo ELSE "blob" END as logo_ref');
    }

    /**
     * Get the logo URL via the dedicated route (avoids sending base64 in props)
     */
    public function getLogoUrlAttribute(): ?string
    {
        $ref = array_key_exists('logo_ref', $this->attributes)
            ? $this->attributes['logo_ref']
            : ($this->attributes['logo'] ?? null);

        if (!$ref) {
            return null;
        }

        if (str_starts_with($ref, 'http://') || str_starts_with($ref, 'https://') || str_starts_with($ref, '/')) {
            return $ref;
        }

        $version = $this->updated_at ? $this->updated_at->timestamp : 1;
        return route('skills.logo', ['skill' => $this->id, 'v' => $version], false);
    }

    /**
     * Get the category detail for this skill
     */
    public function categoryDetail()
    {
        return $this->belongsTo(SkillCategory::class, 'category', 'name');
    }
}
