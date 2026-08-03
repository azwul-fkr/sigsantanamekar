<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GISCategoryRequest;
use App\Http\Requests\Admin\GISLayerRequest;
use App\Models\VillageFacility;
use App\Models\FacilityCategory;
use App\Models\MapLayer;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GISController extends Controller
{
    // =============================================
    // 2. KATEGORI MARKER
    // =============================================
    public function category(): View
    {
        $categories = FacilityCategory::orderBy('category_name', 'asc')->paginate(10);
        return view('admin.gis.category', compact('categories'));
    }

    public function storeCategory(GISCategoryRequest $request): RedirectResponse
    {
        FacilityCategory::create($request->validated());

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Kategori Marker berhasil ditambahkan!',
        ]);
    }

    public function updateCategory(GISCategoryRequest $request, FacilityCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Kategori Marker berhasil diperbarui!',
        ]);
    }

    public function destroyCategory(FacilityCategory $category): RedirectResponse
    {
        // Restrict delete if there are facilities linked
        if ($category->villageFacilities()->count() > 0) {
            return redirect()->back()->withErrors([
                'category_delete' => 'Kategori ini tidak dapat dihapus karena masih digunakan oleh beberapa Marker Lokasi.'
            ]);
        }

        $category->delete();

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Kategori Marker berhasil dihapus!',
        ]);
    }

    // =============================================
    // 3. LAYER PETA
    // =============================================
    public function layer(): View
    {
        $layers = MapLayer::where('layer_type', 'marker')->orderBy('layer_name', 'asc')->paginate(10);
        return view('admin.gis.layer', compact('layers'));
    }

    public function storeLayer(GISLayerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['layer_type'] = 'marker';
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        MapLayer::create($data);

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Layer Peta berhasil ditambahkan!',
        ]);
    }

    public function updateLayer(GISLayerRequest $request, MapLayer $layer): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        $layer->update($data);

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Layer Peta berhasil diperbarui!',
        ]);
    }

    public function destroyLayer(MapLayer $layer): RedirectResponse
    {
        $layer->delete();

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Layer Peta berhasil dihapus!',
        ]);
    }

    // =============================================
    // 4. BATAS WILAYAH
    // =============================================
    public function boundary(): View
    {
        $boundaries = MapLayer::where('layer_type', 'polygon')->orderBy('layer_name', 'asc')->paginate(10);
        return view('admin.gis.boundary', compact('boundaries'));
    }

    public function storeBoundary(GISLayerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['layer_type'] = 'polygon';
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        MapLayer::create($data);

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Batas Wilayah berhasil ditambahkan!',
        ]);
    }

    public function updateBoundary(GISLayerRequest $request, MapLayer $layer): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        $layer->update($data);

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Batas Wilayah berhasil diperbarui!',
        ]);
    }

    public function destroyBoundary(MapLayer $layer): RedirectResponse
    {
        $layer->delete();

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Batas Wilayah berhasil dihapus!',
        ]);
    }

    // =============================================
    // 5. JALUR WISATA
    // =============================================
    public function path(): View
    {
        $paths = MapLayer::where('layer_type', 'polyline')->orderBy('layer_name', 'asc')->paginate(10);
        return view('admin.gis.path', compact('paths'));
    }

    public function storePath(GISLayerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['layer_type'] = 'polyline';
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        MapLayer::create($data);

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Jalur Wisata berhasil ditambahkan!',
        ]);
    }

    public function updatePath(GISLayerRequest $request, MapLayer $layer): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        $layer->update($data);

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Jalur Wisata berhasil diperbarui!',
        ]);
    }

    public function destroyPath(MapLayer $layer): RedirectResponse
    {
        $layer->delete();

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Jalur Wisata berhasil dihapus!',
        ]);
    }

    // =============================================
    // 6. PENGATURAN GIS
    // =============================================
    public function settings(): View
    {
        $settings = [
            'zoom'       => Setting::where('key', 'gis_default_zoom')->first()?->value ?? '14',
            'center_lat' => Setting::where('key', 'gis_default_center_lat')->first()?->value ?? '-7.251',
            'center_lng' => Setting::where('key', 'gis_default_center_lng')->first()?->value ?? '108.134',
            'style'      => Setting::where('key', 'gis_marker_style')->first()?->value ?? 'standard',
            'popup'      => Setting::where('key', 'gis_popup_settings')->first()?->value ?? 'standard',
        ];

        return view('admin.gis.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'zoom'       => 'required|integer|between:1,20',
            'center_lat' => 'required|numeric|between:-90,90',
            'center_lng' => 'required|numeric|between:-180,180',
            'style'      => 'required|string',
            'popup'      => 'required|string',
        ]);

        Setting::updateOrCreate(
            ['key' => 'gis_default_zoom'],
            ['value' => $request->zoom, 'group' => 'gis', 'type' => 'number']
        );

        Setting::updateOrCreate(
            ['key' => 'gis_default_center_lat'],
            ['value' => $request->center_lat, 'group' => 'gis', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'gis_default_center_lng'],
            ['value' => $request->center_lng, 'group' => 'gis', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'gis_marker_style'],
            ['value' => $request->style, 'group' => 'gis', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'gis_popup_settings'],
            ['value' => $request->popup, 'group' => 'gis', 'type' => 'string']
        );

        return redirect()->back()->with('toast', [
            'type'    => 'success',
            'message' => 'Pengaturan GIS berhasil diperbarui!',
        ]);
    }
}
