<?php

namespace App\Media;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class WordPressPathGenerator implements PathGenerator
{
    /**
     * Get the path for the given media, relative to the root storage path.
     * WordPress uses: uploads/YYYY/MM/filename.ext
     */
    public function getPath(Media $media): string
    {
        // Get the year and month from the media creation date
        $date = $media->created_at ?? now();
        $yearMonth = $date->format('Y/m');

        return "uploads/{$yearMonth}/";
    }

    /**
     * Get the path for conversions of the given media, relative to the root storage path.
     */
    public function getPathForConversions(Media $media): string
    {
        return $this->getPath($media);
    }

    /**
     * Get the path for responsive images of the given media, relative to the root storage path.
     */
    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getPath($media);
    }
}
