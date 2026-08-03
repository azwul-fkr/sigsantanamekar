<?php

namespace App\Repositories;

use App\Models\News;

class NewsRepository
{
    /**
     * Get latest published news.
     */
    public function getLatestNews(int $limit = 3)
    {
        return News::where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
