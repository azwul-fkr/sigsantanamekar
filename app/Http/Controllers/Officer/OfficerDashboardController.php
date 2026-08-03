<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Services\Analytics\OfficerDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficerDashboardController extends Controller
{
    public function __construct(
        protected OfficerDashboardService $dashboardService
    ) {}

    /**
     * Display the officer operational dashboard.
     */
    public function index(Request $request): View
    {
        $data = $this->dashboardService->getDashboardData();

        return view('dashboard.officer', $data);
    }
}
