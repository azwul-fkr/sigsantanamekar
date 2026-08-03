<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Order matters:
     * 1. Roles & Permissions must be seeded first (no dependencies)
     * 2. Users depend on roles
     * 3. Village data (standalone)
     * 4. Tourism data depends on nothing
     * 5. Content (News, Gallery)
     * 6. Settings
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            VillageSeeder::class,
            TourismSeeder::class,
            VisitorSeeder::class,
            ContentSeeder::class,
            SettingSeeder::class,
            MapLayerSeeder::class,
        ]);
    }
}
