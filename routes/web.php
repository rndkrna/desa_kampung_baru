<?php

use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\BudgetReportController as AdminBudgetReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FileDownloadController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MarketListingController as AdminMarketListingController;
use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\OfficialController as AdminOfficialController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceRequestController;
use App\Http\Controllers\Admin\StatisticController as AdminStatisticController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VillageProfileController as AdminVillageProfileController;
use App\Http\Controllers\ProfileController as AuthProfileController;
use App\Http\Controllers\Public\AspirationController;
use App\Http\Controllers\Public\BudgetController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MarketController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\StatisticController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Website Desa Digital Kampung Baru
|--------------------------------------------------------------------------
*/

// =====================================================================
// 1. RUTE HALAMAN PUBLIK
// =====================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Desa & Pemerintahan
Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/pemerintahan', [ProfileController::class, 'officials'])->name('profile.officials');

// Warta Berita & Kabar Desa
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

// Agenda Kegiatan
Route::get('/agenda', [EventController::class, 'index'])->name('events.index');

// Galeri & Dokumentasi Foto
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{slug}', [GalleryController::class, 'show'])->name('gallery.show');

// Data & Statistik Kependudukan
Route::get('/statistik', [StatisticController::class, 'index'])->name('statistics.index');

// Transparansi Keuangan (APBDes)
Route::get('/transparansi', [BudgetController::class, 'index'])->name('budget.index');
Route::get('/transparansi/{tahun}', [BudgetController::class, 'show'])->name('budget.show');

// UMKM & Lapak Warga
Route::get('/lapak', [MarketController::class, 'index'])->name('market.index');

// Layanan Administrasi (Manual, Penduduk Tidak Tetap, Rekap Layanan)
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/manual', [ServiceController::class, 'manual'])->name('services.manual');
Route::get('/layanan/penduduk-tidak-tetap', [ServiceController::class, 'pendudukTidakTetap'])->name('services.penduduk-tidak-tetap');
Route::post('/layanan/penduduk-tidak-tetap', [ServiceController::class, 'storePendudukTidakTetap'])->name('services.penduduk-tidak-tetap.store')->middleware('throttle:5,60');
Route::get('/layanan/rekap', [ServiceController::class, 'rekap'])->name('services.rekap');
Route::get('/layanan/cek-status', [ServiceController::class, 'checkStatus'])->name('services.check');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Aspirasi & Pengaduan Warga (Dilindungi Rate-Limiting: maks 5 kiriman per 60 menit)
Route::get('/aspirasi', [AspirationController::class, 'index'])->name('aspirations.index');
Route::post('/aspirasi', [AspirationController::class, 'store'])->name('aspirations.store')->middleware('throttle:5,60');
Route::get('/aspirasi/cek', [AspirationController::class, 'check'])->name('aspirations.check');

// Kontak Kantor Desa
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');


