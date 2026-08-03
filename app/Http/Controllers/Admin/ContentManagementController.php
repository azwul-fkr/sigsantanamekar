<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\TourismDestination;
use App\Enums\ContentStatus;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentManagementController extends Controller
{
    // Upload Helper
    private function uploadFile(Request $request, $key, $folder = 'content'): ?string
    {
        if ($request->hasFile($key)) {
            $file = $request->file($key);
            $path = $file->store($folder, 'public');
            return '/storage/' . $path;
        }
        return null;
    }

    // Delete Helper
    private function deleteFile($path): void
    {
        if ($path && str_starts_with($path, '/storage/')) {
            $relativePath = str_replace('/storage/', '', $path);
            Storage::disk('public')->delete($relativePath);
        }
    }

    // =============================================
    // 1. BANNER HOMEPAGE
    // =============================================
    public function banner(): View
    {
        $banners = Banner::latest()->paginate(10);
        return view('admin.content.banner', compact('banners'));
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:200',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cta_text' => 'nullable|string|max:50',
            'cta_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $isActive = $request->has('is_active');

        if ($isActive && Banner::where('is_active', true)->count() >= 5) {
            return redirect()->route('admin.content.banner')->withErrors(['is_active' => 'Maksimal 5 banner aktif diperbolehkan. Nonaktifkan banner lain terlebih dahulu.']);
        }

        $imagePath = $this->uploadFile($request, 'image', 'banners');

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_path' => $imagePath,
            'cta_text' => $request->cta_text,
            'cta_link' => $request->cta_link,
            'is_active' => $isActive,
        ]);

        return redirect()->route('admin.content.banner')->with('toast', [
            'type' => 'success',
            'message' => 'Banner Homepage berhasil ditambahkan!'
        ]);
    }

    public function updateBanner(Request $request, Banner $banner): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:200',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cta_text' => 'nullable|string|max:50',
            'cta_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $isActive = $request->has('is_active');

        if ($isActive && !$banner->is_active && Banner::where('is_active', true)->count() >= 5) {
            return redirect()->route('admin.content.banner')->withErrors(['is_active' => 'Maksimal 5 banner aktif diperbolehkan. Nonaktifkan banner lain terlebih dahulu.']);
        }

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'cta_text' => $request->cta_text,
            'cta_link' => $request->cta_link,
            'is_active' => $isActive,
        ];

        if ($request->hasFile('image')) {
            $this->deleteFile($banner->image_path);
            $data['image_path'] = $this->uploadFile($request, 'image', 'banners');
        }

        $banner->update($data);

        return redirect()->route('admin.content.banner')->with('toast', [
            'type' => 'success',
            'message' => 'Banner Homepage berhasil diperbarui!'
        ]);
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        $this->deleteFile($banner->image_path);
        $banner->delete();

        return redirect()->route('admin.content.banner')->with('toast', [
            'type' => 'success',
            'message' => 'Banner Homepage berhasil dihapus!'
        ]);
    }

    // =============================================
    // 2. HERO SECTION
    // =============================================
    public function hero(): View
    {
        $title = Setting::where('key', 'hero_title')->first()?->value ?? 'Temukan Surga Tersembunyi Santanamekar';
        $desc = Setting::where('key', 'hero_description')->first()?->value ?? 'Jelajahi keindahan alam, kekayaan budaya, dan keramahan masyarakat desa kami — sebuah tempat asri yang menyatukan alam dan ketenangan.';
        $bg = Setting::where('key', 'hero_background')->first()?->value ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=1600';
        $cta_text = Setting::where('key', 'hero_cta_text')->first()?->value ?? 'Jelajahi Wisata';
        $cta_link = Setting::where('key', 'hero_cta_link')->first()?->value ?? '/destinasi';

        return view('admin.content.hero', compact('title', 'desc', 'bg', 'cta_text', 'cta_link'));
    }

    public function updateHero(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'background' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'cta_text' => 'nullable|string|max:50',
            'cta_link' => 'nullable|string|max:255',
        ]);

        Setting::updateOrCreate(['key' => 'hero_title'], ['value' => $request->title, 'group' => 'hero', 'type' => 'text']);
        Setting::updateOrCreate(['key' => 'hero_description'], ['value' => $request->description, 'group' => 'hero', 'type' => 'text']);
        Setting::updateOrCreate(['key' => 'hero_cta_text'], ['value' => $request->cta_text, 'group' => 'hero', 'type' => 'text']);
        Setting::updateOrCreate(['key' => 'hero_cta_link'], ['value' => $request->cta_link, 'group' => 'hero', 'type' => 'text']);

        if ($request->hasFile('background')) {
            $oldBgSetting = Setting::where('key', 'hero_background')->first();
            if ($oldBgSetting) {
                $this->deleteFile($oldBgSetting->value);
            }
            $bgPath = $this->uploadFile($request, 'background', 'hero');
            Setting::updateOrCreate(['key' => 'hero_background'], ['value' => $bgPath, 'group' => 'hero', 'type' => 'image']);
        }

        return redirect()->route('admin.content.hero')->with('toast', [
            'type' => 'success',
            'message' => 'Hero Section berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 3. BERITA
    // =============================================
    public function news(): View
    {
        $news = News::latest()->paginate(10);
        return view('admin.content.news', compact('news'));
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200|unique:news,title',
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,review,published,archived',
            'published_at' => 'nullable|date',
        ]);

        $imagePath = $this->uploadFile($request, 'image', 'news');
        $slug = Str::slug($request->title);

        News::create([
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'featured_image' => $imagePath,
            'status' => $request->status,
            'published_at' => $request->published_at ?? now(),
            'created_by_user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.content.news')->with('toast', [
            'type' => 'success',
            'message' => 'Berita berhasil ditambahkan!'
        ]);
    }

    public function updateNews(Request $request, News $news): RedirectResponse
    {
        $request->validate([
            'title' => [
                'required', 'string', 'max:200',
                Rule::unique('news', 'title')->ignore($news->id)
            ],
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,review,published,archived',
            'published_at' => 'nullable|date',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'status' => $request->status,
            'published_at' => $request->published_at ?? $news->published_at,
            'updated_by_user_id' => auth()->id(),
        ];

        if ($request->hasFile('image')) {
            $this->deleteFile($news->featured_image);
            $data['featured_image'] = $this->uploadFile($request, 'image', 'news');
        }

        $news->update($data);

        return redirect()->route('admin.content.news')->with('toast', [
            'type' => 'success',
            'message' => 'Berita berhasil diperbarui!'
        ]);
    }

    public function destroyNews(News $news): RedirectResponse
    {
        $this->deleteFile($news->featured_image);
        $news->delete();

        return redirect()->route('admin.content.news')->with('toast', [
            'type' => 'success',
            'message' => 'Berita berhasil dihapus!'
        ]);
    }

    // =============================================
    // 4. GALERI DESA
    // =============================================
    public function gallery(): View
    {
        $galleries = Gallery::latest()->paginate(12);
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();
        return view('admin.content.gallery', compact('galleries', 'destinations'));
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'category' => 'required|string',
            'location' => 'nullable|string|max:200',
            'status' => 'required|in:draft,review,published,archived',
        ]);

        $imagePath = $this->uploadFile($request, 'image', 'gallery');

        Gallery::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'description' => $request->description,
            'image_path' => $imagePath,
            'category' => $request->category,
            'location' => $request->location,
            'status' => $request->status,
            'published_at' => now(),
            'created_by_user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.content.gallery')->with('toast', [
            'type' => 'success',
            'message' => 'Foto Galeri berhasil ditambahkan!'
        ]);
    }

    public function updateGallery(Request $request, Gallery $gallery): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'category' => 'required|string',
            'location' => 'nullable|string|max:200',
            'status' => 'required|in:draft,review,published,archived',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'location' => $request->location,
            'status' => $request->status,
            'updated_by_user_id' => auth()->id(),
        ];

        if ($request->hasFile('image')) {
            $this->deleteFile($gallery->image_path);
            $data['image_path'] = $this->uploadFile($request, 'image', 'gallery');
        }

        $gallery->update($data);

        return redirect()->route('admin.content.gallery')->with('toast', [
            'type' => 'success',
            'message' => 'Foto Galeri berhasil diperbarui!'
        ]);
    }

    public function destroyGallery(Gallery $gallery): RedirectResponse
    {
        $this->deleteFile($gallery->image_path);
        $gallery->delete();

        return redirect()->route('admin.content.gallery')->with('toast', [
            'type' => 'success',
            'message' => 'Foto Galeri berhasil dihapus!'
        ]);
    }

    // =============================================
    // 5. AGENDA & EVENT
    // =============================================
    public function event(): View
    {
        $events = Agenda::latest()->paginate(10);
        return view('admin.content.event', compact('events'));
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $request->validate([
            'event_name' => 'required|string|max:200',
            'location' => 'required|string|max:200',
            'event_date' => 'required|date',
            'event_time' => 'required|string|max:50',
            'description' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        $posterPath = $this->uploadFile($request, 'poster', 'events');

        Agenda::create([
            'event_name' => $request->event_name,
            'location' => $request->location,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'description' => $request->description,
            'poster_path' => $posterPath,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.content.event')->with('toast', [
            'type' => 'success',
            'message' => 'Agenda & Event berhasil ditambahkan!'
        ]);
    }

    public function updateEvent(Request $request, Agenda $agenda): RedirectResponse
    {
        $request->validate([
            'event_name' => 'required|string|max:200',
            'location' => 'required|string|max:200',
            'event_date' => 'required|date',
            'event_time' => 'required|string|max:50',
            'description' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        $data = [
            'event_name' => $request->event_name,
            'location' => $request->location,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'description' => $request->description,
            'status' => $request->status,
        ];

        if ($request->hasFile('poster')) {
            $this->deleteFile($agenda->poster_path);
            $data['poster_path'] = $this->uploadFile($request, 'poster', 'events');
        }

        $agenda->update($data);

        return redirect()->route('admin.content.event')->with('toast', [
            'type' => 'success',
            'message' => 'Agenda & Event berhasil diperbarui!'
        ]);
    }

    public function destroyEvent(Agenda $agenda): RedirectResponse
    {
        $this->deleteFile($agenda->poster_path);
        $agenda->delete();

        return redirect()->route('admin.content.event')->with('toast', [
            'type' => 'success',
            'message' => 'Agenda & Event berhasil dihapus!'
        ]);
    }

    // =============================================
    // 6. PENGUMUMAN
    // =============================================
    public function announcement(): View
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.content.announcement', compact('announcements'));
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:draft,published',
        ]);

        Announcement::create($request->all());

        return redirect()->route('admin.content.announcement')->with('toast', [
            'type' => 'success',
            'message' => 'Pengumuman berhasil ditambahkan!'
        ]);
    }

    public function updateAnnouncement(Request $request, Announcement $announcement): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:draft,published',
        ]);

        $announcement->update($request->all());

        return redirect()->route('admin.content.announcement')->with('toast', [
            'type' => 'success',
            'message' => 'Pengumuman berhasil diperbarui!'
        ]);
    }

    public function destroyAnnouncement(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.content.announcement')->with('toast', [
            'type' => 'success',
            'message' => 'Pengumuman berhasil dihapus!'
        ]);
    }

    // =============================================
    // 7. FAQ (TANYA JAWAB)
    // =============================================
    public function faq(): View
    {
        $faqs = Faq::orderBy('sort_order', 'asc')->paginate(10);
        return view('admin.content.faq', compact('faqs'));
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        Faq::create($request->all());

        return redirect()->route('admin.content.faq')->with('toast', [
            'type' => 'success',
            'message' => 'FAQ berhasil ditambahkan!'
        ]);
    }

    public function updateFaq(Request $request, Faq $faq): RedirectResponse
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        $faq->update($request->all());

        return redirect()->route('admin.content.faq')->with('toast', [
            'type' => 'success',
            'message' => 'FAQ berhasil diperbarui!'
        ]);
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.content.faq')->with('toast', [
            'type' => 'success',
            'message' => 'FAQ berhasil dihapus!'
        ]);
    }

    // =============================================
    // 8. TESTIMONI PENGUNJUNG
    // =============================================
    public function testimonial(): View
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('admin.content.testimonial', compact('testimonials'));
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'destination' => 'nullable|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'testimonial' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $photoPath = $this->uploadFile($request, 'photo', 'testimonials');

        Testimonial::create([
            'name' => $request->name,
            'photo_path' => $photoPath,
            'destination' => $request->destination,
            'rating' => $request->rating,
            'testimonial' => $request->testimonial,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.content.testimonial')->with('toast', [
            'type' => 'success',
            'message' => 'Testimoni Pengunjung berhasil ditambahkan!'
        ]);
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'destination' => 'nullable|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'testimonial' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $data = [
            'name' => $request->name,
            'destination' => $request->destination,
            'rating' => $request->rating,
            'testimonial' => $request->testimonial,
            'status' => $request->status,
        ];

        if ($request->hasFile('photo')) {
            $this->deleteFile($testimonial->photo_path);
            $data['photo_path'] = $this->uploadFile($request, 'photo', 'testimonials');
        }

        $testimonial->update($data);

        return redirect()->route('admin.content.testimonial')->with('toast', [
            'type' => 'success',
            'message' => 'Testimoni Pengunjung berhasil diperbarui!'
        ]);
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $this->deleteFile($testimonial->photo_path);
        $testimonial->delete();

        return redirect()->route('admin.content.testimonial')->with('toast', [
            'type' => 'success',
            'message' => 'Testimoni Pengunjung berhasil dihapus!'
        ]);
    }
}
