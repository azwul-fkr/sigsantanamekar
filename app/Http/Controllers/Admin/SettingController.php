<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display the System Settings Dashboard.
     */
    public function index(): View
    {
        $keys = [
            'site_name', 'site_description', 'site_keywords', 'site_logo', 'footer_copyright',
            'logo_kabupaten', 'logo_bsi', 'favicon', 'site_institution', 'site_system_name', 'site_tagline',
            'contact_email', 'contact_phone', 'contact_address',
            'social_facebook', 'social_instagram', 'social_twitter', 'social_youtube',
            'map_default_lat', 'map_default_lng', 'map_default_zoom',
            'visitor_registration_enabled', 'visitor_require_validation',
            'qr_default_camera', 'qr_auto_scan', 'qr_scan_timeout', 'qr_external_scanner_enabled', 'qr_scanner_prefix', 'qr_scanner_suffix', 'qr_scan_delay',
            'email_smtp_host', 'email_smtp_port', 'email_smtp_username', 'email_smtp_password', 'email_sender_name', 'email_sender_address',
            'storage_driver', 'maintenance_mode', 'timezone', 'locale'
        ];

        $settings = [];
        $dbSettings = Setting::whereIn('key', $keys)->get()->keyBy('key');

        foreach ($keys as $key) {
            $settings[$key] = $dbSettings->get($key)?->value ?? '';
        }

        // Apply sensible defaults if empty
        $settings['site_name'] = $settings['site_name'] ?: 'ExploreSantanaMekar';
        $settings['map_default_lat'] = $settings['map_default_lat'] ?: '-7.3215';
        $settings['map_default_lng'] = $settings['map_default_lng'] ?: '108.1524';
        $settings['map_default_zoom'] = $settings['map_default_zoom'] ?: '14';
        $settings['qr_default_camera'] = $settings['qr_default_camera'] ?: 'environment';
        $settings['qr_scan_delay'] = $settings['qr_scan_delay'] ?: '800';
        $settings['timezone'] = $settings['timezone'] ?: 'Asia/Jakarta';
        $settings['locale'] = $settings['locale'] ?: 'id';

        $storageInfo = [
            'driver' => config('filesystems.default') ?? 'local',
            'public_path' => public_path('storage'),
            'upload_path' => storage_path('app/public'),
            'is_linked' => file_exists(public_path('storage')) ? 'Aktif (Linked)' : 'Tidak terhubung (Not Linked)',
            'is_writable' => is_writable(storage_path()) ? 'Writable (Aktif)' : 'Protected (Read-Only)',
            'storage_url' => config('app.url') . '/storage',
            'free_space' => 'Tidak tersedia',
        ];

        try {
            $freeBytes = disk_free_space(storage_path());
            if ($freeBytes !== false) {
                $storageInfo['free_space'] = round($freeBytes / (1024 * 1024 * 1024), 2) . ' GB';
            }
        } catch (\Exception $e) {
            // ignore
        }

        return view('admin.settings.index', compact('settings', 'storageInfo'));
    }

    /**
     * Update the system configuration keys.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'site_name'                    => 'nullable|string|max:100',
            'site_description'             => 'nullable|string|max:255',
            'site_keywords'                => 'nullable|string|max:255',
            'site_logo'                    => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
            'footer_copyright'             => 'nullable|string|max:200',
            'logo_kabupaten'               => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
            'logo_bsi'                     => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
            'favicon'                      => 'nullable|image|mimes:png,jpg,jpeg,webp,ico|max:512',
            'site_institution'             => 'nullable|string|max:150',
            'site_system_name'             => 'nullable|string|max:150',
            'site_tagline'                 => 'nullable|string|max:255',
            'contact_email'                => 'nullable|email|max:100',
            'contact_phone'                => 'nullable|string|max:30',
            'contact_address'              => 'nullable|string|max:255',
            'social_facebook'              => 'nullable|string|max:150',
            'social_instagram'             => 'nullable|string|max:150',
            'social_twitter'               => 'nullable|string|max:150',
            'social_youtube'               => 'nullable|string|max:150',
            'map_default_lat'              => 'nullable|numeric|between:-90,90',
            'map_default_lng'              => 'nullable|numeric|between:-180,180',
            'map_default_zoom'             => 'nullable|integer|between:1,20',
            'visitor_registration_enabled' => 'nullable|boolean',
            'visitor_require_validation'   => 'nullable|boolean',
            'qr_default_camera'            => 'nullable|string|in:environment,user',
            'qr_auto_scan'                 => 'nullable|boolean',
            'qr_scan_timeout'              => 'nullable|integer|min:1|max:60',
            'qr_external_scanner_enabled'  => 'nullable|boolean',
            'qr_scanner_prefix'            => 'nullable|string|max:20',
            'qr_scanner_suffix'            => 'nullable|string|max:20',
            'qr_scan_delay'                => 'nullable|integer|min:100|max:5000',
            'email_smtp_host'              => 'nullable|string|max:150',
            'email_smtp_port'              => 'nullable|string|max:10',
            'email_smtp_username'          => 'nullable|string|max:150',
            'email_smtp_password'          => 'nullable|string|max:150',
            'email_sender_name'            => 'nullable|string|max:150',
            'email_sender_address'          => 'nullable|email|max:150',
            'storage_driver'               => 'nullable|string|max:20',
            'maintenance_mode'             => 'nullable|boolean',
            'timezone'                     => 'nullable|string|max:50',
            'locale'                       => 'nullable|string|max:10',
        ]);

        $fileKeys = ['site_logo', 'logo_kabupaten', 'logo_bsi', 'favicon'];
        $inputs = $request->except(array_merge(['_token', '_method'], $fileKeys));

        // Update standard setting keys
        foreach ($inputs as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($value ?? ''), 'group' => 'system', 'type' => 'text']
            );
        }

        // Handle file uploads
        foreach ($fileKeys as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $setting = Setting::where('key', $fileKey)->first();
                if ($setting && $setting->value && str_starts_with($setting->value, '/storage/')) {
                    $oldPath = str_replace('/storage/', '', $setting->value);
                    Storage::disk('public')->delete($oldPath);
                }

                $file = $request->file($fileKey);
                $path = $file->store('branding', 'public');
                $url = '/storage/' . $path;

                Setting::updateOrCreate(
                    ['key' => $fileKey],
                    ['value' => $url, 'group' => 'system', 'type' => 'string']
                );
            }
        }

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Konfigurasi Sistem berhasil diperbarui!',
        ]);
    }
}
