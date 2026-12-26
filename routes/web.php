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
use App\Http\Controllers\Public\SitemapController;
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
Route::get('/berita/{slug}/og-image.jpg', [NewsController::class, 'ogImage'])->name('news.og-image');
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
Route::get('/lapak/{id}', [MarketController::class, 'show'])->whereNumber('id')->name('market.show');

// Layanan Administrasi (Manual, Penduduk Tidak Tetap, Rekap Layanan)
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/manual', [ServiceController::class, 'manual'])->name('services.manual');
Route::view('/layanan/template-sktm', 'public.service.template-sktm')->name('services.template-sktm');
Route::get('/layanan/penduduk-tidak-tetap', [ServiceController::class, 'pendudukTidakTetap'])->name('services.penduduk-tidak-tetap');
Route::post('/layanan/penduduk-tidak-tetap', [ServiceController::class, 'storePendudukTidakTetap'])->name('services.penduduk-tidak-tetap.store')->middleware('throttle:30,1');
Route::get('/layanan/rekap', [ServiceController::class, 'rekap'])->name('services.rekap')->middleware('throttle:120,1');
Route::get('/layanan/cek-status', [ServiceController::class, 'checkStatus'])->name('services.check')->middleware('throttle:120,1');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::post('/layanan/{slug}', [ServiceController::class, 'submit'])->name('services.submit')->middleware('throttle:30,1');

// Aspirasi & Pengaduan Warga (Dilindungi Rate-Limiting: maks 5 kiriman per 60 menit)
Route::get('/aspirasi', [AspirationController::class, 'index'])->name('aspirations.index');
Route::post('/aspirasi', [AspirationController::class, 'store'])->name('aspirations.store')->middleware('throttle:30,1');
Route::get('/aspirasi/cek', [AspirationController::class, 'check'])->name('aspirations.check')->middleware('throttle:120,1');

// Kontak Kantor Desa
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');

// SEO Sitemap XML
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');


