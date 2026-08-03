<?php

namespace App\Services;

use App\Repositories\VillageRepository;
use App\Repositories\TourismDestinationRepository;
use App\Repositories\NewsRepository;
use App\Repositories\GalleryRepository;
use App\Services\Tourism\DestinationService;
use App\Models\Setting;
use App\Models\Banner;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Services\Analytics\DataIntegrityService;
use Carbon\Carbon;

class HomeService
{
    public function __construct(
        protected VillageRepository $villageRepo,
        protected TourismDestinationRepository $tourismRepo,
        protected NewsRepository $newsRepo,
        protected GalleryRepository $galleryRepo,
        protected DestinationService $destinationService,
        protected DataIntegrityService $dataIntegrityService
    ) {}

    /**
     * Get a setting value by key, with optional default.
     */
    private function getSetting(string $key, mixed $default = null): mixed
    {
        return Setting::where('key', $key)->first()?->value ?? $default;
    }

    /**
     * Get all consolidated data for the homepage.
     */
    public function getHomepageData(): array
    {
        $snapshot = $this->dataIntegrityService->getGlobalSnapshot();
        $village = $snapshot['village'];

        $annualVisitors = $this->dataIntegrityService->approvedVisitorsBetween(
            Carbon::now()->startOfYear(),
            Carbon::now()->endOfYear()
        );

        $stats = [
            'destinations_count' => $snapshot['total_destinations'],
            'total_area'         => $village?->area_km2 ?? 0,
            'population'         => $snapshot['total_population'],
            'hamlets_count'      => $snapshot['total_hamlets'],
            'facility_categories_count' => $snapshot['total_facility_categories'],
            'annual_visitors'    => number_format($annualVisitors),
        ];

        // Featured destinations from DB
        $destinations = $this->tourismRepo->getFeaturedDestinations(3);
        foreach ($destinations as $dest) {
            $this->destinationService->attachCapacityStatus($dest);
        }

        // CMS: Banners
        $banners = Banner::where('is_active', true)->orderBy('created_at', 'asc')->take(5)->get();

        // CMS: Hero Section
        $hero = [
            'title'       => $this->getSetting('hero_title', 'Temukan Surga Tersembunyi Santanamekar'),
            'description' => $this->getSetting('hero_description', 'Jelajahi keindahan alam, kekayaan budaya, dan keramahan masyarakat desa kami — sebuah tempat asri yang menyatukan alam dan ketenangan.'),
            'background'  => $this->getSetting('hero_background', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=1600'),
            'cta_text'    => $this->getSetting('hero_cta_text', 'Jelajahi Wisata'),
            'cta_link'    => $this->getSetting('hero_cta_link', '/destinasi'),
        ];

        // CMS: CTA Section
        $cta = [
            'title'       => $this->getSetting('cta_title', 'Siap Menjelajahi Santanamekar?'),
            'description' => $this->getSetting('cta_description', 'Persiapkan perjalanan Anda dan rasakan petualangan autentik ke jantung alam pedesaan. Masyarakat kami siap menyambut Anda dengan tangan terbuka.'),
            'primary_text' => $this->getSetting('cta_primary_text', 'Jelajahi Santanamekar'),
            'primary_link' => $this->getSetting('cta_primary_link', '/destinasi'),
            'secondary_text' => $this->getSetting('cta_secondary_text', 'Hubungi Kami'),
            'secondary_link' => $this->getSetting('cta_secondary_link', '/contact'),
        ];

        // CMS: Agendas, Announcements, FAQs, Testimonials
        $agendas       = Agenda::where('status', 'published')->orderBy('event_date', 'asc')->limit(6)->get();
        $announcements = Announcement::where('status', 'published')->orderBy('created_at', 'desc')->limit(5)->get();
        $faqs          = Faq::orderBy('sort_order', 'asc')->get();
        $testimonials  = Testimonial::where('status', 'published')->orderBy('created_at', 'desc')->limit(6)->get();

        return [
            'village'       => $village,
            'stats'         => $stats,
            'destinations'  => $destinations,
            'news'          => $this->newsRepo->getLatestNews(3),
            'photos'        => $this->galleryRepo->getLatestPhotos(8),
            'banners'       => $banners,
            'hero'          => $hero,
            'cta'           => $cta,
            'agendas'       => $agendas,
            'announcements' => $announcements,
            'faqs'          => $faqs,
            'testimonials'  => $testimonials,
        ];
    }
}
