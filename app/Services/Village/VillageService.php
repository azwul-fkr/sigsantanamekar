<?php

namespace App\Services\Village;

use App\Repositories\VillageRepository;

class VillageService
{
    public function __construct(
        protected VillageRepository $villageRepo
    ) {}

    /**
     * Get consolidated village profile data.
     */
    public function getVillageProfileData(): array
    {
        $village = $this->villageRepo->getActiveVillage();
        $hamlets = $this->villageRepo->getAllHamlets();
        $groupedFacilities = $this->villageRepo->getGroupedFacilities();

        return [
            'village' => $village,
            'hamlets' => $hamlets,
            'facilities' => $groupedFacilities,
            'stats' => [
                'hamlets_count' => $this->villageRepo->getHamletsCount(),
                'population' => $village?->population ?? 0,
                'area_km2' => $village?->area_km2 ?? 0.00,
            ],
        ];
    }
}
