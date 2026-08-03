<?php

namespace App\Repositories;

use App\Models\TourismDestination;

class TourismDestinationRepository
{
    /**
     * Get featured destinations.
     */
    public function getFeaturedDestinations(int $limit = 3)
    {
        return TourismDestination::with('hamletRelation')
            ->where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->where('operational_status', \App\Enums\OperationalStatus::OPEN)
            ->limit($limit)
            ->get();
    }

    /**
     * Get destinations count.
     */
    public function getDestinationsCount(): int
    {
        return TourismDestination::where('status', \App\Enums\ContentStatus::PUBLISHED)->count();
    }

    /**
     * Get filtered destinations with pagination.
     */
    public function getFilteredDestinations(array $filters, int $perPage = 6)
    {
        $query = TourismDestination::with('hamletRelation')
            ->where('status', \App\Enums\ContentStatus::PUBLISHED);

        // Filter search (destination_name, short_description, description)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('destination_name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter category
        if (!empty($filters['category'])) {
            $categorySlug = $filters['category'];
            $catMap = [
                'wisata_alam' => 'Wisata Alam',
                'wisata_budaya' => 'Wisata Budaya',
                'petualangan' => 'Petualangan',
            ];
            if (isset($catMap[$categorySlug])) {
                $query->where('category', $catMap[$categorySlug]);
            } else {
                $query->where('category', $categorySlug);
            }
        }

        // Filter hamlet
        if (!empty($filters['hamlet'])) {
            $hamletId = $filters['hamlet'];
            $query->where('hamlet_id', $hamletId);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get a destination by slug with galleries.
     */
    public function getDestinationBySlug(string $slug): ?TourismDestination
    {
        return TourismDestination::with(['destinationGalleries', 'hamletRelation'])
            ->where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Get related destinations, excluding the current one.
     */
    public function getRelatedDestinations(string $excludeId, int $limit = 3)
    {
        return TourismDestination::with('hamletRelation')
            ->where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->where('id', '!=', $excludeId)
            ->limit($limit)
            ->get();
    }
}
