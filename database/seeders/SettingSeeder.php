<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // 1. General & Branding
            ['key' => 'site_name', 'value' => 'ExploreSantanaMekar', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'Platform Smart Tourism Desa Santanamekar berbasis Geographic Information System', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_keywords', 'value' => 'Santanamekar, Desa Wisata, Tasikmalaya, Smart Tourism, GIS', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => '', 'group' => 'general', 'type' => 'text'],
            ['key' => 'footer_copyright', 'value' => '© 2026 ExploreSantanaMekar. All Rights Reserved.', 'group' => 'general', 'type' => 'text'],

            // Branding keys
            ['key' => 'logo_kabupaten', 'value' => '/storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp', 'group' => 'branding', 'type' => 'text'],
            ['key' => 'logo_bsi', 'value' => '/storage/logo/BSI-Explore2026.png', 'group' => 'branding', 'type' => 'text'],
            ['key' => 'favicon', 'value' => '', 'group' => 'branding', 'type' => 'text'],
            ['key' => 'site_institution', 'value' => 'Pemerintah Desa Santanamekar', 'group' => 'branding', 'type' => 'text'],
            ['key' => 'site_system_name', 'value' => 'Smart Tourism GIS Portal', 'group' => 'branding', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Desa Wisata SantanaMekar', 'group' => 'branding', 'type' => 'text'],

            // 2. Kontak & Alamat
            ['key' => 'contact_email', 'value' => 'info@santanamekar.desa.id', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_phone', 'value' => '+62-811-2345-6789', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Jl. Raya Santanamekar No. 1, Desa Santanamekar, Kec. Cisayong, Kab. Tasikmalaya 46153', 'group' => 'contact', 'type' => 'text'],

            // 3. Social Media
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/DesaSantanamekar', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/ExploreStanamekar', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_twitter', 'value' => '', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_youtube', 'value' => '', 'group' => 'social', 'type' => 'text'],

            // 4. Map & GIS Settings
            ['key' => 'map_default_lat', 'value' => '-7.3215', 'group' => 'map', 'type' => 'text'],
            ['key' => 'map_default_lng', 'value' => '108.1524', 'group' => 'map', 'type' => 'text'],
            ['key' => 'map_default_zoom', 'value' => '14', 'group' => 'map', 'type' => 'text'],

            // 5. Visitor Registration Settings
            ['key' => 'visitor_registration_enabled', 'value' => '1', 'group' => 'registration', 'type' => 'boolean'],
            ['key' => 'visitor_require_validation', 'value' => '1', 'group' => 'registration', 'type' => 'boolean'],

            // 6. QR Scanner Configurations
            ['key' => 'qr_default_camera', 'value' => 'environment', 'group' => 'qr_scanner', 'type' => 'text'],
            ['key' => 'qr_auto_scan', 'value' => '1', 'group' => 'qr_scanner', 'type' => 'boolean'],
            ['key' => 'qr_scan_timeout', 'value' => '10', 'group' => 'qr_scanner', 'type' => 'number'],
            ['key' => 'qr_external_scanner_enabled', 'value' => '1', 'group' => 'qr_scanner', 'type' => 'boolean'],
            ['key' => 'qr_scanner_prefix', 'value' => '', 'group' => 'qr_scanner', 'type' => 'text'],
            ['key' => 'qr_scanner_suffix', 'value' => '', 'group' => 'qr_scanner', 'type' => 'text'],
            ['key' => 'qr_scan_delay', 'value' => '800', 'group' => 'qr_scanner', 'type' => 'number'],

            // 7. Email Configurations
            ['key' => 'email_smtp_host', 'value' => 'smtp.gmail.com', 'group' => 'email', 'type' => 'text'],
            ['key' => 'email_smtp_port', 'value' => '587', 'group' => 'email', 'type' => 'text'],
            ['key' => 'email_smtp_username', 'value' => '', 'group' => 'email', 'type' => 'text'],
            ['key' => 'email_smtp_password', 'value' => '', 'group' => 'email', 'type' => 'text'],
            ['key' => 'email_sender_name', 'value' => 'ExploreSantanaMekar', 'group' => 'email', 'type' => 'text'],
            ['key' => 'email_sender_address', 'value' => 'noreply@santanamekar.desa.id', 'group' => 'email', 'type' => 'text'],

            // 8. Storage & System
            ['key' => 'storage_driver', 'value' => 'local', 'group' => 'system', 'type' => 'text'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'system', 'type' => 'boolean'],
            ['key' => 'timezone', 'value' => 'Asia/Jakarta', 'group' => 'system', 'type' => 'text'],
            ['key' => 'locale', 'value' => 'id', 'group' => 'system', 'type' => 'text'],

            // Village Statistics
            ['key' => 'total_rt', 'value' => '24', 'group' => 'village_stats', 'type' => 'number'],
            ['key' => 'total_rw', 'value' => '6', 'group' => 'village_stats', 'type' => 'number'],
            ['key' => 'total_kk', 'value' => '1742', 'group' => 'village_stats', 'type' => 'number'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
