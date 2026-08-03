<?php

namespace App\Services\Visitor;

use App\Models\VisitorRegistration;
use App\Enums\VisitorRegistrationStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class VisitorRegistrationService
{
    /**
     * Register a new visitor for a tourism destination.
     */
    public function register(array $data): VisitorRegistration
    {
        return DB::transaction(function () use ($data) {
            // Generate registration number
            $visitDate = Carbon::parse($data['visit_date']);
            $registrationNo = 'REG-' . $visitDate->format('Ymd') . '-' . strtoupper(Str::random(6));

            // Ensure uniqueness of registration number
            while (VisitorRegistration::where('registration_no', $registrationNo)->exists()) {
                $registrationNo = 'REG-' . $visitDate->format('Ymd') . '-' . strtoupper(Str::random(6));
            }

            // Create registration
            $registration = VisitorRegistration::create([
                'tourism_destination_id' => $data['tourism_destination_id'],
                'registration_no' => $registrationNo,
                'visitor_name' => $data['visitor_name'],
                'visitor_phone' => $data['visitor_phone'],
                'visitor_email' => $data['visitor_email'] ?? null,
                'gender' => $data['gender'],
                'origin' => $data['origin'],
                'notes' => $data['notes'] ?? null,
                'number_of_people' => $data['number_of_people'],
                'visit_date' => $data['visit_date'],
                'status' => VisitorRegistrationStatus::PENDING,
                'qr_code' => null,
            ]);

            // Automatically generate QR Code and save to storage
            try {
                $verifyUrl = url('/officer/registrations/' . $registration->id);
                $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($verifyUrl);
                
                // Fetch the QR code image content
                $response = \Illuminate\Support\Facades\Http::timeout(10)->get($qrUrl);
                if ($response->successful()) {
                    $filePath = 'qrcodes/' . $registration->registration_no . '.png';
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $response->body());
                    $registration->update(['qr_code' => $filePath]);
                }
            } catch (\Exception $e) {
                Log::warning("Could not save QR code to storage, using fallback: " . $e->getMessage());
            }

            Log::info("Visitor registered successfully", [
                'registration_id' => $registration->id,
                'registration_no' => $registration->registration_no,
                'visitor_name' => $registration->visitor_name,
                'tourism_destination_id' => $registration->tourism_destination_id,
            ]);

            return $registration;
        });
    }

    /**
     * Check if capacity is full for a specific destination and date.
     */
    public function checkCapacityLimit(\App\Models\TourismDestination $destination, string $date, int $requestingPeople = 0): array
    {
        $todayCount = VisitorRegistration::where('tourism_destination_id', $destination->id)
            ->where('visit_date', $date)
            ->where('status', VisitorRegistrationStatus::APPROVED)
            ->sum('number_of_people');

        $isFull = ($todayCount + $requestingPeople) > $destination->capacity_limit;

        return [
            'today_count' => $todayCount,
            'capacity_limit' => $destination->capacity_limit,
            'is_full' => $isFull,
        ];
    }
}
