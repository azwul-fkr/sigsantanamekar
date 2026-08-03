<?php

namespace App\Repositories;

use App\Models\Gallery;

class GalleryRepository
{
    /**
     * Get latest published gallery photos.
     */
    public function getLatestPhotos(int $limit = 8)
    {
        return Gallery::where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
