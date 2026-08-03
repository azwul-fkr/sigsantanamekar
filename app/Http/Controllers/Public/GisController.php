<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Tourism\DestinationService;
use App\Models\Hamlet;
use App\Models\TourismDestination;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class GisController extends Controller
{
    public function __construct(
        protected DestinationService $destinationService
    ) {}

    /**
     * Display the interactive GIS page.
     */
    public function index(Request $request): View
    {
        $destinations = $this->destinationService->getAllActiveDestinations();

        // Get dynamic list of categories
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

        $hamlets = Hamlet::pluck('hamlet_name', 'id')->toArray();
        $facilities = \App\Models\VillageFacility::with('facilityCategory')->get();

        // Fetch GIS settings and layers
        $mapSettings = [
            'zoom'       => \App\Models\Setting::where('key', 'gis_default_zoom')->first()?->value ?? 14,
            'center_lat' => \App\Models\Setting::where('key', 'gis_default_center_lat')->first()?->value ?? -7.251,
            'center_lng' => \App\Models\Setting::where('key', 'gis_default_center_lng')->first()?->value ?? 108.134,
        ];
        
        $mapLayers = \App\Models\MapLayer::where('is_active', true)->get();

        return view('gis', compact('destinations', 'categories', 'hamlets', 'facilities', 'mapSettings', 'mapLayers'));
    }
}
