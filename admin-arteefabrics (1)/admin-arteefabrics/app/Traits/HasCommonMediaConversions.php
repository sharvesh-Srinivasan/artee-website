<?php

namespace App\Traits;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait HasCommonMediaConversions
{
    public function registerCommonMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10)
            ->optimize();

        $this->addMediaConversion('medium')
            ->width(300)
            ->height(300)
            ->sharpen(10)
            ->optimize();

        $this->addMediaConversion('large')
            ->width(800)
            ->height(600)
            ->sharpen(10)
            ->optimize();

        // Add webp conversions
        $this->addMediaConversion('thumb-webp')
            ->format('webp')
            ->width(150)
            ->height(150)
            ->sharpen(10)
            ->optimize();

        $this->addMediaConversion('medium-webp')
            ->format('webp')
            ->width(300)
            ->height(300)
            ->sharpen(10)
            ->optimize();

        $this->addMediaConversion('large-webp')
            ->format('webp')
            ->width(800)
            ->height(600)
            ->sharpen(10)
            ->optimize();
    }
} 