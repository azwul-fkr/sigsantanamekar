<?php

namespace Tests\Feature\Public;

use App\Models\News;
use App\Models\Gallery;
use App\Models\User;
use App\Enums\ContentStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GisNewsGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic role permissions if needed, or manually assign
        $this->adminUser = User::factory()->create([
            'role' => UserRole::ADMINISTRATOR,
        ]);
    }

    /**
     * Test interactive GIS page can be loaded.
     */
    public function test_gis_page_can_be_accessed(): void
    {
        $response = $this->get(route('gis'));
        $response->assertStatus(200);
        $response->assertViewIs('gis');
        $response->assertViewHasAll(['destinations', 'categories', 'hamlets', 'facilities']);
    }

    /**
     * Test news list page can be loaded.
     */
    public function test_news_page_can_be_accessed(): void
    {
        $response = $this->get(route('news'));
        $response->assertStatus(200);
        $response->assertViewIs('news');
        $response->assertViewHasAll(['news', 'latestNews']);
    }

    /**
     * Test news search works.
     */
    public function test_news_search_filters_results(): void
    {
        News::create([
            'title' => 'Kabar Unik Desa Santanamekar',
            'slug' => 'kabar-unik-desa-santanamekar',
            'excerpt' => 'Excerpt unik',
            'content' => 'Content unik',
            'status' => ContentStatus::PUBLISHED,
            'created_by_user_id' => $this->adminUser->id,
        ]);

        News::create([
            'title' => 'Lainnya',
            'slug' => 'lainnya',
            'excerpt' => 'Lainnya',
            'content' => 'Lainnya',
            'status' => ContentStatus::PUBLISHED,
            'created_by_user_id' => $this->adminUser->id,
        ]);

        $response = $this->get(route('news', ['search' => 'Unik']));
        $response->assertStatus(200);
        $response->assertSee('Kabar Unik');
        
        $newsCollection = $response->original->getData()['news'];
        $this->assertCount(1, $newsCollection);
        $this->assertEquals('Kabar Unik Desa Santanamekar', $newsCollection->first()->title);
    }

    /**
     * Test news detail page can be loaded.
     */
    public function test_news_detail_page_can_be_accessed(): void
    {
        $news = News::create([
            'title' => 'Spesifik Artikel Detail',
            'slug' => 'spesifik-artikel-detail',
            'excerpt' => 'Excerpt detail',
            'content' => 'Content detail',
            'status' => ContentStatus::PUBLISHED,
            'created_by_user_id' => $this->adminUser->id,
        ]);

        $response = $this->get(route('news.show', $news->slug));
        $response->assertStatus(200);
        $response->assertViewIs('news-detail');
        $response->assertSee('Spesifik Artikel Detail');
    }

    /**
     * Test gallery page can be accessed and filtered.
     */
    public function test_gallery_page_can_be_accessed_and_filtered(): void
    {
        Gallery::create([
            'title' => 'Foto Wisata Alam Indah',
            'slug' => 'foto-wisata-alam-indah',
            'description' => 'Desain indah',
            'image_path' => 'gallery/test1.jpg',
            'category' => 'Wisata Alam',
            'status' => ContentStatus::PUBLISHED,
            'created_by_user_id' => $this->adminUser->id,
        ]);

        Gallery::create([
            'title' => 'Foto Budaya Sunda',
            'slug' => 'foto-budaya-sunda',
            'description' => 'Budaya sunda',
            'image_path' => 'gallery/test2.jpg',
            'category' => 'Budaya',
            'status' => ContentStatus::PUBLISHED,
            'created_by_user_id' => $this->adminUser->id,
        ]);

        $response = $this->get(route('gallery'));
        $response->assertStatus(200);
        $response->assertViewIs('gallery');
        $response->assertSee('Foto Wisata Alam');
        $response->assertSee('Foto Budaya');

        $responseFiltered = $this->get(route('gallery', ['category' => 'Budaya']));
        $responseFiltered->assertStatus(200);
        $responseFiltered->assertSee('Foto Budaya');
        $responseFiltered->assertDontSee('Foto Wisata Alam');
    }
}
