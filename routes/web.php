<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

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

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');

// Admin authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin panel (simple custom auth using session)
Route::middleware('web')->group(function () {
    Route::middleware('admin.auth')->group(function () {
        Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::post('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

        Route::post('/admin/experiences', [AdminController::class, 'storeExperience'])->name('admin.experiences.store');
        Route::post('/admin/experiences/{experience}', [AdminController::class, 'updateExperience'])->name('admin.experiences.update');
        Route::delete('/admin/experiences/{experience}', [AdminController::class, 'destroyExperience'])->name('admin.experiences.destroy');

        Route::post('/admin/educations', [AdminController::class, 'storeEducation'])->name('admin.educations.store');
        Route::post('/admin/educations/{education}', [AdminController::class, 'updateEducation'])->name('admin.educations.update');
        Route::delete('/admin/educations/{education}', [AdminController::class, 'destroyEducation'])->name('admin.educations.destroy');

        Route::post('/admin/skills', [AdminController::class, 'storeSkill'])->name('admin.skills.store');
        Route::delete('/admin/skills/{skill}', [AdminController::class, 'destroySkill'])->name('admin.skills.destroy');

        Route::post('/admin/certifications', [AdminController::class, 'storeCertification'])->name('admin.certifications.store');
        Route::delete('/admin/certifications/{certification}', [AdminController::class, 'destroyCertification'])->name('admin.certifications.destroy');
    });
});
