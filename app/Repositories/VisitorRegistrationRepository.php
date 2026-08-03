<?php

namespace App\Repositories;

use App\Enums\VisitorRegistrationStatus;
use App\Models\VisitorRegistration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VisitorRegistrationRepository
{
    /**
     * Get total number of approved visitors.
     */
    public function getTotalApprovedVisitors(): int
    {
        return VisitorRegistration::where('status', VisitorRegistrationStatus::APPROVED->value)
            ->sum('number_of_people');
    }

    /**
     * Get approved visitors grouped by destination.
     */
    public function getVisitorsByDestination()
    {
        return VisitorRegistration::select(
                'tourism_destinations.destination_name as destination_name',
                DB::raw('SUM(visitor_registrations.number_of_people) as total_visitors')
            )
            ->join('tourism_destinations', 'visitor_registrations.tourism_destination_id', '=', 'tourism_destinations.id')
            ->where('visitor_registrations.status', VisitorRegistrationStatus::APPROVED->value)
            ->groupBy('tourism_destinations.id', 'tourism_destinations.destination_name')
            ->orderBy('total_visitors', 'desc')
            ->get();
    }

    /**
     * Get monthly visitor growth over the last 12 months.
     */
    public function getVisitorsGrowthByMonth()
    {
        // Fetch approved visitor data grouped by month
        $data = VisitorRegistration::select(
                DB::raw("DATE_FORMAT(visit_date, '%Y-%m') as visit_month"),
                DB::raw('SUM(number_of_people) as total_visitors')
            )
            ->where('status', VisitorRegistrationStatus::APPROVED->value)
            ->where('visit_date', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy(DB::raw("DATE_FORMAT(visit_date, '%Y-%m')"))
            ->orderBy('visit_month', 'asc')
            ->get();

        // Fill missing months with 0 to ensure continuous 12-month data
        $result = [];
        for ($i = 11; $i >= 0; $i--) {
            $targetMonth = Carbon::now()->subMonths($i)->format('Y-m');
            $targetMonthLabel = Carbon::now()->subMonths($i)->translatedFormat('F Y');
            
            $match = $data->firstWhere('visit_month', $targetMonth);
            
            $result[] = [
                'month_key' => $targetMonth,
                'month_name' => $targetMonthLabel,
                'total_visitors' => $match ? (int) $match->total_visitors : 0,
            ];
        }

        return collect($result);
    }

    /**
     * Get visitor registrations with filtering, sorting, and pagination.
     */
    public function getFilteredRegistrations(array $filters, int $perPage = 10)
    {
        $search = $filters['search'] ?? null;
        $destinationId = $filters['destination_id'] ?? null;
        $status = $filters['status'] ?? null;
        $date = $filters['date'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';

        // White list sorting columns to avoid SQL injection
        $allowedSorts = ['created_at', 'visit_date', 'visitor_name', 'registration_no', 'number_of_people'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }
        if (!in_array(strtolower($direction), ['asc', 'desc'])) {
            $direction = 'desc';
        }

        return VisitorRegistration::query()
            ->with(['tourismDestination', 'visitorValidation.validatedBy'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('visitor_name', 'like', "%{$search}%")
                      ->orWhere('registration_no', 'like', "%{$search}%")
                      ->orWhere('visitor_phone', 'like', "%{$search}%");
                });
            })
            ->when($destinationId, function ($query, $destinationId) {
                $query->where('tourism_destination_id', $destinationId);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($date, function ($query, $date) {
                $query->whereDate('visit_date', $date);
            })
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a registration by ID with relations.
     */
    public function findWithRelations(string $id): ?VisitorRegistration
    {
        return VisitorRegistration::with(['tourismDestination', 'visitorValidation.validatedBy'])->find($id);
    }
}
