<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $clean = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
    $fullPath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $clean) : false;

    if (!$baseDir || !$fullPath || !str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) || !is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');
Route::view('/dondong-preview', 'dondong.home')->name('dondong.preview');
Route::get('/katalog', [\App\Http\Controllers\ProductCatalogController::class, 'index'])->name('products.catalog');
Route::get('/toko', [\App\Http\Controllers\StoreLocatorController::class, 'index'])->name('stores.index');
Route::get('/stores', [\App\Http\Controllers\StoreLocatorController::class, 'index']);
Route::get('/lang/{lang}', [\App\Http\Controllers\LanguageController::class, 'switchLang'])->name('lang.switch');
Route::post('/testimonials', [\App\Http\Controllers\TestimonialController::class, 'store'])->name('testimonials.store');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Landing Page CMS
    Route::get('/landing-page', [\App\Http\Controllers\Admin\LandingPageController::class, 'index'])->name('landing-page.index');
    Route::post('/landing-page', [\App\Http\Controllers\Admin\LandingPageController::class, 'update'])->name('landing-page.update');
    Route::get('/landing-page/preview', [\App\Http\Controllers\Admin\LandingPageController::class, 'preview'])->name('landing-page.preview');
    Route::post('/landing-page/publish', [\App\Http\Controllers\Admin\LandingPageController::class, 'publish'])->name('landing-page.publish');
    Route::post('/landing-page/discard-draft', [\App\Http\Controllers\Admin\LandingPageController::class, 'discardDraft'])->name('landing-page.discard');
    Route::post('/landing-page/banners', [\App\Http\Controllers\Admin\LandingPageController::class, 'storeBanner'])->name('landing-page.banners.store');
    Route::post('/landing-page/banners/{banner}', [\App\Http\Controllers\Admin\LandingPageController::class, 'updateBanner'])->name('landing-page.banners.update');
    Route::delete('/landing-page/banners/{banner}', [\App\Http\Controllers\Admin\LandingPageController::class, 'destroyBanner'])->name('landing-page.banners.destroy');
    
    // Product CMS
    Route::get('/products', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');

    // Store CMS
    Route::get('/stores', [\App\Http\Controllers\Admin\StoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [\App\Http\Controllers\Admin\StoreController::class, 'create'])->name('stores.create');
    Route::post('/stores/store', [\App\Http\Controllers\Admin\StoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}/edit', [\App\Http\Controllers\Admin\StoreController::class, 'edit'])->name('stores.edit');
    Route::put('/stores/{store}', [\App\Http\Controllers\Admin\StoreController::class, 'update'])->name('stores.update');
    Route::post('/stores/{store}/toggle', [\App\Http\Controllers\Admin\StoreController::class, 'toggle'])->name('stores.toggle');
    Route::delete('/stores/{store}', [\App\Http\Controllers\Admin\StoreController::class, 'destroy'])->name('stores.destroy');
    
    // Settings CMS
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Testimonial CMS
    Route::get('/testimonials', [\App\Http\Controllers\Admin\TestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('/testimonials/{testimonial}/toggle', [\App\Http\Controllers\Admin\TestimonialController::class, 'toggleVisibility'])->name('testimonials.toggle');
    Route::delete('/testimonials/{testimonial}', [\App\Http\Controllers\Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Deployment & Migration Tools (Shared Hosting / InfinityFree)
    Route::get('/deploy', [\App\Http\Controllers\Admin\DeployController::class, 'index'])->name('deploy.index');
    Route::post('/deploy/migrate', [\App\Http\Controllers\Admin\DeployController::class, 'migrate'])->name('deploy.migrate');
    Route::post('/deploy/clear-cache', [\App\Http\Controllers\Admin\DeployController::class, 'clearCache'])->name('deploy.clear-cache');

    // Log Viewer
    Route::get('/logs', [\App\Http\Controllers\Admin\LogViewerController::class, 'index'])->name('logs.index');
    Route::post('/logs/clear', [\App\Http\Controllers\Admin\LogViewerController::class, 'clear'])->middleware('throttle:5,1')->name('logs.clear');
});

require __DIR__.'/auth.php';
