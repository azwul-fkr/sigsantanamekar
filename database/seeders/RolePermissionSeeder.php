<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // =============================================
        // Define Permissions
        // =============================================
        $permissions = [
            // Village
            'view_village', 'update_village',

            // Hamlet
            'view_hamlet', 'create_hamlet', 'update_hamlet', 'delete_hamlet',

            // Tourism Destination
            'view_tourism_destination', 'create_tourism_destination',
            'update_tourism_destination', 'delete_tourism_destination',
            'publish_tourism_destination', 'archive_tourism_destination',

            // Destination Gallery
            'view_destination_gallery', 'create_destination_gallery',
            'update_destination_gallery', 'delete_destination_gallery',

            // GIS / Map Layer
            'view_map_layer', 'create_map_layer', 'update_map_layer', 'delete_map_layer',

            // Village Facility
            'view_village_facility', 'create_village_facility',
            'update_village_facility', 'delete_village_facility',

            // News
            'view_news', 'create_news', 'update_news', 'delete_news',
            'publish_news', 'archive_news',

            // Gallery
            'view_gallery', 'create_gallery', 'update_gallery', 'delete_gallery',

            // User Management
            'view_user', 'create_user', 'update_user', 'delete_user',

            // Visitor Registration
            'view_visitor_registration',
            'approve_visitor_registration', 'reject_visitor_registration',

            // Reports
            'export_report',

            // Settings
            'update_settings',

            // Logs
            'view_activity_log', 'view_audit_trail',

            // Analytics
            'view_website_analytics',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
        }

        // =============================================
        // Create Roles
        // =============================================
        $administrator = Role::firstOrCreate(
            ['name' => 'administrator'],
            ['guard_name' => 'web']
        );

        $tourismOfficer = Role::firstOrCreate(
            ['name' => 'tourism_officer'],
            ['guard_name' => 'web']
        );

        // =============================================
        // Assign Permissions to Roles
        // =============================================

        // Administrator: all permissions
        $administrator->syncPermissions(Permission::all());

        // Tourism Officer: limited permissions
        $tourismOfficer->syncPermissions([
            'view_village',
            'view_hamlet',
            'view_tourism_destination',
            'view_destination_gallery',
            'view_map_layer',
            'view_village_facility',
            'view_news',
            'view_gallery',
            'view_visitor_registration',
            'approve_visitor_registration',
            'reject_visitor_registration',
            'export_report',
            'view_website_analytics',
        ]);
    }
}
