<?php

namespace App\Repositories;

use App\Models\Village;
use App\Models\Hamlet;

class VillageRepository
{
    /**
     * Get the active village profile.
     */
    public function getActiveVillage(): ?Village
    {
        return Village::where('status', \App\Enums\ContentStatus::PUBLISHED)
            ->first();
    }

    /**
     * Get all hamlets.
     */
    public function getAllHamlets()
    {
        return Hamlet::with('village')->get();
    }

    /**
     * Get hamlets count.
     */
    public function getHamletsCount(): int
    {
        return Hamlet::count();
    }

    /**
     * Get village facilities grouped by category.
     */
    public function getGroupedFacilities()
    {
        return \App\Models\FacilityCategory::with('villageFacilities')
            ->whereHas('villageFacilities')
            ->get();
    }
}
