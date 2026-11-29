<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\DashboardGuruController;

Route::get('/', [LandingController::class, 'index']);

Route::post('/testimonials', [TestimonialController::class, 'store'])
    ->name('testimonials.store');

Route::get('/guru/dashboard', [DashboardGuruController::class, 'index']);