// =====================================================================
// 2. PANEL ADMIN & DASHBOARD STAF (TERPROTEKSI AUTH & ROLE)
// =====================================================================
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Berita & Kategori
    Route::resource('kategori-berita', NewsCategoryController::class)
        ->names('news-categories')
        ->parameters(['kategori-berita' => 'category'])
        ->except(['show']);

    Route::patch('berita/{news}/publish', [AdminNewsController::class, 'publish'])->name('news.publish');
    Route::patch('berita/{news}/archive', [AdminNewsController::class, 'archive'])->name('news.archive');
    Route::resource('berita', AdminNewsController::class)
        ->names('news')
        ->parameters(['berita' => 'news']);

    // Manajemen Agenda Kegiatan
    Route::patch('agenda/{event}/toggle-publish', [AdminEventController::class, 'togglePublish'])->name('events.toggle-publish');
    Route::resource('agenda', AdminEventController::class)
        ->names('events')
        ->parameters(['agenda' => 'event']);

    // Manajemen Galeri Foto
    Route::post('galeri/{gallery}/upload-photos', [AdminGalleryController::class, 'uploadPhotos'])->name('galleries.upload-photos');
    Route::delete('galeri/{gallery}/photos/{item}', [AdminGalleryController::class, 'destroyPhoto'])->name('galleries.photos.destroy');
    Route::patch('galeri/{gallery}/photos/{item}/caption', [AdminGalleryController::class, 'updateCaption'])->name('galleries.photos.caption');
    Route::patch('galeri/{gallery}/photos/{item}/move', [AdminGalleryController::class, 'movePhoto'])->name('galleries.photos.move');
    Route::resource('galeri', AdminGalleryController::class)
        ->names('galleries')
        ->parameters(['galeri' => 'gallery']);

    // Manajemen Profil Desa (Singleton)
    Route::get('profil', [AdminVillageProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [AdminVillageProfileController::class, 'update'])->name('profile.update');

    // Manajemen Pejabat & Aparatur Desa
    Route::patch('pejabat/{official}/toggle-active', [AdminOfficialController::class, 'toggleActive'])->name('officials.toggle-active');
    Route::patch('pejabat/{official}/move', [AdminOfficialController::class, 'move'])->name('officials.move');
    Route::resource('pejabat', AdminOfficialController::class)
        ->names('officials')
        ->parameters(['pejabat' => 'official']);

    // Statistik Kependudukan
    Route::resource('statistik', AdminStatisticController::class)
        ->names('statistics')
        ->parameters(['statistik' => 'statistic'])
        ->except(['show']);

    // Laporan APBDes
    Route::patch('apbdes/{budget}/toggle-publish', [AdminBudgetReportController::class, 'togglePublish'])->name('budget.toggle-publish');
    Route::get('apbdes/{budget}/download-pdf', [AdminBudgetReportController::class, 'downloadPdf'])->name('budget.download-pdf');
    Route::resource('apbdes', AdminBudgetReportController::class)
        ->names('budget')
        ->parameters(['apbdes' => 'budget']);

    // Manajemen Aspirasi Warga
    Route::resource('aspirasi', AdminAspirationController::class)
        ->names('aspirations')
        ->parameters(['aspirasi' => 'aspiration'])
        ->only(['index', 'show', 'update']);

    // Manajemen Layanan Administrasi
    Route::resource('layanan-admin', AdminServiceController::class)
        ->names('admin-services')
        ->parameters(['layanan-admin' => 'service']);
    Route::get('layanan', fn () => redirect()->route('admin.admin-services.index'));

    // Permohonan Layanan (hanya index, show, update status)
    Route::get('permohonan/{request}/file/{file}', [FileDownloadController::class, 'download'])->name('service-requests.file.download');
    Route::resource('permohonan', AdminServiceRequestController::class)
        ->names('service-requests')
        ->parameters(['permohonan' => 'serviceRequest'])
        ->only(['index', 'show', 'update']);
    Route::get('pengajuan-layanan', fn () => redirect()->route('admin.service-requests.index'));
    Route::get('pengajuan-layanan/{serviceRequest}', fn ($id) => redirect()->route('admin.service-requests.show', $id));

    // Aliases Navigasi Admin
    Route::get('fasilitas', fn () => redirect()->route('admin.profile.edit'));
    Route::get('pengaturan', fn () => redirect()->route('admin.profile.edit'));

    // Lapak UMKM
    Route::patch('lapak/{marketListing}/toggle-publish', [AdminMarketListingController::class, 'togglePublish'])->name('market-listings.toggle-publish');
    Route::resource('lapak', AdminMarketListingController::class)
        ->names('market-listings')
        ->parameters(['lapak' => 'marketListing']);

    // Manajemen Pengguna & Hak Akses (hanya super_admin)
    Route::resource('pengguna', AdminUserController::class)
        ->names('users')
        ->parameters(['pengguna' => 'pengguna']);

    // Log Aktivitas Sistem (Read-Only)
    Route::get('log-aktivitas', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('log-aktivitas/{auditLog}', [AdminAuditLogController::class, 'show'])->name('audit-logs.show');
});

// Redirect default Breeze /dashboard ke /admin/dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AuthProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [AuthProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
