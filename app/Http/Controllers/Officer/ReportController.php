<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\ExportLog;
use App\Models\TourismDestination;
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
     * Display the visitor report summary dashboard.
     */
    public function index(Request $request): View
    {
        // 1. Get dates filter (default: last 30 days)
        $startDateStr = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDateStr = $request->input('end_date', Carbon::now()->toDateString());

        $startDate = Carbon::parse($startDateStr)->startOfDay();
        $endDate = Carbon::parse($endDateStr)->endOfDay();
        $destinationId = $request->input('destination_id');
        $status = $request->input('status');

        $visitorReport = $this->dataIntegrityService->getVisitorReport($startDate, $endDate, $destinationId, $status);

        $totalRegistrations = $visitorReport['total_registrations'];
        $totalCheckIn = $visitorReport['total_checkins'];
        $totalCanceled = $visitorReport['total_canceled'];
        $totalVisitors = $visitorReport['total_visitors'];
        $topDestination = $visitorReport['top_destination'];
        $leastDestination = $visitorReport['least_destination'];
        $chartCategories = $visitorReport['chart']['categories'];
        $chartRegCounts = $visitorReport['chart']['registrations'];
        $chartCheckinCounts = $visitorReport['chart']['visitors'];

        // 6. Fetch all destinations for filters
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();

        // 7. Fetch export history logs
        $exportLogs = ExportLog::with('user')->orderBy('created_at', 'desc')->take(10)->get();

        return view('dashboard.reports.index', compact(
            'totalRegistrations', 'totalCheckIn', 'totalCanceled', 'totalVisitors',
            'topDestination', 'leastDestination', 'destinations', 'exportLogs',
            'chartCategories', 'chartRegCounts', 'chartCheckinCounts',
            'startDateStr', 'endDateStr', 'destinationId', 'status'
        ));
    }

    /**
     * Export visitor registrations report based on filters.
     */
    public function export(Request $request)
    {
        $request->validate([
            'format'         => 'required|in:pdf,excel',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:start_date',
            'destination_id' => 'nullable|exists:tourism_destinations,id',
            'status'         => 'nullable|in:pending,approved,rejected,expired',
        ]);

        $format = $request->input('format');
        $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
        $destinationId = $request->input('destination_id');
        $status = $request->input('status');

        $visitorReport = $this->dataIntegrityService->getVisitorReport($startDate, $endDate, $destinationId, $status);
        $registrations = $this->dataIntegrityService->registrationsForPeriod($startDate, $endDate, $destinationId, $status);
        $destination = $destinationId ? TourismDestination::find($destinationId) : null;
        $officer = auth()->user();
        $printDate = Carbon::now()->translatedFormat('d F Y, H:i');

        $reportMeta = [
            'period'      => $startDate->format('d M Y') . ' s/d ' . $endDate->format('d M Y'),
            'destination' => $destination ? $destination->destination_name : 'Semua Destinasi',
            'status'      => $status ? ucfirst($status) : 'Semua Status',
            'print_date'  => $printDate,
            'officer'     => $officer->name,
            'total_rows'  => $visitorReport['total_registrations'],
            'total_checkins' => $visitorReport['total_checkins'],
            'total_visitors' => $visitorReport['total_visitors'],
            'total_requested_people' => $registrations->sum('number_of_people'),
        ];

        // LOG export event to database
        ExportLog::create([
            'user_id'    => $officer->id,
            'format'     => $format,
            'period'     => $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y'),
            'filters'    => [
                'destination' => $destination ? $destination->destination_name : 'Semua',
                'status'      => $status ? ucfirst($status) : 'Semua',
            ],
            'created_at' => Carbon::now(),
        ]);

        if ($format === 'pdf') {
            return $this->exportToPdf($registrations, $reportMeta);
        }

        return $this->exportToExcel($registrations, $reportMeta);
    }

    /**
     * Export to PDF using Dompdf.
     */
    protected function exportToPdf($registrations, array $meta)
    {
        $pdf = Pdf::loadView('dashboard.reports.pdf', compact('registrations', 'meta'))
            ->setPaper('a4', 'landscape')
            ->setWarnings(false);

        $filename = 'Laporan_Pengunjung_' . Carbon::now()->format('Ymd_His') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Export to Excel using clean HTML spreadsheet output.
     */
    protected function exportToExcel($registrations, array $meta)
    {
        $filename = 'Laporan_Pengunjung_' . Carbon::now()->format('Ymd_His') . '.xls';

        // Render view content to string
        $html = view('dashboard.reports.excel', compact('registrations', 'meta'))->render();

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }
}
