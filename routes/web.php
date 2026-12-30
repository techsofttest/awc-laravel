<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BannerSlideController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsSectionController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SeoPageController;
use App\Http\Controllers\Admin\ServiceIndustryController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\WhyAwcController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', EnsureAdmin::class])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Home Banner Slides
        Route::resource('banners', BannerSlideController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);

        // Why AWC Section
        Route::get('/why-awc', [WhyAwcController::class, 'edit'])->name('why-awc.edit');
        Route::put('/why-awc', [WhyAwcController::class, 'update'])->name('why-awc.update');

        // CMS Sections
        Route::get('/cms', [CmsSectionController::class, 'index'])->name('cms.index');
        Route::get('/cms/{cms}/edit', [CmsSectionController::class, 'edit'])->name('cms.edit');
        Route::put('/cms/{cms}', [CmsSectionController::class, 'update'])->name('cms.update');

        // SEO Manager
        Route::resource('seo', SeoPageController::class)->except(['show']);

        // Site & Contact Settings
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

        // Products, Categories, Brands
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('brands', BrandController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);

        // News, Videos & Resources
        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('videos', VideoController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('resources', ResourceController::class)->except(['show']);

        // Registered Users (non-admin)
        Route::resource('users', UserController::class)->only(['index', 'destroy']);

        // Customer Orders
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);

        // Services & Industries
        Route::get('/services-industries', [ServiceIndustryController::class, 'index'])->name('services-industries.index');
        Route::get('/services', [ServiceIndustryController::class, 'servicesIndex'])->name('services.index');
        Route::post('/services', [ServiceIndustryController::class, 'storeService'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceIndustryController::class, 'editService'])->name('services.edit');
        Route::put('/services/{service}', [ServiceIndustryController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{service}', [ServiceIndustryController::class, 'destroyService'])->name('services.destroy');
        Route::get('/industries', [ServiceIndustryController::class, 'industriesIndex'])->name('industries.index');
        Route::post('/industries', [ServiceIndustryController::class, 'storeIndustry'])->name('industries.store');
        Route::get('/industries/{industry}/edit', [ServiceIndustryController::class, 'editIndustry'])->name('industries.edit');
        Route::put('/industries/{industry}', [ServiceIndustryController::class, 'updateIndustry'])->name('industries.update');
        Route::delete('/industries/{industry}', [ServiceIndustryController::class, 'destroyIndustry'])->name('industries.destroy');

        // Inquiries / RFQ
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::put('/inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    });
});
