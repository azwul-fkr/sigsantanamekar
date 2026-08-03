<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', \App\Http\Controllers\HomeController::class)->name('home');

Route::get('/profil-desa', [\App\Http\Controllers\Public\VillageController::class, 'show'])->name('profile-desa');
Route::get('/statistik-desa', [\App\Http\Controllers\Public\StatisticsController::class, 'index'])->name('statistics.index');
Route::get('/statistics', [\App\Http\Controllers\Public\StatisticsController::class, 'index']);

Route::get('/destinasi', [\App\Http\Controllers\Public\DestinationController::class, 'index'])->name('destinasi');
Route::get('/destinasi/riwayat', [\App\Http\Controllers\Public\VisitorRegistrationController::class, 'history'])->name('visitor.history');
Route::get('/destinasi/{slug}', [\App\Http\Controllers\Public\DestinationController::class, 'show'])->name('destinasi.show');

Route::get('/visit/{slug}', [\App\Http\Controllers\Public\VisitorRegistrationController::class, 'create'])->name('visitor.create');
Route::post('/visit/{slug}', [\App\Http\Controllers\Public\VisitorRegistrationController::class, 'store'])->name('visitor.store');

Route::get('/gis', [\App\Http\Controllers\Public\GisController::class, 'index'])->name('gis');
Route::get('/berita', [\App\Http\Controllers\Public\NewsController::class, 'index'])->name('news');
Route::get('/berita/{slug}', [\App\Http\Controllers\Public\NewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman/{announcement}', [\App\Http\Controllers\Public\AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/galeri', [\App\Http\Controllers\Public\GalleryController::class, 'index'])->name('gallery');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'role:administrator'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');

        // Placeholder Routes for Admin Sidebar Links
        // Master Data Submenus Routes
        Route::get('/master', function () { return redirect()->route('admin.master.village'); })->name('master');
        Route::prefix('master')->name('master.')->group(function () {
            Route::get('/village', [\App\Http\Controllers\Admin\MasterDataController::class, 'village'])->name('village');
            Route::post('/village', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateVillage'])->name('village.update');

            Route::get('/hamlet', [\App\Http\Controllers\Admin\MasterDataController::class, 'hamlet'])->name('hamlet');
            Route::post('/hamlet', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeHamlet'])->name('hamlet.store');
            Route::put('/hamlet/{hamlet}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateHamlet'])->name('hamlet.update');
            Route::delete('/hamlet/{hamlet}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyHamlet'])->name('hamlet.destroy');

            Route::get('/rtrw', [\App\Http\Controllers\Admin\MasterDataController::class, 'rtrw'])->name('rtrw');
            Route::post('/rtrw', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeRtRw'])->name('rtrw.store');
            Route::put('/rtrw/{rtrw}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateRtRw'])->name('rtrw.update');
            Route::delete('/rtrw/{rtrw}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyRtRw'])->name('rtrw.destroy');

            Route::get('/resident', [\App\Http\Controllers\Admin\MasterDataController::class, 'resident'])->name('resident');
            Route::post('/resident', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateResident'])->name('resident.update');

            Route::get('/facility', [\App\Http\Controllers\Admin\MasterDataController::class, 'facility'])->name('facility');
            Route::post('/facility', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeFacility'])->name('facility.store');
            Route::put('/facility/{facility}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateFacility'])->name('facility.update');
            Route::delete('/facility/{facility}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyFacility'])->name('facility.destroy');

            Route::get('/destination', [\App\Http\Controllers\Admin\MasterDataController::class, 'destination'])->name('destination');
            Route::post('/destination', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeDestination'])->name('destination.store');
            Route::put('/destination/{destination:id}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateDestination'])->name('destination.update');
            Route::delete('/destination/{destination:id}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyDestination'])->name('destination.destroy');
            Route::post('/destination/{destination:id}/gallery', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeDestinationGallery'])->name('destination.gallery.store');
            Route::delete('/destination/gallery/{id}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyDestinationGallery'])->name('destination.gallery.destroy');
            Route::post('/destination/{destination:id}/gallery/{id}/featured', [\App\Http\Controllers\Admin\MasterDataController::class, 'setFeaturedDestinationGallery'])->name('destination.gallery.featured');

            Route::get('/category', [\App\Http\Controllers\Admin\MasterDataController::class, 'category'])->name('category');
            Route::post('/category', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeCategory'])->name('category.store');
            Route::put('/category/{index}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateCategory'])->name('category.update');
            Route::delete('/category/{index}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyCategory'])->name('category.destroy');

            Route::get('/feature', [\App\Http\Controllers\Admin\MasterDataController::class, 'feature'])->name('feature');
            Route::post('/feature', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeFeature'])->name('feature.store');
            Route::put('/feature/{index}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateFeature'])->name('feature.update');
            Route::delete('/feature/{index}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyFeature'])->name('feature.destroy');

            Route::get('/hours', [\App\Http\Controllers\Admin\MasterDataController::class, 'hours'])->name('hours');
            Route::put('/hours/{destination}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateHours'])->name('hours.update');

            Route::get('/capacity', [\App\Http\Controllers\Admin\MasterDataController::class, 'capacity'])->name('capacity');
            Route::put('/capacity/{destination}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateCapacity'])->name('capacity.update');

            Route::get('/visitor', [\App\Http\Controllers\Admin\MasterDataController::class, 'visitor'])->name('visitor');
            Route::post('/visitor', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeVisitor'])->name('visitor.store');
            Route::put('/visitor/{visitor}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateVisitor'])->name('visitor.update');
            Route::delete('/visitor/{visitor}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyVisitor'])->name('visitor.destroy');

            Route::get('/officer', [\App\Http\Controllers\Admin\MasterDataController::class, 'officer'])->name('officer');
            Route::post('/officer', [\App\Http\Controllers\Admin\MasterDataController::class, 'storeOfficer'])->name('officer.store');
            Route::put('/officer/{user}', [\App\Http\Controllers\Admin\MasterDataController::class, 'updateOfficer'])->name('officer.update');
            Route::delete('/officer/{user}', [\App\Http\Controllers\Admin\MasterDataController::class, 'destroyOfficer'])->name('officer.destroy');
        });
        // Content Website Routes
        Route::get('/content', function () { return redirect()->route('admin.content.banner'); })->name('content');
        Route::prefix('content')->name('content.')->group(function () {
            Route::get('/banner', [\App\Http\Controllers\Admin\ContentManagementController::class, 'banner'])->name('banner');
            Route::post('/banner', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeBanner'])->name('banner.store');
            Route::put('/banner/{banner}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateBanner'])->name('banner.update');
            Route::delete('/banner/{banner}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyBanner'])->name('banner.destroy');

            Route::get('/hero', [\App\Http\Controllers\Admin\ContentManagementController::class, 'hero'])->name('hero');
            Route::post('/hero', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateHero'])->name('hero.update');

            Route::get('/news', [\App\Http\Controllers\Admin\ContentManagementController::class, 'news'])->name('news');
            Route::post('/news', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeNews'])->name('news.store');
            Route::put('/news/{news}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateNews'])->name('news.update');
            Route::delete('/news/{news}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyNews'])->name('news.destroy');

            Route::get('/gallery', [\App\Http\Controllers\Admin\ContentManagementController::class, 'gallery'])->name('gallery');
            Route::post('/gallery', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeGallery'])->name('gallery.store');
            Route::put('/gallery/{gallery}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateGallery'])->name('gallery.update');
            Route::delete('/gallery/{gallery}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyGallery'])->name('gallery.destroy');

            Route::get('/event', [\App\Http\Controllers\Admin\ContentManagementController::class, 'event'])->name('event');
            Route::post('/event', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeEvent'])->name('event.store');
            Route::put('/event/{agenda}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateEvent'])->name('event.update');
            Route::delete('/event/{agenda}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyEvent'])->name('event.destroy');

            Route::get('/announcement', [\App\Http\Controllers\Admin\ContentManagementController::class, 'announcement'])->name('announcement');
            Route::post('/announcement', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeAnnouncement'])->name('announcement.store');
            Route::put('/announcement/{announcement}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateAnnouncement'])->name('announcement.update');
            Route::delete('/announcement/{announcement}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyAnnouncement'])->name('announcement.destroy');

            Route::get('/faq', [\App\Http\Controllers\Admin\ContentManagementController::class, 'faq'])->name('faq');
            Route::post('/faq', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeFaq'])->name('faq.store');
            Route::put('/faq/{faq}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateFaq'])->name('faq.update');
            Route::delete('/faq/{faq}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyFaq'])->name('faq.destroy');

            Route::get('/testimonial', [\App\Http\Controllers\Admin\ContentManagementController::class, 'testimonial'])->name('testimonial');
            Route::post('/testimonial', [\App\Http\Controllers\Admin\ContentManagementController::class, 'storeTestimonial'])->name('testimonial.store');
            Route::put('/testimonial/{testimonial}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'updateTestimonial'])->name('testimonial.update');
            Route::delete('/testimonial/{testimonial}', [\App\Http\Controllers\Admin\ContentManagementController::class, 'destroyTestimonial'])->name('testimonial.destroy');
        });
        // GIS Routes
        Route::get('/gis', function () { return redirect()->route('admin.gis.category'); })->name('gis');
        Route::prefix('gis')->name('gis.')->group(function () {
            Route::get('/category', [\App\Http\Controllers\Admin\GISController::class, 'category'])->name('category');
            Route::post('/category', [\App\Http\Controllers\Admin\GISController::class, 'storeCategory'])->name('category.store');
            Route::put('/category/{category}', [\App\Http\Controllers\Admin\GISController::class, 'updateCategory'])->name('category.update');
            Route::delete('/category/{category}', [\App\Http\Controllers\Admin\GISController::class, 'destroyCategory'])->name('category.destroy');

            Route::get('/layer', [\App\Http\Controllers\Admin\GISController::class, 'layer'])->name('layer');
            Route::post('/layer', [\App\Http\Controllers\Admin\GISController::class, 'storeLayer'])->name('layer.store');
            Route::put('/layer/{layer}', [\App\Http\Controllers\Admin\GISController::class, 'updateLayer'])->name('layer.update');
            Route::delete('/layer/{layer}', [\App\Http\Controllers\Admin\GISController::class, 'destroyLayer'])->name('layer.destroy');

            Route::get('/boundary', [\App\Http\Controllers\Admin\GISController::class, 'boundary'])->name('boundary');
            Route::post('/boundary', [\App\Http\Controllers\Admin\GISController::class, 'storeBoundary'])->name('boundary.store');
            Route::put('/boundary/{layer}', [\App\Http\Controllers\Admin\GISController::class, 'updateBoundary'])->name('boundary.update');
            Route::delete('/boundary/{layer}', [\App\Http\Controllers\Admin\GISController::class, 'destroyBoundary'])->name('boundary.destroy');

            Route::get('/path', [\App\Http\Controllers\Admin\GISController::class, 'path'])->name('path');
            Route::post('/path', [\App\Http\Controllers\Admin\GISController::class, 'storePath'])->name('path.store');
            Route::put('/path/{layer}', [\App\Http\Controllers\Admin\GISController::class, 'updatePath'])->name('path.update');
            Route::delete('/path/{layer}', [\App\Http\Controllers\Admin\GISController::class, 'destroyPath'])->name('path.destroy');

            Route::get('/settings', [\App\Http\Controllers\Admin\GISController::class, 'settings'])->name('settings');
            Route::post('/settings', [\App\Http\Controllers\Admin\GISController::class, 'updateSettings'])->name('settings.update');
        });

        // Manajemen Pengguna Routes
        Route::get('/user', function () { return redirect()->route('admin.user.administrator'); })->name('user');
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/administrator', [\App\Http\Controllers\Admin\UserController::class, 'administrator'])->name('administrator');
            Route::post('/administrator', [\App\Http\Controllers\Admin\UserController::class, 'storeAdministrator'])->name('administrator.store');
            Route::put('/administrator/{user}', [\App\Http\Controllers\Admin\UserController::class, 'updateAdministrator'])->name('administrator.update');
            Route::delete('/administrator/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroyAdministrator'])->name('administrator.destroy');

            Route::get('/officer', [\App\Http\Controllers\Admin\UserController::class, 'officer'])->name('officer');
            Route::post('/officer', [\App\Http\Controllers\Admin\UserController::class, 'storeOfficer'])->name('officer.store');
            Route::put('/officer/{user}', [\App\Http\Controllers\Admin\UserController::class, 'updateOfficer'])->name('officer.update');
            Route::delete('/officer/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroyOfficer'])->name('officer.destroy');

            Route::post('/reset-password/{user}', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('reset-password');

            Route::get('/role', [\App\Http\Controllers\Admin\UserController::class, 'role'])->name('role');
            Route::post('/role/{role}/permissions', [\App\Http\Controllers\Admin\UserController::class, 'updateRolePermissions'])->name('role.permissions');
        });

        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports');
        Route::post('/reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');

        Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings');
        Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

        // User Management
        Route::post('users/{user}/password-reset', [\App\Http\Controllers\Admin\UserController::class, 'sendPasswordReset'])->name('users.password-reset');
        Route::post('users/{id}/restore', [\App\Http\Controllers\Admin\UserController::class, 'restore'])->name('users.restore');
        Route::post('users/{user}/status', [\App\Http\Controllers\Admin\UserController::class, 'updateStatus'])->name('users.status');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['destroy']);
        Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy'); // Using custom destroy to support model binding with trashed conditionally if needed, but resource default is fine.
    });

