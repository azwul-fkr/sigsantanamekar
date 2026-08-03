<?php

namespace Database\Seeders;

use App\Enums\VisitorRegistrationStatus;
use App\Models\TourismDestination;
use App\Models\User;
use App\Models\VisitorRegistration;
use App\Models\VisitorValidation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class VisitorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds exactly 6 demonstration records — 2 Pending, 2 Approved, 1 Rejected, 1 Approved (yesterday).
     * All new data should come from the Visitor Registration form.
     */
    public function run(): void
    {
        $destinations = TourismDestination::all();
        if ($destinations->isEmpty()) {
            return;
        }

        // Get an officer for validation records
        $officer = User::where('email', 'officer@santanamekar.desa.id')->first();
        $officerId = $officer?->id;

        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        // Pick destinations for demo records
        $dest1 = $destinations->where('slug', 'curug-gado-bangkong')->first() ?? $destinations->first();
        $dest2 = $destinations->where('slug', 'curug-batu-blek')->first() ?? $destinations->skip(1)->first() ?? $destinations->first();
        $dest3 = $destinations->where('slug', 'curug-putih')->first() ?? $destinations->skip(2)->first() ?? $destinations->first();

        // ─────────────────────────────────────────────────────────
        // 1. PENDING – Menunggu Kedatangan (hari ini)
        // ─────────────────────────────────────────────────────────
        VisitorRegistration::create([
            'tourism_destination_id' => $dest1->id,
            'registration_no'        => 'REG-' . Carbon::parse($today)->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'visitor_name'           => 'Budi Santoso',
            'visitor_phone'          => '081234567890',
            'visitor_email'          => 'budi.santoso@demo.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Tasikmalaya',
            'notes'                  => 'Kunjungan bersama keluarga',
            'number_of_people'       => 4,
            'visit_date'             => $today,
            'status'                 => VisitorRegistrationStatus::PENDING,
            'qr_code'                => null,
        ]);

        // ─────────────────────────────────────────────────────────
        // 2. PENDING – Menunggu Kedatangan (hari ini)
        // ─────────────────────────────────────────────────────────
        VisitorRegistration::create([
            'tourism_destination_id' => $dest2->id,
            'registration_no'        => 'REG-' . Carbon::parse($today)->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'visitor_name'           => 'Siti Aminah',
            'visitor_phone'          => '082345678901',
            'visitor_email'          => 'siti.aminah@demo.com',
            'gender'                 => 'Perempuan',
            'origin'                 => 'Garut',
            'notes'                  => null,
            'number_of_people'       => 2,
            'visit_date'             => $today,
            'status'                 => VisitorRegistrationStatus::PENDING,
            'qr_code'                => null,
        ]);

        // ─────────────────────────────────────────────────────────
        // 3. APPROVED – Sudah Check-in (hari ini)
        // ─────────────────────────────────────────────────────────
        $reg3 = VisitorRegistration::create([
            'tourism_destination_id' => $dest1->id,
            'registration_no'        => 'REG-' . Carbon::parse($today)->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'visitor_name'           => 'Ahmad Fauzi',
            'visitor_phone'          => '083456789012',
            'visitor_email'          => 'ahmad.fauzi@demo.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Bandung',
            'notes'                  => null,
            'number_of_people'       => 3,
            'visit_date'             => $today,
            'status'                 => VisitorRegistrationStatus::APPROVED,
            'qr_code'                => null,
        ]);

        if ($officerId) {
            VisitorValidation::create([
                'visitor_registration_id' => $reg3->id,
                'validated_by_user_id'    => $officerId,
                'validation_notes'        => 'Registrasi valid, tiket diterima.',
            ]);
        }

        // ─────────────────────────────────────────────────────────
        // 4. APPROVED – Sudah Check-in (hari ini)
        // ─────────────────────────────────────────────────────────
        $reg4 = VisitorRegistration::create([
            'tourism_destination_id' => $dest3->id,
            'registration_no'        => 'REG-' . Carbon::parse($today)->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'visitor_name'           => 'Dewi Lestari',
            'visitor_phone'          => '084567890123',
            'visitor_email'          => 'dewi.lestari@demo.com',
            'gender'                 => 'Perempuan',
            'origin'                 => 'Jakarta',
            'notes'                  => null,
            'number_of_people'       => 5,
            'visit_date'             => $today,
            'status'                 => VisitorRegistrationStatus::APPROVED,
            'qr_code'                => null,
        ]);

        if ($officerId) {
            VisitorValidation::create([
                'visitor_registration_id' => $reg4->id,
                'validated_by_user_id'    => $officerId,
                'validation_notes'        => 'Registrasi valid, tiket diterima.',
            ]);
        }

        // ─────────────────────────────────────────────────────────
        // 5. REJECTED – Dibatalkan (hari ini)
        // ─────────────────────────────────────────────────────────
        $reg5 = VisitorRegistration::create([
            'tourism_destination_id' => $dest2->id,
            'registration_no'        => 'REG-' . Carbon::parse($today)->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'visitor_name'           => 'Eko Prasetyo',
            'visitor_phone'          => '085678901234',
            'visitor_email'          => 'eko.prasetyo@demo.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Ciamis',
            'notes'                  => null,
            'number_of_people'       => 1,
            'visit_date'             => $today,
            'status'                 => VisitorRegistrationStatus::REJECTED,
            'qr_code'                => null,
        ]);

        if ($officerId) {
            VisitorValidation::create([
                'visitor_registration_id' => $reg5->id,
                'validated_by_user_id'    => $officerId,
                'validation_notes'        => 'Data pengunjung tidak dapat diverifikasi.',
            ]);
        }

        // ─────────────────────────────────────────────────────────
        // 6. APPROVED – Check-in kemarin (untuk data historis)
        // ─────────────────────────────────────────────────────────
        $reg6 = VisitorRegistration::create([
            'tourism_destination_id' => $dest1->id,
            'registration_no'        => 'REG-' . Carbon::parse($yesterday)->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'visitor_name'           => 'Mega Utami',
            'visitor_phone'          => '086789012345',
            'visitor_email'          => 'mega.utami@demo.com',
            'gender'                 => 'Perempuan',
            'origin'                 => 'Surabaya',
            'notes'                  => null,
            'number_of_people'       => 2,
            'visit_date'             => $yesterday,
            'status'                 => VisitorRegistrationStatus::APPROVED,
            'qr_code'                => null,
        ]);

        if ($officerId) {
            VisitorValidation::create([
                'visitor_registration_id' => $reg6->id,
                'validated_by_user_id'    => $officerId,
                'validation_notes'        => 'Registrasi valid, tiket diterima.',
            ]);
        }
    }
}
