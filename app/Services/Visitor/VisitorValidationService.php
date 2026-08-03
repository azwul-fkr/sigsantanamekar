<?php

namespace App\Services\Visitor;

use App\Enums\VisitorRegistrationStatus;
use App\Models\VisitorRegistration;
use App\Models\VisitorValidation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VisitorValidationService
{
    /**
     * Check-in a visitor (approve registration).
     *
     * @param VisitorRegistration $registration
     * @param string|null $notes
     * @return VisitorRegistration
     * @throws \Exception
     */
    public function checkIn(VisitorRegistration $registration, ?string $notes = null): VisitorRegistration
    {
        return DB::transaction(function () use ($registration, $notes) {
            // Business Rule: QR Code / Registration can only be validated once
            if ($registration->status === VisitorRegistrationStatus::APPROVED) {
                throw new \Exception('Registrasi ini sudah pernah divalidasi (Sudah Check-in).');
            }

            // Update registration status to approved (Sudah Check-in)
            $registration->update([
                'status' => VisitorRegistrationStatus::APPROVED
            ]);

            // Create validation log
            VisitorValidation::create([
                'visitor_registration_id' => $registration->id,
                'validated_by_user_id' => auth()->id(),
                'validation_notes' => $notes,
            ]);

            Log::info("Visitor checked in successfully", [
                'registration_id' => $registration->id,
                'registration_no' => $registration->registration_no,
                'validated_by' => auth()->id(),
            ]);

            return $registration;
        });
    }

    /**
     * Cancel a visitor registration (reject registration).
     *
     * @param VisitorRegistration $registration
     * @param string|null $notes
     * @return VisitorRegistration
     * @throws \Exception
     */
    public function cancel(VisitorRegistration $registration, ?string $notes = null): VisitorRegistration
    {
        return DB::transaction(function () use ($registration, $notes) {
            // Update registration status to rejected (Dibatalkan)
            $registration->update([
                'status' => VisitorRegistrationStatus::REJECTED
            ]);

            // Create/Update validation log
            VisitorValidation::updateOrCreate(
                ['visitor_registration_id' => $registration->id],
                [
                    'validated_by_user_id' => auth()->id(),
                    'validation_notes' => $notes,
                ]
            );

            Log::info("Visitor registration cancelled/rejected successfully", [
                'registration_id' => $registration->id,
                'registration_no' => $registration->registration_no,
                'validated_by' => auth()->id(),
            ]);

            return $registration;
        });
    }
}
