<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hamlet;
use App\Models\RtRw;
use App\Models\Village;
use App\Models\VillageFacility;
use App\Models\FacilityCategory;
use App\Models\TourismDestination;
use App\Models\VisitorRegistration;
use App\Models\Setting;
use App\Models\User;
use App\Enums\UserRole;
use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Enums\VisitorRegistrationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    // Upload Helper
    private function uploadFile(Request $request, $key, $folder = 'master'): ?string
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
    // 1. DATA DESA
    // =============================================
    public function village(): View
    {
        $village = Village::first() ?? new Village();
        return view('admin.master.village', compact('village'));
    }

    public function updateVillage(Request $request): RedirectResponse
    {
        $request->validate([
            'village_name' => 'required|string|max:200',
            'village_head' => 'nullable|string|max:150',
            'address' => 'nullable|string',
            'district' => 'nullable|string|max:150',
            'regency' => 'nullable|string|max:150',
            'province' => 'nullable|string|max:150',
            'postal_code' => 'nullable|string|max:10',
            'area_km2' => 'nullable|numeric|min:0',
            'population' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission_titles' => 'nullable|array',
            'mission_descs' => 'nullable|array',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'village_head_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $village = Village::first();
        if (!$village) {
            $village = new Village();
            $village->slug = Str::slug($request->village_name);
            $village->status = ContentStatus::PUBLISHED;
        }

        $missions = [];
        if ($request->has('mission_titles') && $request->has('mission_descs')) {
            foreach ($request->mission_titles as $index => $title) {
                if (!empty($title)) {
                    $missions[] = [
                        'title' => $title,
                        'desc' => $request->mission_descs[$index] ?? '',
                    ];
                }
            }
        }

        $village->fill($request->only([
            'village_name', 'village_head', 'address', 'district',
            'regency', 'province', 'postal_code', 'area_km2',
            'population', 'description', 'vision'
        ]));
        $village->mission = $missions;

        if ($request->boolean('delete_village_head_photo')) {
            if ($village->village_head_photo) {
                $this->deleteFile($village->village_head_photo);
                $village->village_head_photo = null;
            }
        }

        if ($request->hasFile('village_head_photo')) {
            if ($village->village_head_photo) {
                $this->deleteFile($village->village_head_photo);
            }
            $village->village_head_photo = $this->uploadFile($request, 'village_head_photo', 'village');
        }

        if ($request->hasFile('featured_image')) {
            if ($village->featured_image) {
                $this->deleteFile($village->featured_image);
            }
            $village->featured_image = $this->uploadFile($request, 'featured_image', 'village');
        }

        $village->save();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Profil Desa berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 2. DATA DUSUN
    // =============================================
    public function hamlet(): View
    {
        $hamlets = Hamlet::orderBy('hamlet_name', 'asc')->paginate(10);
        return view('admin.master.hamlet', compact('hamlets'));
    }

    public function storeHamlet(Request $request): RedirectResponse
    {
        $request->validate([
            'hamlet_name' => 'required|string|max:150|unique:hamlets,hamlet_name',
            'head_name' => 'nullable|string|max:150',
            'area_km2' => 'nullable|numeric|min:0',
            'population' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $village = Village::first();
        if (!$village) {
            return redirect()->back()->withErrors(['village' => 'Profil desa harus dikonfigurasi terlebih dahulu.']);
        }

        Hamlet::create(array_merge($request->all(), ['village_id' => $village->id]));

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Dusun berhasil ditambahkan!'
        ]);
    }

    public function updateHamlet(Request $request, Hamlet $hamlet): RedirectResponse
    {
        $request->validate([
            'hamlet_name' => [
                'required', 'string', 'max:150',
                Rule::unique('hamlets', 'hamlet_name')->ignore($hamlet->id)
            ],
            'head_name' => 'nullable|string|max:150',
            'area_km2' => 'nullable|numeric|min:0',
            'population' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $hamlet->update($request->all());

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Dusun berhasil diperbarui!'
        ]);
    }

    public function destroyHamlet(Hamlet $hamlet): RedirectResponse
    {
        $hamlet->delete();
        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Dusun berhasil dihapus!'
        ]);
    }

    // =============================================
    // 3. DATA RT & RW
    // =============================================
    public function rtrw(): View
    {
        $rtrws = RtRw::with('hamlet')->orderBy('rw_number', 'asc')->orderBy('rt_number', 'asc')->paginate(10);
        $hamlets = Hamlet::orderBy('hamlet_name', 'asc')->get();
        return view('admin.master.rtrw', compact('rtrws', 'hamlets'));
    }

    public function storeRtRw(Request $request): RedirectResponse
    {
        $request->validate([
            'hamlet_id' => 'required|exists:hamlets,id',
            'rt_number' => 'required|string|max:10',
            'rw_number' => 'required|string|max:10',
            'head_name' => 'nullable|string|max:150',
        ]);

        RtRw::create($request->all());

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data RT & RW berhasil ditambahkan!'
        ]);
    }

    public function updateRtRw(Request $request, RtRw $rtrw): RedirectResponse
    {
        $request->validate([
            'hamlet_id' => 'required|exists:hamlets,id',
            'rt_number' => 'required|string|max:10',
            'rw_number' => 'required|string|max:10',
            'head_name' => 'nullable|string|max:150',
        ]);

        $rtrw->update($request->all());

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data RT & RW berhasil diperbarui!'
        ]);
    }

    public function destroyRtRw(RtRw $rtrw): RedirectResponse
    {
        $rtrw->delete();
        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data RT & RW berhasil dihapus!'
        ]);
    }

    // =============================================
    // 4. DATA PENDUDUK
    // =============================================
    public function resident(): View
    {
        $village = Village::first() ?? new Village();
        $totalPopulation = $village->population ?? 6842;
        $totalKK = Setting::where('key', 'total_kk')->first()?->value ?? '1742';
        
        $hamlets = Hamlet::orderBy('hamlet_name', 'asc')->get();

        return view('admin.master.resident', compact('totalPopulation', 'totalKK', 'hamlets'));
    }

    public function updateResident(Request $request): RedirectResponse
    {
        $request->validate([
            'total_population' => 'required|integer|min:0',
            'total_kk' => 'required|integer|min:0',
            'hamlet_population' => 'required|array',
            'hamlet_population.*' => 'required|integer|min:0',
        ]);

        // Update Village population
        $village = Village::first();
        if ($village) {
            $village->population = $request->total_population;
            $village->save();
        }

        // Update total_kk setting key
        Setting::updateOrCreate(
            ['key' => 'total_kk'],
            ['value' => $request->total_kk, 'group' => 'village_stats', 'type' => 'number']
        );

        // Update population for each Hamlet
        foreach ($request->hamlet_population as $id => $pop) {
            $hamlet = Hamlet::find($id);
            if ($hamlet) {
                $hamlet->population = $pop;
                $hamlet->save();
            }
        }

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Statistik kependudukan desa berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 5. DATA SARANA & PRASARANA
    // =============================================
    public function facility(): View
    {
        $facilities = VillageFacility::with('facilityCategory')->orderBy('facility_name', 'asc')->paginate(10);
        $categories = FacilityCategory::orderBy('category_name', 'asc')->get();
        return view('admin.master.facility', compact('facilities', 'categories'));
    }

    public function storeFacility(Request $request): RedirectResponse
    {
        $request->validate([
            'facility_category_id' => 'required|exists:facility_categories,id',
            'facility_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $this->uploadFile($request, 'image', 'facilities');

        VillageFacility::create(array_merge($request->except('image'), [
            'image' => $imagePath,
        ]));

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Sarana & Prasarana berhasil ditambahkan!'
        ]);
    }

    public function updateFacility(Request $request, VillageFacility $facility): RedirectResponse
    {
        $request->validate([
            'facility_category_id' => 'required|exists:facility_categories,id',
            'facility_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($facility->image) {
                $this->deleteFile($facility->image);
            }
            $data['image'] = $this->uploadFile($request, 'image', 'facilities');
        }

        $facility->update($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Sarana & Prasarana berhasil diperbarui!'
        ]);
    }

    public function destroyFacility(VillageFacility $facility): RedirectResponse
    {
        if ($facility->image) {
            $this->deleteFile($facility->image);
        }
        $facility->delete();
        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Sarana & Prasarana berhasil dihapus!'
        ]);
    }

    // =============================================
    // 6. DATA DESTINASI WISATA
    // =============================================
    public function destination(): View
    {
        $destinations = TourismDestination::with(['hamletRelation', 'destinationGalleries'])->orderBy('destination_name', 'asc')->paginate(10);
        $hamlets = Hamlet::orderBy('hamlet_name', 'asc')->get();
        
        $categoriesJson = Setting::where('key', 'available_tourism_categories')->first()?->value ?? '[]';
        $categories = json_decode($categoriesJson, true);
        
        $facilitiesJson = Setting::where('key', 'available_tourism_facilities')->first()?->value ?? '[]';
        $availableFacilities = json_decode($facilitiesJson, true);

        return view('admin.master.destination', compact('destinations', 'hamlets', 'categories', 'availableFacilities'));
    }

    public function storeDestination(Request $request): RedirectResponse
    {
        $request->validate([
            'destination_name' => 'required|string|max:200|unique:tourism_destinations,destination_name',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'hamlet_id' => 'required|exists:hamlets,id',
            'ticket_price' => 'required|numeric|min:0',
            'capacity_limit' => 'required|integer|min:1',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'address' => 'nullable|string',
            'opening_hours' => 'nullable|string|max:150',
            'facilities' => 'nullable|array',
            'status' => 'required|in:draft,review,published,archived',
            'operational_status' => 'required|in:open,closed,maintenance',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slug = Str::slug($request->destination_name);
        $imagePath = $this->uploadFile($request, 'featured_image', 'destinations');
        
        TourismDestination::create(array_merge($request->except('featured_image'), [
            'slug' => $slug,
            'featured_image' => $imagePath,
            'facilities' => $request->facilities ?? [],
        ]));

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Destinasi Wisata berhasil ditambahkan!'
        ]);
    }

    public function updateDestination(Request $request, TourismDestination $destination): RedirectResponse
    {
        $request->validate([
            'destination_name' => [
                'required', 'string', 'max:200',
                Rule::unique('tourism_destinations', 'destination_name')->ignore($destination->id)
            ],
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'hamlet_id' => 'required|exists:hamlets,id',
            'ticket_price' => 'required|numeric|min:0',
            'capacity_limit' => 'required|integer|min:1',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'address' => 'nullable|string',
            'opening_hours' => 'nullable|string|max:150',
            'facilities' => 'nullable|array',
            'status' => 'required|in:draft,review,published,archived',
            'operational_status' => 'required|in:open,closed,maintenance',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except(['featured_image', 'facilities']);
        $data['facilities'] = $request->facilities ?? [];

        if ($request->hasFile('featured_image')) {
            if ($destination->featured_image) {
                $this->deleteFile($destination->featured_image);
            }
            $data['featured_image'] = $this->uploadFile($request, 'featured_image', 'destinations');
        }

        $destination->update($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Destinasi Wisata berhasil diperbarui!'
        ]);
    }

    public function destroyDestination(TourismDestination $destination): RedirectResponse
    {
        if ($destination->featured_image) {
            $this->deleteFile($destination->featured_image);
        }
        foreach ($destination->destinationGalleries as $gallery) {
            $this->deleteFile($gallery->image_path);
        }
        $destination->delete();
        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Destinasi Wisata berhasil dihapus!'
        ]);
    }

    public function storeDestinationGallery(Request $request, TourismDestination $destination): RedirectResponse
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('destinations/gallery', 'public');
                $destination->destinationGalleries()->create([
                    'image_path' => '/storage/' . $path,
                    'is_featured' => false,
                    'order' => $destination->destinationGalleries()->count() + 1,
                ]);
            }
        }

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Foto galeri berhasil diunggah!'
        ]);
    }

    public function destroyDestinationGallery(Request $request, $id): RedirectResponse
    {
        $gallery = \App\Models\DestinationGallery::findOrFail($id);
        $this->deleteFile($gallery->image_path);
        $gallery->delete();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Foto galeri berhasil dihapus!'
        ]);
    }

    public function setFeaturedDestinationGallery(Request $request, TourismDestination $destination, $id): RedirectResponse
    {
        return DB::transaction(function () use ($destination, $id) {
            $gallery = \App\Models\DestinationGallery::where('tourism_destination_id', $destination->id)
                ->where('id', $id)
                ->firstOrFail();
            
            // Deactivate all previous featured images for this destination in gallery
            $destination->destinationGalleries()->update(['is_featured' => false]);

            // Set current gallery image as featured
            $gallery->update(['is_featured' => true]);

            // Set main destination featured_image attribute
            $destination->update(['featured_image' => $gallery->image_path]);

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Gambar Utama destinasi berhasil diubah!'
            ]);
        });
    }

    // =============================================
    // 7. DATA KATEGORI WISATA
    // =============================================
    public function category(): View
    {
        $categoriesJson = Setting::where('key', 'available_tourism_categories')->first()?->value ?? '[]';
        $categories = json_decode($categoriesJson, true);
        return view('admin.master.category', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $request->validate(['category_name' => 'required|string|max:100']);

        $setting = Setting::firstOrCreate(
            ['key' => 'available_tourism_categories'],
            ['value' => '[]', 'group' => 'tourism', 'type' => 'json']
        );

        $categories = json_decode($setting->value, true) ?: [];
        
        if (in_array($request->category_name, $categories)) {
            return redirect()->back()->withErrors(['category_name' => 'Kategori ini sudah ada.']);
        }

        $categories[] = $request->category_name;
        $setting->value = json_encode(array_values($categories));
        $setting->save();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Kategori Wisata berhasil ditambahkan!'
        ]);
    }

    public function updateCategory(Request $request, $index): RedirectResponse
    {
        $request->validate(['category_name' => 'required|string|max:100']);

        $setting = Setting::where('key', 'available_tourism_categories')->first();
        if (!$setting) {
            return redirect()->back()->withErrors(['general' => 'Kategori tidak ditemukan.']);
        }

        $categories = json_decode($setting->value, true);
        if (!isset($categories[$index])) {
            return redirect()->back()->withErrors(['general' => 'Kategori tidak ditemukan.']);
        }

        $oldName = $categories[$index];
        $newName = $request->category_name;

        // Update in Setting
        $categories[$index] = $newName;
        $setting->value = json_encode(array_values($categories));
        $setting->save();

        // Update all destinations using this category
        TourismDestination::where('category', $oldName)->update(['category' => $newName]);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Kategori Wisata berhasil diperbarui!'
        ]);
    }

    public function destroyCategory($index): RedirectResponse
    {
        $setting = Setting::where('key', 'available_tourism_categories')->first();
        if (!$setting) {
            return redirect()->back()->withErrors(['general' => 'Kategori tidak ditemukan.']);
        }

        $categories = json_decode($setting->value, true);
        if (!isset($categories[$index])) {
            return redirect()->back()->withErrors(['general' => 'Kategori tidak ditemukan.']);
        }

        $oldName = $categories[$index];
        unset($categories[$index]);

        $setting->value = json_encode(array_values($categories));
        $setting->save();

        // Update destinations using this category to Wisata Alam or null
        TourismDestination::where('category', $oldName)->update(['category' => 'Wisata Alam']);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Kategori Wisata berhasil dihapus!'
        ]);
    }

    // =============================================
    // 8. DATA FASILITAS WISATA
    // =============================================
    public function feature(): View
    {
        $facilitiesJson = Setting::where('key', 'available_tourism_facilities')->first()?->value ?? '[]';
        $facilities = json_decode($facilitiesJson, true);
        return view('admin.master.feature', compact('facilities'));
    }

    public function storeFeature(Request $request): RedirectResponse
    {
        $request->validate(['facility_key' => 'required|string|max:100']);

        $setting = Setting::firstOrCreate(
            ['key' => 'available_tourism_facilities'],
            ['value' => '[]', 'group' => 'tourism', 'type' => 'json']
        );

        $facilities = json_decode($setting->value, true) ?: [];
        $key = Str::snake(strtolower($request->facility_key));
        
        if (in_array($key, $facilities)) {
            return redirect()->back()->withErrors(['facility_key' => 'Fasilitas ini sudah ada.']);
        }

        $facilities[] = $key;
        $setting->value = json_encode(array_values($facilities));
        $setting->save();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Fasilitas Wisata berhasil ditambahkan!'
        ]);
    }

    public function updateFeature(Request $request, $index): RedirectResponse
    {
        $request->validate(['facility_key' => 'required|string|max:100']);

        $setting = Setting::where('key', 'available_tourism_facilities')->first();
        if (!$setting) {
            return redirect()->back()->withErrors(['general' => 'Fasilitas tidak ditemukan.']);
        }

        $facilities = json_decode($setting->value, true);
        if (!isset($facilities[$index])) {
            return redirect()->back()->withErrors(['general' => 'Fasilitas tidak ditemukan.']);
        }

        $oldKey = $facilities[$index];
        $newKey = Str::snake(strtolower($request->facility_key));

        // Update in settings array
        $facilities[$index] = $newKey;
        $setting->value = json_encode(array_values($facilities));
        $setting->save();

        // Optionally update JSON arrays in TourismDestination
        $destinations = TourismDestination::all();
        foreach ($destinations as $dest) {
            $destFacilities = $dest->facilities ?: [];
            if (in_array($oldKey, $destFacilities)) {
                $destFacilities = array_map(function($f) use ($oldKey, $newKey) {
                    return $f === $oldKey ? $newKey : $f;
                }, $destFacilities);
                $dest->facilities = $destFacilities;
                $dest->save();
            }
        }

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Fasilitas Wisata berhasil diperbarui!'
        ]);
    }

    public function destroyFeature($index): RedirectResponse
    {
        $setting = Setting::where('key', 'available_tourism_facilities')->first();
        if (!$setting) {
            return redirect()->back()->withErrors(['general' => 'Fasilitas tidak ditemukan.']);
        }

        $facilities = json_decode($setting->value, true);
        if (!isset($facilities[$index])) {
            return redirect()->back()->withErrors(['general' => 'Fasilitas tidak ditemukan.']);
        }

        $oldKey = $facilities[$index];
        unset($facilities[$index]);

        $setting->value = json_encode(array_values($facilities));
        $setting->save();

        // Optionally clean facilities array in destinations
        $destinations = TourismDestination::all();
        foreach ($destinations as $dest) {
            $destFacilities = $dest->facilities ?: [];
            if (in_array($oldKey, $destFacilities)) {
                $dest->facilities = array_values(array_filter($destFacilities, function($f) use ($oldKey) {
                    return $f !== $oldKey;
                }));
                $dest->save();
            }
        }

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Fasilitas Wisata berhasil dihapus!'
        ]);
    }

    // =============================================
    // 9. DATA JAM OPERASIONAL
    // =============================================
    public function hours(): View
    {
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->paginate(10);
        return view('admin.master.hours', compact('destinations'));
    }

    public function updateHours(Request $request, TourismDestination $destination): RedirectResponse
    {
        $request->validate([
            'opening_hours' => 'required|string|max:150',
        ]);

        $destination->opening_hours = $request->opening_hours;
        $destination->save();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Jam operasional berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 10. DATA KAPASITAS DESTINASI
    // =============================================
    public function capacity(): View
    {
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->paginate(10);
        return view('admin.master.capacity', compact('destinations'));
    }

    public function updateCapacity(Request $request, TourismDestination $destination): RedirectResponse
    {
        $request->validate([
            'capacity_limit' => 'required|integer|min:1',
        ]);

        $destination->capacity_limit = $request->capacity_limit;
        $destination->save();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Batas kapasitas destinasi berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 11. DATA PENGUNJUNG
    // =============================================
    public function visitor(): View
    {
        $visitors = VisitorRegistration::with('tourismDestination')->latest()->paginate(10);
        $destinations = TourismDestination::orderBy('destination_name', 'asc')->get();
        return view('admin.master.visitor', compact('visitors', 'destinations'));
    }

    public function storeVisitor(Request $request): RedirectResponse
    {
        $request->validate([
            'visitor_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
            'number_of_people' => 'required|integer|min:1',
            'visit_date' => 'required|date',
            'tourism_destination_id' => 'required|exists:tourism_destinations,id',
            'status' => 'required|in:pending,approved,cancelled',
            'notes' => 'nullable|string',
        ]);

        $regNo = 'REG-' . strtoupper(Str::random(8));

        VisitorRegistration::create(array_merge($request->all(), [
            'registration_no' => $regNo,
        ]));

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Pengunjung berhasil ditambahkan!'
        ]);
    }

    public function updateVisitor(Request $request, VisitorRegistration $visitor): RedirectResponse
    {
        $request->validate([
            'visitor_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
            'number_of_people' => 'required|integer|min:1',
            'visit_date' => 'required|date',
            'tourism_destination_id' => 'required|exists:tourism_destinations,id',
            'status' => 'required|in:pending,approved,cancelled',
            'notes' => 'nullable|string',
        ]);

        $visitor->update($request->all());

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Pengunjung berhasil diperbarui!'
        ]);
    }

    public function destroyVisitor(VisitorRegistration $visitor): RedirectResponse
    {
        $visitor->delete();
        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Pengunjung berhasil dihapus!'
        ]);
    }

    // =============================================
    // 12. DATA PETUGAS
    // =============================================
    public function officer(): View
    {
        $officers = User::where('role', UserRole::TOURISM_OFFICER)->orderBy('name', 'asc')->paginate(10);
        return view('admin.master.officer', compact('officers'));
    }

    public function storeOfficer(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => UserRole::TOURISM_OFFICER,
            'is_active' => true,
        ]);
        
        $user->assignRole('tourism_officer');

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Petugas berhasil ditambahkan!'
        ]);
    }

    public function updateOfficer(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => [
                'required', 'email', 'max:150',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'username' => [
                'required', 'string', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Petugas berhasil diperbarui!'
        ]);
    }

    public function destroyOfficer(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Data Petugas berhasil dihapus!'
        ]);
    }
}
