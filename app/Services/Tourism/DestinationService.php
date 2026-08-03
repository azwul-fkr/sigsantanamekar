<?php

namespace App\Services\Tourism;

use App\Repositories\TourismDestinationRepository;
use App\Models\TourismDestination;
use App\Models\VisitorRegistration;
use App\Enums\VisitorRegistrationStatus;
use App\Models\Hamlet;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DestinationService
{
    public function __construct(
        protected TourismDestinationRepository $destinationRepo
    ) {}

    /**
     * Attach capacity status to destination object.
     */
    public function attachCapacityStatus(TourismDestination $destination): TourismDestination
    {
        $destination->capacity_status = $this->calculateCapacityStatus($destination);
        return $destination;
    }

    /**
     * Calculate capacity status of a destination.
     */
    public function calculateCapacityStatus(TourismDestination $destination): array
    {
        if ($destination->operational_status === \App\Enums\OperationalStatus::CLOSED) {
            return [
                'label' => 'Ditutup',
                'percentage' => 0,
                'count' => 0,
                'max' => $destination->capacity_limit,
                'color' => 'slate',
                'badge_class' => 'bg-slate-200 text-slate-700 border-slate-300',
                'dot_color' => 'bg-slate-500',
            ];
        }

        $todayCount = VisitorRegistration::where('tourism_destination_id', $destination->id)
            ->where('visit_date', Carbon::today()->toDateString())
            ->where('status', VisitorRegistrationStatus::APPROVED)
            ->sum('number_of_people');

        $maxCapacity = $destination->capacity_limit ?: 1;
        $percentage = min(100, round(($todayCount / $maxCapacity) * 100));

        if ($percentage >= 100) {
            $label = 'Penuh';
            $color = 'rose';
            $badge_class = 'bg-rose-100 text-rose-700 border-rose-200';
            $dot_color = 'bg-rose-500';
        } elseif ($percentage >= 81) {
            $label = 'Hampir Penuh';
            $color = 'orange';
            $badge_class = 'bg-orange-100 text-orange-700 border-orange-200';
            $dot_color = 'bg-orange-500';
        } elseif ($percentage >= 51) {
            $label = 'Ramai';
            $color = 'amber';
            $badge_class = 'bg-amber-100 text-amber-700 border-amber-200';
            $dot_color = 'bg-amber-500';
        } else {
            $label = 'Sepi';
            $color = 'emerald';
            $badge_class = 'bg-emerald-100 text-emerald-700 border-emerald-200';
            $dot_color = 'bg-emerald-500';
        }

        return [
            'label' => $label,
            'percentage' => $percentage,
            'count' => $todayCount,
            'max' => $destination->capacity_limit,
            'color' => $color,
            'badge_class' => $badge_class,
            'dot_color' => $dot_color,
        ];
    }

    /**
     * Get data for public tourism explorer page.
     */
    public function getDestinationsPageData(array $filters): array
    {
        $destinations = $this->destinationRepo->getFilteredDestinations($filters, 6);
        $totalCount = $this->destinationRepo->getDestinationsCount();

        // Attach capacity status to paginated destinations
        $destinations->getCollection()->transform(function ($dest) {
            return $this->attachCapacityStatus($dest);
        });

        // Dynamic categories from database
        $dbCategories = TourismDestination::select('category')
            ->whereNotNull('category')
            ->groupBy('category')
            ->pluck('category')
            ->toArray();

        $categories = [];
        foreach ($dbCategories as $cat) {
            $key = Str::slug($cat, '_');
            $categories[$key] = $cat;
        }

        // Dynamic hamlets from database
        $hamlets = Hamlet::pluck('hamlet_name', 'id')->toArray();

        return [
            'destinations' => $destinations,
            'categories' => $categories,
            'hamlets' => $hamlets,
            'total_count' => $totalCount,
            'filters' => $filters,
        ];
    }

    /**
     * Get details of a single tourism destination.
     */
    public function getDestinationDetails(string $slug): ?array
    {
        $destination = $this->destinationRepo->getDestinationBySlug($slug);
        if (!$destination) {
            return null;
        }

        $this->attachCapacityStatus($destination);

        $related = $this->destinationRepo->getRelatedDestinations($destination->id, 3);
        foreach ($related as $rel) {
            $this->attachCapacityStatus($rel);
        }

        return [
            'destination' => $destination,
            'related' => $related,
        ];
    }

    /**
     * Get all active destinations for GIS map.
     */
    public function getAllActiveDestinations(): \Illuminate\Support\Collection
    {
        $destinations = TourismDestination::with('hamletRelation')
            ->where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->get();

        return $destinations->map(function ($dest) {
            return $this->attachCapacityStatus($dest);
        });
    }
}
