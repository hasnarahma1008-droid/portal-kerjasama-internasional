<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\Admin\AgreementController as AdminAgreementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExchangeProgramController as AdminExchangeProgramController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgreementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExchangeProgramController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Portal Kerja Sama dan Internasional
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');

// Modul Khusus: Daftar MoU / MoA / IA
Route::get('/mou', [AgreementController::class, 'index'])->name('agreements.index');
Route::get('/mou/{slug}', [AgreementController::class, 'show'])->name('agreements.show');

// Modul Khusus: Program Pertukaran Internasional
Route::get('/pertukaran', [ExchangeProgramController::class, 'index'])->name('exchanges.index');
Route::get('/pertukaran/{slug}', [ExchangeProgramController::class, 'show'])->name('exchanges.show');

// Berita & Pengumuman
Route::get('/berita', [PostController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PostController::class, 'showNews'])->name('news.show');
Route::get('/pengumuman', [PostController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PostController::class, 'showAnnouncement'])->name('announcements.show');

// Program Studi & Fasilitas
Route::get('/program-studi', [AcademicController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [AcademicController::class, 'showStudyProgram'])->name('study-programs.show');
Route::get('/fasilitas', [AcademicController::class, 'facilities'])->name('facilities.index');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin & Editor (RBAC)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Akses Admin & Editor
        Route::resource('agreements', AdminAgreementController::class)->except(['show']);
        Route::resource('exchange-programs', AdminExchangeProgramController::class)->except(['show']);
        Route::resource('posts', AdminPostController::class)->except(['show']);

        // Khusus Admin (Editor akan ditolak dengan HTTP 403)
        Route::middleware('role:admin')->group(function () {
            Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
            Route::resource('facilities', AdminFacilityController::class)->except(['show']);
            Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
            Route::resource('users', AdminUserController::class)->except(['show']);
        });
    });
