<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $officer;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tourism_officer', 'guard_name' => 'web']);

        $this->admin = User::factory()->create([
            'role'  => UserRole::ADMINISTRATOR,
            'email' => 'admin@test.com',
        ]);
        $this->admin->assignRole('administrator');

        $this->officer = User::factory()->create([
            'role'  => UserRole::TOURISM_OFFICER,
            'email' => 'officer@test.com',
        ]);
        $this->officer->assignRole('tourism_officer');
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_officer_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->officer)->get(route('admin.dashboard'))->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.admin');
        
        $response->assertSee('Admin Dashboard');
        $response->assertSee('Total Registrasi');
        $response->assertSee('Total Pengunjung');
        $response->assertSee('Destinasi Wisata');
        $response->assertSee('Total Berita');
        $response->assertSee('Total Galeri');
        $response->assertSee('Pengguna Sistem');
        $response->assertSee('Total Penduduk');
        $response->assertSee('Total Dusun');
        $response->assertSee('Total RT');
        $response->assertSee('Total RW');
        $response->assertSee('Sarana & Prasarana', false);
    }
}
