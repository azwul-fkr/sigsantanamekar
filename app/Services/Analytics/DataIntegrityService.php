<?php

namespace App\Services\Analytics;

use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Enums\UserRole;
use App\Enums\VisitorRegistrationStatus;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Hamlet;
use App\Models\MapLayer;
use App\Models\News;
use App\Models\RtRw;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\TourismDestination;
use App\Models\User;
use App\Models\Village;
use App\Models\FacilityCategory;
use App\Models\VillageFacility;
use App\Models\VisitorRegistration;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DataIntegrityService
{
    public function getGlobalSnapshot(): array
    {
        $village = Village::query()->where('status', ContentStatus::PUBLISHED)->first()
            ?? Village::query()->first();

        return [
            'village' => $village,
            'total_population' => (int) ($village?->population ?? 0),
            'total_kk' => $this->settingInt('total_kk'),
            'total_rt' => RtRw::query()->distinct('rt_number')->count('rt_number'),
            'total_rw' => RtRw::query()->distinct('rw_number')->count('rw_number'),
            'total_hamlets' => Hamlet::query()->count(),
            'total_facility_categories' => FacilityCategory::query()
                ->whereHas('villageFacilities')
                ->count(),
            'total_facilities' => VillageFacility::query()->count(),
            'total_registrations' => VisitorRegistration::query()->count(),
            'total_checkins' => VisitorRegistration::query()
                ->where('status', VisitorRegistrationStatus::APPROVED)
                ->count(),
            'total_visitors' => VisitorRegistration::query()
                ->where('status', VisitorRegistrationStatus::APPROVED)
                ->sum('number_of_people'),
            'total_destinations' => TourismDestination::query()
                ->where('status', ContentStatus::PUBLISHED)
                ->count(),
            'active_destinations' => TourismDestination::query()
                ->where('status', ContentStatus::PUBLISHED)
                ->where('operational_status', OperationalStatus::OPEN)
                ->count(),
            'total_news' => News::query()->where('status', ContentStatus::PUBLISHED)->count(),
            'total_galleries' => Gallery::query()->where('status', ContentStatus::PUBLISHED)->count(),
            'total_agendas' => Agenda::query()->where('status', 'published')->count(),
            'total_announcements' => Announcement::query()->where('status', 'published')->count(),
            'total_faqs' => Faq::query()->count(),
            'total_testimonials' => Testimonial::query()->where('status', 'published')->count(),
            'total_banners' => Banner::query()->where('is_active', true)->count(),
            'admin_count' => User::query()->where('role', UserRole::ADMINISTRATOR)->count(),
            'officer_count' => User::query()->where('role', UserRole::TOURISM_OFFICER)->count(),
            'total_users' => User::query()->count(),
            'total_map_layers' => MapLayer::query()->count(),
            'boundary_polygons_count' => MapLayer::query()->where('layer_type', 'polygon')->count(),
            'trekking_paths_count' => MapLayer::query()->where('layer_type', 'polyline')->count(),
            'marker_count' => $this->markerCount(),
        ];
    }

    public function getVisitorReport(Carbon $startDate, Carbon $endDate, ?string $destinationId = null, ?string $status = null): array
    {
        $registrations = $this->visitorPeriodQuery($startDate, $endDate, $destinationId, $status)
            ->with(['tourismDestination', 'visitorValidation'])
            ->get();

        $approved = $registrations->where('status', VisitorRegistrationStatus::APPROVED);
        $destinationStats = $this->destinationVisitorStats($startDate, $endDate, $destinationId, $status);

        return [
            'registrations' => $registrations,
            'total_registrations' => $registrations->count(),
            'total_checkins' => $approved->count(),
            'total_canceled' => $registrations
                ->whereIn('status', [VisitorRegistrationStatus::REJECTED, VisitorRegistrationStatus::EXPIRED])
                ->count(),
            'total_visitors' => $approved->sum('number_of_people'),
            'destination_stats' => $destinationStats,
            'top_destination' => $destinationStats->first()?->destination_name ?? '-',
            'least_destination' => $destinationStats->count() > 1
                ? $destinationStats->last()?->destination_name
                : ($destinationStats->first()?->destination_name ?? '-'),
            'chart' => $this->chartFromRegistrations($registrations, $startDate, $endDate),
        ];
    }

    public function registrationsForPeriod(Carbon $startDate, Carbon $endDate, ?string $destinationId = null, ?string $status = null): Collection
    {
        return $this->visitorPeriodQuery($startDate, $endDate, $destinationId, $status)
            ->with(['tourismDestination', 'visitorValidation.validatedBy'])
            ->orderBy('visit_date', 'asc')
            ->get();
    }

    public function visitorMetricsForDate(Carbon $date): array
    {
        $report = $this->getVisitorReport(
            $date->copy()->startOfDay(),
            $date->copy()->endOfDay()
        );

        return [
            'registrations' => $report['total_registrations'],
            'checkins' => $report['total_checkins'],
            'visitors' => $report['total_visitors'],
            'pending_visitors' => $report['registrations']
                ->where('status', VisitorRegistrationStatus::PENDING)
                ->sum('number_of_people'),
            'rejected' => $report['registrations']
                ->where('status', VisitorRegistrationStatus::REJECTED)
                ->count(),
        ];
    }

    public function approvedVisitorsBetween(Carbon $startDate, Carbon $endDate): int
    {
        return VisitorRegistration::query()
            ->where('status', VisitorRegistrationStatus::APPROVED)
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->sum('number_of_people');
    }

    public function destinationVisitorStats(Carbon $startDate, Carbon $endDate, ?string $destinationId = null, ?string $status = null): Collection
    {
        return VisitorRegistration::query()
            ->select(
                'tourism_destinations.destination_name',
                DB::raw('SUM(visitor_registrations.number_of_people) as total_people')
            )
            ->join('tourism_destinations', 'visitor_registrations.tourism_destination_id', '=', 'tourism_destinations.id')
            ->where('visitor_registrations.status', $status ?: VisitorRegistrationStatus::APPROVED)
            ->whereBetween('visitor_registrations.visit_date', [$startDate, $endDate])
            ->when($destinationId, fn (Builder $query) => $query->where('visitor_registrations.tourism_destination_id', $destinationId))
            ->groupBy('tourism_destinations.id', 'tourism_destinations.destination_name')
            ->orderBy('total_people', 'desc')
            ->get();
    }

    public function chartFromRegistrations(Collection $registrations, Carbon $startDate, Carbon $endDate): array
    {
        $diffDays = (int) $startDate->diffInDays($endDate);
        $categories = [];
        $registrationCounts = [];
        $visitorCounts = [];

        if ($diffDays <= 15) {
            for ($i = 0; $i <= $diffDays; $i++) {
                $date = $startDate->copy()->addDays($i);
                $dateStr = $date->toDateString();
                $dayRegs = $registrations->filter(fn ($registration) => $registration->visit_date->toDateString() === $dateStr);

                $categories[] = $date->translatedFormat('d M');
                $registrationCounts[] = $dayRegs->count();
                $visitorCounts[] = $dayRegs->where('status', VisitorRegistrationStatus::APPROVED)->sum('number_of_people');
            }

            return [
                'categories' => $categories,
                'registrations' => $registrationCounts,
                'visitors' => $visitorCounts,
            ];
        }

        $chunkSize = max(1, (int) ceil($diffDays / 8));
        for ($i = 0; $i <= $diffDays; $i += $chunkSize) {
            $chunkStart = $startDate->copy()->addDays($i);
            $chunkEnd = $chunkStart->copy()->addDays($chunkSize - 1);

            if ($chunkEnd->gt($endDate)) {
                $chunkEnd = $endDate->copy();
            }

            $chunkRegs = $registrations->filter(fn ($registration) => $registration->visit_date->gte($chunkStart)
                && $registration->visit_date->lte($chunkEnd));

            $categories[] = $chunkStart->format('d M') . '-' . $chunkEnd->format('d M');
            $registrationCounts[] = $chunkRegs->count();
            $visitorCounts[] = $chunkRegs->where('status', VisitorRegistrationStatus::APPROVED)->sum('number_of_people');
        }

        return [
            'categories' => $categories,
            'registrations' => $registrationCounts,
            'visitors' => $visitorCounts,
        ];
    }

    public function visitorPeriodQuery(Carbon $startDate, Carbon $endDate, ?string $destinationId = null, ?string $status = null): Builder
    {
        return VisitorRegistration::query()
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->when($destinationId, fn (Builder $query) => $query->where('tourism_destination_id', $destinationId))
            ->when($status, fn (Builder $query) => $query->where('status', $status));
    }

    private function settingInt(string $key): int
    {
        return (int) (Setting::query()->where('key', $key)->value('value') ?? 0);
    }

    private function markerCount(): int
    {
        $destinationMarkers = TourismDestination::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();

        $facilityMarkers = VillageFacility::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();

        return $destinationMarkers + $facilityMarkers;
    }
}
