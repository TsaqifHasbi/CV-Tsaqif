<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'nickname',
        'headline',
        'short_intro',
        'biography',
        'profile_photo',
        'cv_file',
        'email',
        'phone',
        'location',
        'website',
    ];

    /**
     * Hide large base64 blobs from JSON/Inertia serialization.
     */
    protected $hidden = [
        'profile_photo',
        'cv_file',
    ];

    protected $appends = [
        'profile_photo_url',
        'cv_file_url',
    ];

    /**
     * Query scope that excludes multi-MB base64 blobs while keeping presence flags and timestamps for cache busting.
     */
    public function scopeSummary($query)
    {
        return $query->select([
            'id',
            'full_name',
            'nickname',
            'headline',
            'short_intro',
            'biography',
            'email',
            'phone',
            'location',
            'website',
            'updated_at',
        ])->selectRaw("CASE WHEN profile_photo IS NOT NULL AND profile_photo <> '' THEN 1 ELSE 0 END as has_photo")
          ->selectRaw("CASE WHEN cv_file IS NOT NULL AND cv_file <> '' THEN 1 ELSE 0 END as has_cv");
    }

    /**
     * Get the profile photo URL
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        $hasPhoto = array_key_exists('has_photo', $this->attributes)
            ? (bool) $this->attributes['has_photo']
            : !empty($this->attributes['profile_photo'] ?? null);

        if (!$hasPhoto) {
            return null;
        }

        $raw = $this->attributes['profile_photo'] ?? null;
        if ($raw && (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '/'))) {
            return $raw;
        }

        $version = $this->updated_at ? $this->updated_at->timestamp : 1;
        return route('profile.photo', ['v' => $version], false);
    }

    /**
     * Get the CV file URL
     */
    public function getCvFileUrlAttribute(): ?string
    {
        $hasCv = array_key_exists('has_cv', $this->attributes)
            ? (bool) $this->attributes['has_cv']
            : !empty($this->attributes['cv_file'] ?? null);

        if (!$hasCv) {
            return null;
        }

        $raw = $this->attributes['cv_file'] ?? null;
        if ($raw && (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '/'))) {
            return $raw;
        }

        $version = $this->updated_at ? $this->updated_at->timestamp : 1;
        return route('profile.cv', ['v' => $version], false);
    }
}
