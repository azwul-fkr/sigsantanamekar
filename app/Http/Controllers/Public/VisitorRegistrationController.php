<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitorRegistrationRequest;
use App\Models\TourismDestination;
use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Services\Visitor\VisitorRegistrationService;
use App\Services\Tourism\DestinationService;
use App\Models\VisitorRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class VisitorRegistrationController extends Controller
{
    public function __construct(
        protected VisitorRegistrationService $registrationService,
        protected DestinationService $destinationService
    ) {}

    /**
     * Show the visitor registration form.
     */
    public function create(string $slug)
    {
        $destination = TourismDestination::where('slug', $slug)
            ->where('status', ContentStatus::PUBLISHED)
            ->firstOrFail();

        // Calculate current capacity status
        $this->destinationService->attachCapacityStatus($destination);

        if ($destination->operational_status === OperationalStatus::CLOSED) {
            return redirect()
                ->route('destinasi.show', $slug)
                ->with('error', 'Registrasi tidak dapat dilakukan karena destinasi wisata sedang ditutup.');
        }

        if ($destination->capacity_status['percentage'] >= 100) {
            return redirect()
                ->route('destinasi.show', $slug)
                ->with('error', 'Registrasi tidak dapat dilakukan karena kapasitas kunjungan hari ini telah penuh.');
        }

        return view('visitor.register', compact('destination'));
    }

    /**
     * Store a new visitor registration.
     */
    public function store(StoreVisitorRegistrationRequest $request, string $slug)
    {
        $destination = TourismDestination::where('slug', $slug)
            ->where('status', ContentStatus::PUBLISHED)
            ->firstOrFail();

        if ($destination->operational_status === OperationalStatus::CLOSED) {
            return redirect()
                ->route('destinasi.show', $slug)
                ->with('error', 'Registrasi tidak dapat dilakukan karena destinasi wisata sedang ditutup.');
        }

        $data = $request->validated();

        // Check capacity limit for the requested date and number of people
        $capacity = $this->registrationService->checkCapacityLimit($destination, $data['visit_date'], $data['number_of_people']);
        if ($capacity['is_full']) {
            return back()
                ->withErrors(['number_of_people' => 'Jumlah pengunjung melebihi kapasitas destinasi yang tersedia untuk tanggal tersebut.'])
                ->withInput();
        }

        $data['tourism_destination_id'] = $destination->id;
        $registration = $this->registrationService->register($data);

        return redirect()
            ->route('visitor.create', $slug)
            ->with('success_registration', $registration);
    }

    /**
     * Show visitor registration history by name.
     */
    public function history(Request $request)
    {
        $searchName = trim($request->input('name', ''));
        $registrations = collect();

        if (!empty($searchName)) {
            // Secure search by visitor name using Eloquent query builder
            $registrations = VisitorRegistration::with('tourismDestination')
                ->where('visitor_name', 'like', '%' . $searchName . '%')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('visitor.history', compact('registrations', 'searchName'));
    }
}
