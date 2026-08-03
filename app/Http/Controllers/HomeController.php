<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected HomeService $homeService
    ) {}

    /**
     * Display the public homepage.
     */
    public function __invoke(): View
    {
        $data = $this->homeService->getHomepageData();

        return view('home', $data);
    }
}
