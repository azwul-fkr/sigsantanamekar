<?php

namespace App\Services\Analytics;

use App\Models\VisitorRegistration;
use App\Services\Tourism\DestinationService;
use Illuminate\Support\Carbon;

class OfficerDashboardService
{
    public function __construct(
        protected DestinationService $destinationService,
        protected DataIntegrityService $dataIntegrityService
    ) {}

    /**
     * Get all dashboard widgets and metrics for the tourism officer.
     */
    public function getDashboardData(): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // 1. Core Metrics (Today vs Yesterday for trends)
        $todayMetrics = $this->dataIntegrityService->visitorMetricsForDate($today);
        $yesterdayMetrics = $this->dataIntegrityService->visitorMetricsForDate($yesterday);

        $registrationsToday = $todayMetrics['registrations'];
        $registrationsYesterday = $yesterdayMetrics['registrations'];
        $regTrend = $this->calculatePercentageTrend($registrationsToday, $registrationsYesterday);

        $checkinsToday = $todayMetrics['visitors'];
        $checkinsYesterday = $yesterdayMetrics['visitors'];
        $checkinTrend = $this->calculatePercentageTrend($checkinsToday, $checkinsYesterday);

        $waitingToday = $todayMetrics['pending_visitors'];
        $waitingYesterday = $yesterdayMetrics['pending_visitors'];
        $waitingTrend = $this->calculatePercentageTrend($waitingToday, $waitingYesterday);

        $rejectedToday = $todayMetrics['rejected'];
        $rejectedYesterday = $yesterdayMetrics['rejected'];
        $rejectedTrend = $this->calculatePercentageTrend($rejectedToday, $rejectedYesterday);

        // 2. Load all destinations with capacity status
        $destinations = $this->destinationService->getAllActiveDestinations();
        
        // Filter out closed ones for crowd ranking
        $openDestinations = $destinations->filter(function ($d) {
            return $d->operational_status !== \App\Enums\OperationalStatus::CLOSED;
        });

        $topCrowded = $openDestinations->sortByDesc('capacity_status.percentage')->first();
        $leastCrowded = $openDestinations->sortBy('capacity_status.percentage')->first();

        // 3. Notifications (Nearly full or fully booked)
        $notifications = [];
        foreach ($destinations as $dest) {
            $cap = $dest->capacity_status;
            if ($cap['percentage'] >= 100) {
                $notifications[] = [
                    'type' => 'danger',
                    'message' => "Destinasi <strong>{$dest->destination_name}</strong> telah mencapai kapasitas penuh hari ini ({$cap['count']}/{$cap['max']} pengunjung).",
                    'time' => 'Baru saja'
                ];
            } elseif ($cap['percentage'] >= 80) {
                $notifications[] = [
                    'type' => 'warning',
                    'message' => "Destinasi <strong>{$dest->destination_name}</strong> hampir penuh ({$cap['count']}/{$cap['max']} pengunjung).",
                    'time' => 'Baru saja'
                ];
            }
        }

        // 4. Recent registrations
        $recentRegistrations = VisitorRegistration::with('tourismDestination')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 5. Daily registrations chart (Last 7 days)
        $chartData = $this->getWeeklyRegistrationChart();

        return [
            'stats' => [
                'registrations_today' => $registrationsToday,
                'registrations_trend' => $regTrend,
                'checkins_today' => $checkinsToday,
                'checkins_trend' => $checkinTrend,
                'waiting_today' => $waitingToday,
                'waiting_trend' => $waitingTrend,
                'rejected_today' => $rejectedToday,
                'rejected_trend' => $rejectedTrend,
            ],
            'destinations' => $destinations,
            'top_crowded' => $topCrowded,
            'least_crowded' => $leastCrowded,
            'notifications' => $notifications,
            'recent_registrations' => $recentRegistrations,
            'chart' => $chartData,
        ];
    }

    /**
     * Get weekly registration chart data.
     */
    protected function getWeeklyRegistrationChart(): array
    {
        $days = [];
        $regCounts = [];
        $checkinCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $days[] = $date->translatedFormat('D');
            
            $metrics = $this->dataIntegrityService->visitorMetricsForDate($date);

            $regCounts[] = $metrics['registrations'];
            $checkinCounts[] = $metrics['visitors'];
        }

        return [
            'categories' => $days,
            'series' => [
                [
                    'name' => 'Registrasi Kunjungan',
                    'data' => $regCounts
                ],
                [
                    'name' => 'Pengunjung Check-in',
                    'data' => $checkinCounts
                ]
            ]
        ];
    }

    /**
     * Helper to calculate percentage trend.
     */
    protected function calculatePercentageTrend(int $today, int $yesterday): array
    {
        if ($yesterday === 0) {
            return [
                'value' => $today > 0 ? 100 : 0,
                'direction' => 'up',
                'label' => $today > 0 ? '+100% dibanding kemarin' : 'Stabil dibanding kemarin'
            ];
        }

        $diff = $today - $yesterday;
        $pct = round(($diff / $yesterday) * 100, 1);

        return [
            'value' => abs($pct),
            'direction' => $pct >= 0 ? 'up' : 'down',
            'label' => ($pct >= 0 ? '+' : '') . $pct . '% dibanding kemarin'
        ];
    }
}
