<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\TourismDestination;
use App\Models\VisitorRegistration;
use App\Repositories\VisitorRegistrationRepository;
use App\Services\Visitor\VisitorValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorValidationController extends Controller
{
    public function __construct(
        protected VisitorRegistrationRepository $registrationRepository,
        protected VisitorValidationService $validationService
    ) {}

    /**
     * Display a listing of visitor registrations with search and filters.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'destination_id', 'status', 'date', 'sort', 'direction']);
        
        $registrations = $this->registrationRepository->getFilteredRegistrations($filters, 10);
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();

        return view('dashboard.validation.index', compact('registrations', 'destinations'));
    }

    /**
     * Render the QR Scanner page.
     *
     * @return View
     */
    public function showScanner(): View
    {
        $qrSettings = \App\Models\Setting::where('group', 'qr_scanner')->pluck('value', 'key')->toArray();
        return view('dashboard.scan.index', compact('qrSettings'));
    }

    /**
     * Handle incoming QR scan key (UUID or registration_no).
     *
     * @param string $key
     * @return RedirectResponse
     */
    public function scan(string $key): RedirectResponse
    {
        $registration = VisitorRegistration::where('id', $key)
            ->orWhere('registration_no', $key)
            ->first();

        if (!$registration) {
            return redirect()->route('officer.validation')->with('error', 'Registrasi tidak ditemukan.');
        }

        return redirect()->route('officer.validation', [
            'search' => $registration->registration_no,
            'auto_open' => 1
        ]);
    }

    /**
     * Check-in a visitor.
     *
     * @param VisitorRegistration $registration
     * @param Request $request
     * @return RedirectResponse
     */
    public function checkIn(VisitorRegistration $registration, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $this->validationService->checkIn($registration, $request->input('notes'));
            
            return back()->with('success', 'Registrasi berhasil divalidasi (Sudah Check-in).');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel a visitor registration.
     *
     * @param VisitorRegistration $registration
     * @param Request $request
     * @return RedirectResponse
     */
    public function cancel(VisitorRegistration $registration, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $this->validationService->cancel($registration, $request->input('notes'));
            
            return back()->with('success', 'Registrasi berhasil dibatalkan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
