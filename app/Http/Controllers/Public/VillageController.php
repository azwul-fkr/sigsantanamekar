<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Village\VillageService;
use Illuminate\View\View;

class VillageController extends Controller
{
    public function __construct(
        protected VillageService $villageService
    ) {}

    /**
     * Display the village profile.
     */
    public function show(): View
    {
        $data = $this->villageService->getVillageProfileData();

        return view('profile-desa', $data);
    }
}
