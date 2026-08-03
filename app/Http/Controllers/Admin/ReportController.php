<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExportLog;
use App\Models\TourismDestination;
use App\Models\User;
use App\Services\Analytics\DataIntegrityService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected DataIntegrityService $dataIntegrityService
    ) {}

    /**
     * Display the Global Administrator Report dashboard.
     */
    public function index(Request $request): View
    {
        // 1. Date Period Filter (default: last 30 days)
        $startDateStr = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDateStr = $request->input('end_date', Carbon::now()->toDateString());

        $startDate = Carbon::parse($startDateStr)->startOfDay();
        $endDate = Carbon::parse($endDateStr)->endOfDay();

        $module = $request->input('module', 'all');
        $destinationId = $request->input('destination_id');
        $userId = $request->input('user_id');

        $visitorReport = $this->dataIntegrityService->getVisitorReport($startDate, $endDate, $destinationId);
        $snapshot = $this->dataIntegrityService->getGlobalSnapshot();

        $totalRegistrations = $visitorReport['total_registrations'];
        $totalCheckIn = $visitorReport['total_checkins'];
        $totalCanceled = $visitorReport['total_canceled'];
        $totalVisitors = $visitorReport['total_visitors'];

        // 3. Destination Stats
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();
        $totalDestinations = $snapshot['total_destinations'];
        $activeDestinations = $snapshot['active_destinations'];
        $topDestination = $visitorReport['top_destination'];

        // 4. Content Stats
        $newsCount = $snapshot['total_news'];
        $galleryCount = $snapshot['total_galleries'];
        $eventCount = $snapshot['total_agendas'];
        $bannerCount = $snapshot['total_banners'];
        $announcementCount = $snapshot['total_announcements'];
        $testimonialCount = $snapshot['total_testimonials'];
        $faqCount = $snapshot['total_faqs'];
        $totalContent = $newsCount + $galleryCount + $eventCount;

        // 5. User Stats
        $usersQuery = User::query();
        if ($userId) {
            $usersQuery->where('id', $userId);
        }
        $users = $usersQuery->get();
        $adminCount = $snapshot['admin_count'];
        $officerCount = $snapshot['officer_count'];
        $totalUsers = $snapshot['total_users'];

        // 6. GIS Stats
        $totalMapLayers = $snapshot['total_map_layers'];
        $boundaryPolygonsCount = $snapshot['boundary_polygons_count'];
        $trekkingPathsCount = $snapshot['trekking_paths_count'];
        $facilityCount = $snapshot['total_facilities'];

        $chartCategories = $visitorReport['chart']['categories'];
        $chartRegCounts = $visitorReport['chart']['registrations'];
        $chartVisitorCounts = $visitorReport['chart']['visitors'];

        // 8. System Export Activity Log
        $exportLogs = ExportLog::with('user')->orderBy('created_at', 'desc')->take(15)->get();

        return view('admin.reports.index', compact(
            'totalRegistrations', 'totalCheckIn', 'totalCanceled', 'totalVisitors',
            'totalDestinations', 'activeDestinations', 'topDestination',
            'newsCount', 'galleryCount', 'eventCount', 'bannerCount', 'announcementCount', 'testimonialCount', 'faqCount', 'totalContent',
            'adminCount', 'officerCount', 'totalUsers', 'users',
            'totalMapLayers', 'boundaryPolygonsCount', 'trekkingPathsCount', 'facilityCount',
            'destinations', 'exportLogs',
            'chartCategories', 'chartRegCounts', 'chartVisitorCounts',
            'startDateStr', 'endDateStr', 'module', 'destinationId', 'userId'
        ));
    }

    /**
     * Export Global Administrator Report (PDF or Excel).
     */
    public function export(Request $request)
    {
        $request->validate([
            'format'         => 'required|in:pdf,excel',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:start_date',
            'module'         => 'nullable|string',
            'destination_id' => 'nullable|exists:tourism_destinations,id',
            'user_id'        => 'nullable|exists:users,id',
        ]);

        $format = $request->input('format');
        $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
        $module = $request->input('module', 'all');
        $destinationId = $request->input('destination_id');
        $userId = $request->input('user_id');

        $visitorReport = $this->dataIntegrityService->getVisitorReport($startDate, $endDate, $destinationId);
        $registrations = $this->dataIntegrityService->registrationsForPeriod($startDate, $endDate, $destinationId);
        $destination = $destinationId ? TourismDestination::find($destinationId) : null;
        $admin = auth()->user();
        $printDate = Carbon::now()->translatedFormat('d F Y, H:i');

        $reportMeta = [
            'period'         => $startDate->format('d M Y') . ' s/d ' . $endDate->format('d M Y'),
            'module'         => strtoupper($module),
            'destination'    => $destination ? $destination->destination_name : 'Semua Destinasi',
            'status'         => 'Semua Status',
            'print_date'     => $printDate,
            'officer'        => $admin->name,
            'total_rows'     => $visitorReport['total_registrations'],
            'total_checkins' => $visitorReport['total_checkins'],
            'total_visitors' => $visitorReport['total_visitors'],
            'total_requested_people' => $registrations->sum('number_of_people'),
        ];

        // LOG export event to database
        ExportLog::create([
            'user_id'    => $admin->id,
            'format'     => $format,
            'period'     => $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y'),
            'filters'    => [
                'module'      => strtoupper($module),
                'destination' => $destination ? $destination->destination_name : 'Semua',
            ],
            'created_at' => Carbon::now(),
        ]);

        if ($format === 'pdf') {
            return $this->exportToPdf($registrations, $reportMeta);
        }

        return $this->exportToExcel($registrations, $reportMeta);
    }

    protected function exportToPdf($registrations, array $meta)
    {
        $pdf = Pdf::loadView('dashboard.reports.pdf', compact('registrations', 'meta'))
            ->setPaper('a4', 'landscape')
            ->setWarnings(false);

        $filename = 'Laporan_Global_Admin_' . Carbon::now()->format('Ymd_His') . '.pdf';
        return $pdf->download($filename);
    }

    protected function exportToExcel($registrations, array $meta)
    {
        $filename = 'Laporan_Global_Admin_' . Carbon::now()->format('Ymd_His') . '.xls';
        $html = view('dashboard.reports.excel', compact('registrations', 'meta'))->render();

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }
}
