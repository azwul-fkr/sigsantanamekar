<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\VillageFacility;
use App\Models\FacilityCategory;
use App\Models\MapLayer;
use App\Models\Setting;
use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Role;
use Tests\TestCase;

class GisManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $officer;
    private FacilityCategory $category;
    private MapLayer $layer;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed Roles
        Role::firstOrCreate(['name' => 'administrator']);
        Role::firstOrCreate(['name' => 'tourism_officer']);

        // Create Users
        $this->admin = User::factory()->create([
            'role' => UserRole::ADMINISTRATOR,
        ]);
        $this->admin->assignRole('administrator');

        $this->officer = User::factory()->create([
            'role' => UserRole::TOURISM_OFFICER,
        ]);
        $this->officer->assignRole('tourism_officer');

        // Create base models
        $this->category = FacilityCategory::create([
            'category_name' => 'Kantor Desa',
            'description'   => 'Kantor pelayanan desa',
            'icon'          => 'account_balance',
        ]);

        $this->layer = MapLayer::create([
            'layer_name'   => 'Batas Administrasi Desa',
            'layer_type'   => 'polygon',
            'geojson_data' => '{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": []}}',
            'color_code'   => '#1E3A8A',
            'is_active'    => true,
        ]);
    }

    public function test_guests_cannot_access_gis_management()
    {
        $this->get(route('admin.gis.category'))->assertRedirect(route('login'));
        $this->get(route('admin.gis.layer'))->assertRedirect(route('login'));
        $this->get(route('admin.gis.boundary'))->assertRedirect(route('login'));
        $this->get(route('admin.gis.path'))->assertRedirect(route('login'));
        $this->get(route('admin.gis.settings'))->assertRedirect(route('login'));
    }

    public function test_officers_cannot_access_gis_management()
    {
        $this->actingAs($this->officer)->get(route('admin.gis.category'))->assertStatus(403);
        $this->actingAs($this->officer)->get(route('admin.gis.layer'))->assertStatus(403);
        $this->actingAs($this->officer)->get(route('admin.gis.boundary'))->assertStatus(403);
        $this->actingAs($this->officer)->get(route('admin.gis.path'))->assertStatus(403);
        $this->actingAs($this->officer)->get(route('admin.gis.settings'))->assertStatus(403);
    }

    public function test_administrator_can_access_all_gis_menus()
    {
        $this->actingAs($this->admin)->get(route('admin.gis.category'))->assertOk()->assertViewIs('admin.gis.category');
        $this->actingAs($this->admin)->get(route('admin.gis.layer'))->assertOk()->assertViewIs('admin.gis.layer');
        $this->actingAs($this->admin)->get(route('admin.gis.boundary'))->assertOk()->assertViewIs('admin.gis.boundary');
        $this->actingAs($this->admin)->get(route('admin.gis.path'))->assertOk()->assertViewIs('admin.gis.path');
        $this->actingAs($this->admin)->get(route('admin.gis.settings'))->assertOk()->assertViewIs('admin.gis.settings');
    }

    public function test_administrator_can_crud_categories()
    {
        // 1. Create
        $response = $this->actingAs($this->admin)->post(route('admin.gis.category.store'), [
            'category_name' => 'Sekolah Menengah',
            'icon'          => 'school',
            'description'   => 'Sekolah tingkat SMP / SMA',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('facility_categories', ['category_name' => 'Sekolah Menengah']);

        // 2. Update
        $cat = FacilityCategory::where('category_name', 'Sekolah Menengah')->first();
        $response = $this->actingAs($this->admin)->put(route('admin.gis.category.update', $cat->id), [
            'category_name' => 'Sekolah Menengah Update',
            'icon'          => 'school',
            'description'   => 'Sekolah tingkat SMP / SMA Update',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('facility_categories', ['category_name' => 'Sekolah Menengah Update']);

        // 3. Delete
        $response = $this->actingAs($this->admin)->delete(route('admin.gis.category.destroy', $cat->id));
        $response->assertRedirect();
        $this->assertSoftDeleted('facility_categories', ['id' => $cat->id]);
    }

    public function test_administrator_can_crud_boundaries()
    {
        // 1. Create
        $response = $this->actingAs($this->admin)->post(route('admin.gis.boundary.store'), [
            'layer_name'   => 'Batas Dusun A',
            'layer_type'   => 'polygon',
            'color_code'   => '#FF0000',
            'geojson_data' => '{"type": "Feature"}',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('map_layers', ['layer_name' => 'Batas Dusun A', 'layer_type' => 'polygon']);

        // 2. Update
        $b = MapLayer::where('layer_name', 'Batas Dusun A')->first();
        $response = $this->actingAs($this->admin)->put(route('admin.gis.boundary.update', $b->id), [
            'layer_name'   => 'Batas Dusun A Update',
            'layer_type'   => 'polygon',
            'color_code'   => '#00FF00',
            'geojson_data' => '{"type": "Feature"}',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('map_layers', ['layer_name' => 'Batas Dusun A Update']);

        // 3. Delete
        $response = $this->actingAs($this->admin)->delete(route('admin.gis.boundary.destroy', $b->id));
        $response->assertRedirect();
        $this->assertSoftDeleted('map_layers', ['id' => $b->id]);
    }

    public function test_administrator_can_update_gis_settings()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.gis.settings.update'), [
            'zoom'       => 15,
            'center_lat' => -7.2533,
            'center_lng' => 108.1366,
            'style'      => 'flat',
            'popup'      => 'compact',
        ]);
        $response->assertRedirect();
        
        $this->assertDatabaseHas('settings', ['key' => 'gis_default_zoom', 'value' => '15']);
        $this->assertDatabaseHas('settings', ['key' => 'gis_default_center_lat', 'value' => '-7.2533']);
        $this->assertDatabaseHas('settings', ['key' => 'gis_default_center_lng', 'value' => '108.1366']);
        $this->assertDatabaseHas('settings', ['key' => 'gis_marker_style', 'value' => 'flat']);
        $this->assertDatabaseHas('settings', ['key' => 'gis_popup_settings', 'value' => 'compact']);
    }
}
