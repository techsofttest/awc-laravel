<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\FrontendApiController;
use App\Http\Controllers\Api\V1\OrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Customer Authentication
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/register/verify', [AuthController::class, 'verifyRegistrationOtp']);
        Route::post('/register/resend-otp', [AuthController::class, 'resendRegistrationOtp']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/otp/request', [AuthController::class, 'requestOtp']);
        Route::post('/otp/verify', [AuthController::class, 'verifyOtp']);
        Route::get('/google/redirect', [AuthController::class, 'googleRedirect']);
        Route::get('/google/callback', [AuthController::class, 'googleCallback']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Authenticated User Cart
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/', [CartController::class, 'store']);
        Route::post('/merge', [CartController::class, 'merge']);
        Route::post('/select-all', [CartController::class, 'selectAll']);
        Route::put('/{productId}', [CartController::class, 'update']);
        Route::delete('/{productId}', [CartController::class, 'destroy']);
        Route::delete('/', [CartController::class, 'clear']);
    });

    // Checkout Orders
    Route::get('/my-orders', [OrderController::class, 'myOrders']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{reference}', [OrderController::class, 'show']);

    Route::get('/home', [FrontendApiController::class, 'home']);
    Route::get('/banners', [FrontendApiController::class, 'banners']);
    Route::get('/settings', [FrontendApiController::class, 'settings']);
    Route::get('/cms', [FrontendApiController::class, 'cms']);
    Route::get('/cms/{slug}', [FrontendApiController::class, 'cmsShow']);
    Route::get('/seo', [FrontendApiController::class, 'seo']);
    Route::get('/seo/{pageKey}', [FrontendApiController::class, 'seoShow']);

    Route::get('/products', [FrontendApiController::class, 'products']);
    Route::get('/products/{idOrSlug}', [FrontendApiController::class, 'productShow']);

    Route::get('/categories', [FrontendApiController::class, 'categories']);
    Route::get('/categories/{idOrSlug}', [FrontendApiController::class, 'categoryShow']);
    Route::get('/brands', [FrontendApiController::class, 'brands']);
    Route::get('/services', [FrontendApiController::class, 'services']);
    Route::get('/services/{idOrSlug}', [FrontendApiController::class, 'serviceShow']);
    Route::get('/industries', [FrontendApiController::class, 'industries']);
    Route::get('/news', [FrontendApiController::class, 'news']);
    Route::get('/news/{idOrSlug}', [FrontendApiController::class, 'newsShow']);
    Route::get('/videos', [FrontendApiController::class, 'videos']);
    Route::get('/resources', [FrontendApiController::class, 'resources']);

    Route::post('/inquiries', [FrontendApiController::class, 'storeInquiry']);
});

