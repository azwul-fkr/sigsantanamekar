<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\News;
use App\Models\TourismDestination;
use App\Models\VisitorRegistration;
use App\Services\Analytics\DataIntegrityService;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected DataIntegrityService $dataIntegrityService
    ) {}

    /**
     * Display the Administrator global dashboard.
     */
    public function index(): View
    {
        $snapshot = $this->dataIntegrityService->getGlobalSnapshot();

        $totalRegistrations = $snapshot['total_registrations'];
        $totalVisitors = $snapshot['total_visitors'];
        $totalDestinations = $snapshot['total_destinations'];
        $totalNews = $snapshot['total_news'];
        $totalGalleries = $snapshot['total_galleries'];
        $totalUsers = $snapshot['total_users'];
        $totalPopulation = $snapshot['total_population'];
        $totalKK = $snapshot['total_kk'];
        $totalRT = $snapshot['total_rt'];
        $totalRW = $snapshot['total_rw'];
        $totalFacilities = $snapshot['total_facilities'];

        $totalHamlets = $snapshot['total_hamlets'];
        $hamlets = \App\Models\Hamlet::orderBy('hamlet_name', 'asc')->get();
        $facilityCategories = \App\Models\FacilityCategory::withCount('villageFacilities')
            ->orderBy('category_name', 'asc')
            ->get();

        $topDestinations = $this->dataIntegrityService
            ->destinationVisitorStats(Carbon::create(1970, 1, 1)->startOfDay(), now()->endOfDay())
            ->take(3);

        $dashboardVisitorReport = $this->dataIntegrityService->getVisitorReport(
            Carbon::now()->subDays(11)->startOfDay(),
            Carbon::now()->endOfDay()
        );
        $chartCategories = $dashboardVisitorReport['chart']['categories'];
        $chartRegCounts = $dashboardVisitorReport['chart']['registrations'];
        $chartCheckinCounts = $dashboardVisitorReport['chart']['visitors'];

        // 5. Compile recent activity logs dynamically from multiple database sources
        $recentRegistrations = VisitorRegistration::with('tourismDestination')->latest()->take(5)->get();
        $recentNews = News::latest()->take(5)->get();
        $recentDestinations = TourismDestination::latest()->take(5)->get();
        $recentLogs = ActivityLog::with('user')->latest()->take(5)->get();

        $activities = collect();

        // Add registrations/check-ins to list
        foreach ($recentRegistrations as $reg) {
            $isApproved = $reg->status === \App\Enums\VisitorRegistrationStatus::APPROVED;
            $label = $isApproved ? 'Check-in Pengunjung' : 'Registrasi Baru';
            $desc = "{$reg->visitor_name} ({$reg->number_of_people} orang) - " . ($reg->tourismDestination?->destination_name ?? 'Destinasi');
            $icon = $isApproved ? 'check_circle' : 'description';
            $color = $isApproved ? 'text-emerald-500 bg-emerald-50' : 'text-blue-500 bg-blue-50';

            $activities->push([
                'time'  => $reg->created_at,
                'label' => $label,
                'desc'  => $desc,
                'icon'  => $icon,
                'color' => $color,
            ]);
        }

        // Add news posts to list
        foreach ($recentNews as $news) {
            $activities->push([
                'time'  => $news->created_at,
                'label' => 'Berita Baru Dipublikasikan',
                'desc'  => $news->title,
                'icon'  => 'feed',
                'color' => 'text-amber-500 bg-amber-50',
            ]);
        }

        // Add destination updates to list
        foreach ($recentDestinations as $dest) {
            $activities->push([
                'time'  => $dest->created_at,
                'label' => 'Destinasi Wisata Diperbarui',
                'desc'  => $dest->destination_name,
                'icon'  => 'map',
                'color' => 'text-teal-500 bg-teal-50',
            ]);
        }

        // Add admin activity logs to list
        foreach ($recentLogs as $log) {
            $activities->push([
                'time'  => $log->created_at,
                'label' => 'Aktivitas Pengguna',
                'desc'  => ($log->user?->name ?? 'User') . ': ' . $log->action . ' (' . $log->description . ')',
                'icon'  => 'admin_panel_settings',
                'color' => 'text-purple-500 bg-purple-50',
            ]);
        }

        // Sort compiled collection by date and pick latest 8 entries
        $activities = $activities->sortByDesc('time')->take(8);

        return view('dashboard.admin', compact(
            'totalRegistrations', 'totalVisitors', 'totalDestinations',
            'totalNews', 'totalGalleries', 'totalUsers', 'topDestinations',
            'chartCategories', 'chartRegCounts', 'chartCheckinCounts',
            'activities', 'totalPopulation', 'totalKK', 'totalRT', 'totalRW',
            'totalHamlets', 'hamlets', 'totalFacilities', 'facilityCategories'
        ));
    }
}
