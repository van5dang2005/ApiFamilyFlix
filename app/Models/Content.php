<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Content extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'type',
        'is_kids',
        'thumbnail_path',
        'media_path',
        'album_photos',
    ];

    protected $casts = [
        'is_kids'      => 'boolean',
        'album_photos' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($content) {
            if (empty($content->user_id)) {
                $content->user_id = Auth::id();
            }
        });
    }

    // Thumbnail URL
    public function getThumbnailUrlAttribute($value)
    {
        return $value
            ? url(Storage::disk('public')->url($value))
            : null;
    }

    // Album Photos URLs
    public function getAlbumPhotosUrlAttribute($value)
    {
        if (!$value) return [];
        return array_map(
            fn($path) => url(Storage::disk('public')->url($path)),
            $value
        );
    }
}