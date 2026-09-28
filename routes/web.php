<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PoliklinikController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\SDokterController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HolidaysController;

// Route::get('/', [HomeController::class, 'index2']);
// Route::get('/v2', [HomeController::class, 'index']);
Route::get('/', [HomeController::class, 'index']);
Route::get('/v2', [HomeController::class, 'index2']);
Route::get('/v3', [HomeController::class, 'index3']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::resource('poliklinik', PoliklinikController::class);
    Route::post('/poliklinik/delete-multiple', [PoliklinikController::class, 'deleteMultiple'])->name('deletePoliklinik');
    Route::get('/polikliniks/data', [PoliklinikController::class, 'getData'])->name('polikliniks.data');

    Route::resource('dokter', DokterController::class);
    Route::post('/dokter/delete-multiple', [DokterController::class, 'deleteMultiple'])->name('deleteDokter');
    Route::get('/dokters/data', [DokterController::class, 'getData'])->name('dokters.data');
    Route::post('/dokters/{id}/toggle-status', [DokterController::class, 'toggleStatus']);

    Route::resource('jadwal', JadwalController::class);
    Route::post('/jadwal/delete-multiple', [JadwalController::class, 'deleteJadwal'])->name('deleteJadwal');
    Route::get('/jadwals/data', [JadwalController::class, 'getJadwal'])->name('jadwals.data');

    Route::resource('template', TemplateController::class);
    Route::get('/templates/data', [TemplateController::class, 'getTemplate'])->name('templates.data');
    Route::post('/template/delete-multiple', [TemplateController::class, 'deleteTemplate'])->name('deleteTemplate');
    Route::get('/template/{id}/load', [TemplateController::class, 'load'])->name('template.load');

    Route::get('/profile', [HomeController::class, 'editProfile'])->name('profile.edit');

    Route::get('/preview/{id?}', [HomeController::class, 'preview'])->name('preview');

    Route::resource('user', UserController::class);
    Route::get('/users/data', [UserController::class, 'getData'])->name('users.data');
    Route::post('/user/delete-multiple', [UserController::class, 'deleteMultiple'])->name('deleteuser');

    Route::resource('promo', PromoController::class);
    Route::resource('info', InfoController::class);
    Route::resource('sdokter', SDokterController::class);
    
    Route::get('/slider/edit', [HomeController::class, 'editSlider'])->name('slider.edit');
    Route::put('/slider/{setSlider}', [HomeController::class, 'updateSlider'])->name('slider.update');

    Route::resource('fasilitass', FasilitasController::class);
    Route::post('/fasilitass/delete-multiple', [FasilitasController::class, 'deleteMultiple'])->name('deleteFasilitas');
    Route::get('/fasilitas/data', [FasilitasController::class, 'getData'])->name('fasilitas.data');

    Route::resource('holidays', HolidaysController::class, ['except' => ['show']]);
    Route::post('/holidays/delete-multiple', [HolidaysController::class, 'deleteMultiple'])->name('deleteHolidays');
    Route::get('/holidays/data', [HolidaysController::class, 'getData'])->name('holidays.data');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login')->with('toast', [
        'type' => 'success', // success | danger | warning | info
        'message' => 'You have been logged out successfully.',
    ]);
})->name('logout');