// =====================================================================
// 2. PANEL ADMIN & DASHBOARD STAF (TERPROTEKSI AUTH & ROLE)
// =====================================================================
Route::middleware(['auth', 'verified', 'role:super_admin|admin_desa|operator_layanan'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Berita & Kategori
    Route::middleware('permission:kelola-berita')->group(function () {
        Route::resource('kategori-berita', NewsCategoryController::class)
            ->names('news-categories')
            ->parameters(['kategori-berita' => 'category'])
            ->except(['show']);

        Route::patch('berita/{news}/publish', [AdminNewsController::class, 'publish'])->name('news.publish');
        Route::patch('berita/{news}/archive', [AdminNewsController::class, 'archive'])->name('news.archive');
        Route::resource('berita', AdminNewsController::class)
            ->names('news')
            ->parameters(['berita' => 'news']);
    });

    // Manajemen Agenda Kegiatan
    Route::middleware('permission:kelola-agenda')->group(function () {
        Route::patch('agenda/{event}/toggle-publish', [AdminEventController::class, 'togglePublish'])->name('events.toggle-publish');
        Route::resource('agenda', AdminEventController::class)
            ->names('events')
            ->parameters(['agenda' => 'event']);
    });

    // Manajemen Galeri Foto
    Route::middleware('permission:kelola-galeri')->group(function () {
        Route::post('galeri/{gallery}/upload-photos', [AdminGalleryController::class, 'uploadPhotos'])->name('galleries.upload-photos');
        Route::delete('galeri/{gallery}/photos/{item}', [AdminGalleryController::class, 'destroyPhoto'])->name('galleries.photos.destroy');
        Route::patch('galeri/{gallery}/photos/{item}/caption', [AdminGalleryController::class, 'updateCaption'])->name('galleries.photos.caption');
        Route::patch('galeri/{gallery}/photos/{item}/move', [AdminGalleryController::class, 'movePhoto'])->name('galleries.photos.move');
        Route::resource('galeri', AdminGalleryController::class)
            ->names('galleries')
            ->parameters(['galeri' => 'gallery']);
    });

    // Manajemen Profil Desa (Singleton)
    Route::middleware('permission:kelola-profil-desa')->group(function () {
        Route::get('profil', [AdminVillageProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profil', [AdminVillageProfileController::class, 'update'])->name('profile.update');
    });

    // Manajemen Pejabat & Aparatur Desa
    Route::middleware('permission:kelola-pejabat')->group(function () {
        Route::patch('pejabat/{official}/toggle-active', [AdminOfficialController::class, 'toggleActive'])->name('officials.toggle-active');
        Route::patch('pejabat/{official}/move', [AdminOfficialController::class, 'move'])->name('officials.move');
        Route::resource('pejabat', AdminOfficialController::class)
            ->names('officials')
            ->parameters(['pejabat' => 'official']);
    });

    // Statistik Kependudukan
    Route::middleware('permission:kelola-statistik')->group(function () {
        Route::get('statistik/export-csv', [AdminStatisticController::class, 'exportCsv'])->name('statistics.export-csv');
        Route::post('statistik/import-csv', [AdminStatisticController::class, 'importCsv'])->name('statistics.import-csv');
        Route::resource('statistik', AdminStatisticController::class)
            ->names('statistics')
            ->parameters(['statistik' => 'statistic'])
            ->except(['show']);
    });

    // Laporan APBDes
    Route::middleware('permission:kelola-apbdes')->group(function () {
        Route::get('apbdes/export-pdf', [AdminBudgetReportController::class, 'exportPdf'])->name('budget.export-pdf');
        Route::get('apbdes/export-csv', [AdminBudgetReportController::class, 'exportCsv'])->name('budget.export-csv');
        Route::post('apbdes/import-csv', [AdminBudgetReportController::class, 'importCsv'])->name('budget.import-csv');
        Route::patch('apbdes/{budget}/toggle-publish', [AdminBudgetReportController::class, 'togglePublish'])->name('budget.toggle-publish');
        Route::get('apbdes/{budget}/download-pdf', [AdminBudgetReportController::class, 'downloadPdf'])->name('budget.download-pdf');
        Route::resource('apbdes', AdminBudgetReportController::class)
            ->names('budget')
            ->parameters(['apbdes' => 'budget']);
    });

    // Manajemen Aspirasi Warga
    Route::middleware('permission:kelola-aspirasi')->group(function () {
        Route::resource('aspirasi', AdminAspirationController::class)
            ->names('aspirations')
            ->parameters(['aspirasi' => 'aspiration'])
            ->only(['index', 'show', 'update']);
    });

    // Manajemen Layanan Administrasi
    Route::middleware('permission:kelola-layanan')->group(function () {
        Route::resource('layanan-admin', AdminServiceController::class)
            ->names('admin-services')
            ->parameters(['layanan-admin' => 'service']);
        Route::get('layanan', fn () => redirect()->route('admin.admin-services.index'));
    });

    // Permohonan Layanan (hanya index, show, update status, cetak surat)
    Route::middleware('permission:proses-pengajuan-layanan')->group(function () {
        Route::get('permohonan/{request}/file/{file}', [FileDownloadController::class, 'download'])->name('service-requests.file.download');
        Route::get('permohonan/{serviceRequest}/cetak', [AdminServiceRequestController::class, 'printLetter'])->name('service-requests.print');
        Route::resource('permohonan', AdminServiceRequestController::class)
            ->names('service-requests')
            ->parameters(['permohonan' => 'serviceRequest'])
            ->only(['index', 'show', 'update']);
        Route::get('pengajuan-layanan', fn () => redirect()->route('admin.service-requests.index'));
        Route::get('pengajuan-layanan/{serviceRequest}', fn ($id) => redirect()->route('admin.service-requests.show', $id));
    });

    // Aliases Navigasi Admin
    Route::get('fasilitas', fn () => redirect()->route('admin.profile.edit'))->middleware('permission:kelola-profil-desa');
    Route::get('pengaturan', fn () => redirect()->route('admin.profile.edit'))->middleware('permission:kelola-profil-desa');

    // Lapak UMKM
    Route::middleware('permission:moderasi-lapak')->group(function () {
        Route::patch('lapak/{marketListing}/toggle-publish', [AdminMarketListingController::class, 'togglePublish'])->name('market-listings.toggle-publish');
        Route::resource('lapak', AdminMarketListingController::class)
            ->names('market-listings')
            ->parameters(['lapak' => 'marketListing']);
    });

    // Manajemen Pengguna & Hak Akses (hanya super_admin)
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('pengguna', AdminUserController::class)
            ->names('users')
            ->parameters(['pengguna' => 'pengguna']);

        Route::get('log-aktivitas', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('log-aktivitas/{auditLog}', [AdminAuditLogController::class, 'show'])->name('audit-logs.show');
    });
});

// Redirect default Breeze /dashboard sesuai role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->hasAnyRole(['super_admin', 'admin_desa', 'operator_layanan'])) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AuthProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [AuthProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
