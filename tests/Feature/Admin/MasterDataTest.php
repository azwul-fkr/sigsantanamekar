<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Hamlet;
use App\Models\RtRw;
use App\Models\Village;
use App\Models\VillageFacility;
use App\Models\FacilityCategory;
use App\Models\TourismDestination;
use App\Models\VisitorRegistration;
use App\Models\Setting;
use App\Enums\UserRole;
use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Enums\VisitorRegistrationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $officer;
    private Village $village;
    private Hamlet $hamlet;
    private FacilityCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed Roles
        Role::firstOrCreate(['name' => 'administrator']);
        Role::firstOrCreate(['name' => 'tourism_officer']);

        // Create Admin
        $this->admin = User::factory()->create([
            'role' => UserRole::ADMINISTRATOR,
        ]);
        $this->admin->assignRole('administrator');

        // Create Officer
        $this->officer = User::factory()->create([
            'role' => UserRole::TOURISM_OFFICER,
        ]);
        $this->officer->assignRole('tourism_officer');

        // Create base village info
        $this->village = Village::create([
            'village_name' => 'Desa Santanamekar',
            'slug' => 'desa-santanamekar',
            'status' => ContentStatus::PUBLISHED,
            'population' => 6842,
        ]);

        // Create base hamlet
        $this->hamlet = Hamlet::create([
            'village_id' => $this->village->id,
            'hamlet_name' => 'Santana',
            'population' => 1500,
        ]);

        // Create base facility category
        $this->category = FacilityCategory::create([
            'category_name' => 'Kantor Desa',
            'slug' => 'kantor-desa',
        ]);
    }

    /** @test */
    public function guests_cannot_access_master_data()
    {
        $this->get(route('admin.master.village'))->assertRedirect(route('login'));
        $this->get(route('admin.master.hamlet'))->assertRedirect(route('login'));
        $this->get(route('admin.master.rtrw'))->assertRedirect(route('login'));
        $this->get(route('admin.master.resident'))->assertRedirect(route('login'));
    }

    /** @test */
    public function officers_cannot_access_master_data()
    {
        $this->actingAs($this->officer)
            ->get(route('admin.master.village'))
            ->assertStatus(403);

        $this->actingAs($this->officer)
            ->get(route('admin.master.hamlet'))
            ->assertStatus(403);
    }

    /** @test */
    public function administrator_can_access_all_master_data_menus()
    {
        $menus = [
            'admin.master.village',
            'admin.master.hamlet',
            'admin.master.rtrw',
            'admin.master.resident',
            'admin.master.facility',
            'admin.master.destination',
            'admin.master.category',
            'admin.master.feature',
            'admin.master.hours',
            'admin.master.capacity',
            'admin.master.visitor',
            'admin.master.officer',
        ];

        foreach ($menus as $menu) {
            $this->actingAs($this->admin)
                ->get(route($menu))
                ->assertStatus(200);
        }
    }

    /** @test */
    public function administrator_can_crud_hamlets()
    {
        // 1. Store
        $response = $this->actingAs($this->admin)
            ->post(route('admin.master.hamlet.store'), [
                'hamlet_name' => 'Dusun Baru',
                'head_name' => 'Pak Budi',
                'population' => 450,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('hamlets', ['hamlet_name' => 'Dusun Baru']);

        $newHamlet = Hamlet::where('hamlet_name', 'Dusun Baru')->first();

        // 2. Update
        $response = $this->actingAs($this->admin)
            ->put(route('admin.master.hamlet.update', $newHamlet->id), [
                'hamlet_name' => 'Dusun Diperbarui',
                'head_name' => 'Pak Budi edit',
                'population' => 460,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('hamlets', ['hamlet_name' => 'Dusun Diperbarui']);

        // 3. Destroy
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.master.hamlet.destroy', $newHamlet->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('hamlets', ['id' => $newHamlet->id]);
    }

    /** @test */
    public function administrator_can_crud_rtrw()
    {
        // 1. Store
        $response = $this->actingAs($this->admin)
            ->post(route('admin.master.rtrw.store'), [
                'hamlet_id' => $this->hamlet->id,
                'rt_number' => '05',
                'rw_number' => '02',
                'head_name' => 'Pak RT',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('rt_rws', ['rt_number' => '05', 'rw_number' => '02']);

        $newRtRw = RtRw::where('rt_number', '05')->first();

        // 2. Update
        $response = $this->actingAs($this->admin)
            ->put(route('admin.master.rtrw.update', $newRtRw->id), [
                'hamlet_id' => $this->hamlet->id,
                'rt_number' => '06',
                'rw_number' => '02',
                'head_name' => 'Pak RT Baru',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('rt_rws', ['rt_number' => '06']);

        // 3. Destroy
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.master.rtrw.destroy', $newRtRw->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('rt_rws', ['id' => $newRtRw->id]);
    }

    /** @test */
    public function administrator_can_update_resident_statistics()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.master.resident.update'), [
                'total_population' => 7000,
                'total_kk' => 1800,
                'hamlet_population' => [
                    $this->hamlet->id => 1600,
                ]
            ]);

        $response->assertRedirect();
        $this->assertEquals(7000, Village::first()->population);
        $this->assertEquals(1800, Setting::where('key', 'total_kk')->first()->value);
        $this->assertEquals(1600, $this->hamlet->refresh()->population);
    }
}
