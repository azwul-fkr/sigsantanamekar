<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Tourism\DestinationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function __construct(
        protected DestinationService $destinationService
    ) {}

    /**
     * Display a listing of public destinations.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'hamlet']);
        $data = $this->destinationService->getDestinationsPageData($filters);

        return view('destinasi', $data);
    }

    /**
     * Display details of a specific destination.
     */
    public function show(string $slug): View
    {
        $data = $this->destinationService->getDestinationDetails($slug);
        if (!$data) {
            abort(404);
        }

        return view('detail-destinasi', $data);
    }
}
