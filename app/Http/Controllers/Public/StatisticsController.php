<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Analytics\AnalyticsService;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    /**
     * Display the village statistics dashboard.
     */
    public function index(): View
    {
        $data = $this->analyticsService->getVillageStatisticsData();

        return view('statistics', $data);
    }
}
