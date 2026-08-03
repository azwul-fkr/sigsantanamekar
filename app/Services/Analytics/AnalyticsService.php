<?php

namespace App\Services\Analytics;

use App\Repositories\VillageRepository;
use App\Repositories\TourismDestinationRepository;
use App\Repositories\VisitorRegistrationRepository;

class AnalyticsService
{
    public function __construct(
        protected VillageRepository $villageRepo,
        protected TourismDestinationRepository $tourismRepo,
        protected VisitorRegistrationRepository $visitorRepo,
        protected DataIntegrityService $dataIntegrityService
    ) {}

    /**
     * Get village statistics data.
     */
    public function getVillageStatisticsData(): array
    {
        $village = $this->villageRepo->getActiveVillage();
        $snapshot = $this->dataIntegrityService->getGlobalSnapshot();

        return [
            'village' => $village,
            'stats' => [
                'population' => $snapshot['total_population'],
                'kk_count' => $snapshot['total_kk'],
                'hamlets_count' => $snapshot['total_hamlets'],
                'rt_count' => $snapshot['total_rt'],
                'rw_count' => $snapshot['total_rw'],
                'area_km2' => $village?->area_km2 ?? 0.00,
                'destinations_count' => $snapshot['total_destinations'],
                'total_visitors' => $snapshot['total_visitors'],
            ],
            'charts' => [
                'by_destination' => $this->visitorRepo->getVisitorsByDestination(),
                'monthly_growth' => $this->visitorRepo->getVisitorsGrowthByMonth(),
            ],
        ];
    }
}
