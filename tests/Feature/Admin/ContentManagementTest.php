<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Banner;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Role;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $officer;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Create roles and users
        $adminRole = Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        $officerRole = Role::firstOrCreate(['name' => 'tourism_officer', 'guard_name' => 'web']);

        $this->admin = User::factory()->create([
            'role' => \App\Enums\UserRole::ADMINISTRATOR,
        ]);
        $this->admin->assignRole($adminRole);

        $this->officer = User::factory()->create([
            'role' => \App\Enums\UserRole::TOURISM_OFFICER,
        ]);
        $this->officer->assignRole($officerRole);
    }

    /** @test */
    public function test_guests_cannot_access_content_management_routes()
    {
        $this->get(route('admin.content.banner'))->assertRedirect(route('login'));
        $this->get(route('admin.content.hero'))->assertRedirect(route('login'));
        $this->get(route('admin.content.news'))->assertRedirect(route('login'));
    }

    /** @test */
    public function test_officers_cannot_access_content_management_routes()
    {
        $this->actingAs($this->officer);

        $this->get(route('admin.content.banner'))->assertStatus(403);
        $this->get(route('admin.content.hero'))->assertStatus(403);
        $this->get(route('admin.content.news'))->assertStatus(403);
    }

    /** @test */
    public function test_admins_can_access_content_management_pages()
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.content.banner'))->assertStatus(200);
        $this->get(route('admin.content.hero'))->assertStatus(200);
        $this->get(route('admin.content.news'))->assertStatus(200);
        $this->get(route('admin.content.gallery'))->assertStatus(200);
        $this->get(route('admin.content.event'))->assertStatus(200);
        $this->get(route('admin.content.announcement'))->assertStatus(200);
        $this->get(route('admin.content.faq'))->assertStatus(200);
        $this->get(route('admin.content.testimonial'))->assertStatus(200);
    }

    /** @test */
    public function test_admins_can_manage_banners()
    {
        $this->actingAs($this->admin);

        // Store
        $file = UploadedFile::fake()->image('banner1.jpg');
        $response = $this->post(route('admin.content.banner.store'), [
            'title' => 'Banner Promo',
            'subtitle' => 'Promo Diskon Tiket',
            'image' => $file,
            'cta_text' => 'Beli',
            'cta_link' => '/tiket',
            'is_active' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('banners', [
            'title' => 'Banner Promo',
            'subtitle' => 'Promo Diskon Tiket',
        ]);

        $banner = Banner::first();
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $banner->image_path));

        // Update
        $file2 = UploadedFile::fake()->image('banner2.jpg');
        $response = $this->put(route('admin.content.banner.update', $banner), [
            'title' => 'Banner Promo Updated',
            'subtitle' => 'Promo Diskon Tiket Baru',
            'image' => $file2,
            'cta_text' => 'Beli Sekarang',
            'cta_link' => '/tiket-baru',
            'is_active' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('banners', [
            'title' => 'Banner Promo Updated',
        ]);
        Storage::disk('public')->assertMissing(str_replace('/storage/', '', $banner->image_path));

        // Destroy
        $response = $this->delete(route('admin.content.banner.destroy', $banner));
        $response->assertRedirect();
        $this->assertSoftDeleted('banners', ['id' => $banner->id]);
    }

    /** @test */
    public function test_admins_cannot_activate_more_than_5_banners()
    {
        $this->actingAs($this->admin);

        // Seed 5 active banners
        for ($i = 0; $i < 5; $i++) {
            Banner::create([
                'title' => 'Banner ' . $i,
                'image_path' => '/storage/banners/test.jpg',
                'is_active' => true,
            ]);
        }

        $file = UploadedFile::fake()->image('banner6.jpg');
        $response = $this->post(route('admin.content.banner.store'), [
            'title' => 'Banner Ke-6',
            'image' => $file,
            'is_active' => '1',
        ]);

        $response->assertSessionHasErrors('is_active');
        $this->assertDatabaseMissing('banners', [
            'title' => 'Banner Ke-6',
        ]);
    }

    /** @test */
    public function test_admins_can_manage_hero_section_settings()
    {
        $this->actingAs($this->admin);

        $file = UploadedFile::fake()->image('hero.jpg');
        $response = $this->post(route('admin.content.hero.update'), [
            'title' => 'Hero Baru',
            'description' => 'Deskripsi Hero Baru',
            'background' => $file,
            'cta_text' => 'Pelajari',
            'cta_link' => '/about',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('settings', ['key' => 'hero_title', 'value' => 'Hero Baru']);
        $this->assertDatabaseHas('settings', ['key' => 'hero_description', 'value' => 'Deskripsi Hero Baru']);
    }

    /** @test */
    public function test_admins_can_manage_news()
    {
        $this->actingAs($this->admin);

        $file = UploadedFile::fake()->image('news.jpg');
        $response = $this->post(route('admin.content.news.store'), [
            'title' => 'Wisata Alam Baru Santanamekar',
            'excerpt' => 'Wisata alam baru di desa santanamekar resmi dibuka.',
            'content' => 'Konten lengkap artikel berita desa santanamekar yang sangat asri.',
            'image' => $file,
            'status' => 'published',
            'published_at' => now()->toDateTimeString(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('news', [
            'title' => 'Wisata Alam Baru Santanamekar',
            'slug' => 'wisata-alam-baru-santanamekar',
        ]);

        $news = News::first();

        // Update
        $response = $this->put(route('admin.content.news.update', $news), [
            'title' => 'Wisata Alam Baru Santanamekar Updated',
            'excerpt' => 'Wisata alam baru di desa santanamekar resmi dibuka.',
            'content' => 'Konten lengkap artikel berita desa santanamekar yang sangat asri.',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('news', [
            'title' => 'Wisata Alam Baru Santanamekar Updated',
        ]);

        $news->refresh();

        // Delete
        $response = $this->delete(route('admin.content.news.destroy', $news));
        $response->assertRedirect();
        $this->assertSoftDeleted('news', ['id' => $news->id]);
    }

    /** @test */
    public function test_admins_can_manage_agendas()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.content.event.store'), [
            'event_name' => 'Festival Budaya',
            'location' => 'Balai Desa',
            'event_date' => '2026-08-15',
            'event_time' => '08:00 - Selesai',
            'description' => 'Festival kebudayaan tahunan.',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('agendas', [
            'event_name' => 'Festival Budaya',
        ]);

        $agenda = Agenda::first();

        // Update
        $response = $this->put(route('admin.content.event.update', $agenda), [
            'event_name' => 'Festival Budaya Ke-5',
            'location' => 'Alun-alun Desa',
            'event_date' => '2026-08-15',
            'event_time' => '08:00 - Selesai',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('agendas', [
            'event_name' => 'Festival Budaya Ke-5',
            'location' => 'Alun-alun Desa',
        ]);

        // Delete
        $response = $this->delete(route('admin.content.event.destroy', $agenda));
        $response->assertRedirect();
        $this->assertSoftDeleted('agendas', ['id' => $agenda->id]);
    }

    /** @test */
    public function test_admins_can_manage_faqs()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.content.faq.store'), [
            'question' => 'Jam operasional tiket?',
            'answer' => 'Setiap hari jam 08:00 - 17:00 WIB.',
            'sort_order' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('faqs', [
            'question' => 'Jam operasional tiket?',
        ]);

        $faq = Faq::first();

        // Update
        $response = $this->put(route('admin.content.faq.update', $faq), [
            'question' => 'Berapa harga tiket?',
            'answer' => 'Harga tiket Rp 10.000 per orang.',
            'sort_order' => '2',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('faqs', [
            'question' => 'Berapa harga tiket?',
        ]);

        // Delete
        $response = $this->delete(route('admin.content.faq.destroy', $faq));
        $response->assertRedirect();
        $this->assertSoftDeleted('faqs', ['id' => $faq->id]);
    }

    /** @test */
    public function test_admins_can_manage_testimonials()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.content.testimonial.store'), [
            'name' => 'Budi',
            'destination' => 'Curug Blek',
            'rating' => '5',
            'testimonial' => 'Pemandangan sangat indah dan udara sejuk.',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('testimonials', [
            'name' => 'Budi',
            'rating' => 5,
        ]);

        $test = Testimonial::first();

        // Update
        $response = $this->put(route('admin.content.testimonial.update', $test), [
            'name' => 'Budi Setiawan',
            'destination' => 'Batu Blek',
            'rating' => '4',
            'testimonial' => 'Sangat bagus tapi akses jalan menantang.',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('testimonials', [
            'name' => 'Budi Setiawan',
            'rating' => 4,
        ]);

        // Delete
        $response = $this->delete(route('admin.content.testimonial.destroy', $test));
        $response->assertRedirect();
        $this->assertSoftDeleted('testimonials', ['id' => $test->id]);
    }
}