/*
|--------------------------------------------------------------------------
| Officer Routes
|--------------------------------------------------------------------------
*/
Route::prefix('officer')
    ->middleware(['auth', 'role:tourism_officer'])
    ->name('officer.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Officer\OfficerDashboardController::class, 'index'])->name('dashboard');
        
        // Visitor Validation
        Route::get('/validation', [\App\Http\Controllers\Officer\VisitorValidationController::class, 'index'])->name('validation');
        Route::get('/validation/scan/{key}', [\App\Http\Controllers\Officer\VisitorValidationController::class, 'scan'])->name('validation.scan');
        Route::post('/validation/{registration}/check-in', [\App\Http\Controllers\Officer\VisitorValidationController::class, 'checkIn'])->name('validation.check-in');
        Route::post('/validation/{registration}/cancel', [\App\Http\Controllers\Officer\VisitorValidationController::class, 'cancel'])->name('validation.cancel');

        // QR Scanner
        Route::get('/scan', [\App\Http\Controllers\Officer\VisitorValidationController::class, 'showScanner'])->name('scan');

        // Data Pengunjung & Riwayat
        Route::get('/visitors', [\App\Http\Controllers\Officer\VisitorDataController::class, 'index'])->name('visitors');
        Route::get('/history', [\App\Http\Controllers\Officer\VisitorDataController::class, 'history'])->name('history');

        // Export & Laporan Petugas
        Route::get('/reports', [\App\Http\Controllers\Officer\ReportController::class, 'index'])->name('reports');
        Route::post('/reports/export', [\App\Http\Controllers\Officer\ReportController::class, 'export'])->name('reports.export');
    });

/*
|--------------------------------------------------------------------------
| Shared Auth Routes (Profile)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Fallback dashboard (temporary — redirect to correct dashboard)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === \App\Enums\UserRole::ADMINISTRATOR) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role === \App\Enums\UserRole::TOURISM_OFFICER) {
            return redirect()->route('officer.dashboard');
        }
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [\App\Http\Controllers\Admin\UserController::class, 'profile'])->name('profile.edit');
    Route::get('/profile/settings', [\App\Http\Controllers\Admin\UserController::class, 'profile'])->name('profile.settings');
    Route::post('/profile/settings', [\App\Http\Controllers\Admin\UserController::class, 'updateProfile'])->name('profile.settings.update');
    Route::patch('/profile', [\App\Http\Controllers\Admin\UserController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
