<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PrayerMat extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'logo',
        'name',
        'description',
        'stars',
        'price',
        'colors',
        'story',
        'width',
        'height',
        'thickness',
    ];

    protected $casts = [
        'stars' => 'array',
    ];

    // Define media collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('my_multi_collection'); // Allows multiple files
    }

    // Optional: Define media conversions
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(130)
            ->height(130);
    }
}