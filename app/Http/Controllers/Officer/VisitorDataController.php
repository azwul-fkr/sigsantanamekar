<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\TourismDestination;
use App\Repositories\VisitorRegistrationRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorDataController extends Controller
{
    public function __construct(
        protected VisitorRegistrationRepository $registrationRepository
    ) {}

    /**
     * Display all visitor registrations (Data Pengunjung).
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'destination_id', 'status', 'date', 'sort', 'direction']);

        $registrations = $this->registrationRepository->getFilteredRegistrations($filters, 15);
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();

        return view('dashboard.visitors.index', compact('registrations', 'destinations'));
    }

    /**
     * Display check-in history — registrations with approved status.
     */
    public function history(Request $request): View
    {
        // Pre-set status filter to approved; still allow other filters
        $filters = array_merge(
            ['status' => 'approved', 'sort' => 'created_at', 'direction' => 'desc'],
            $request->only(['search', 'destination_id', 'date', 'sort', 'direction'])
        );

        $registrations = $this->registrationRepository->getFilteredRegistrations($filters, 15);
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();

        return view('dashboard.visitors.history', compact('registrations', 'destinations'));
    }
}
