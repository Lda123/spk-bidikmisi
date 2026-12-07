<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, DashboardController, AlternatifController,
    KriteriaController, SubKriteriaController, AhpController,
    SawController, TopsisController, HasilController, LaporanController
};

Route::redirect('/', '/dashboard');

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('alternatif', AlternatifController::class)->except(['show']);
        // ← TAMBAH ->parameters() untuk eksplisit binding
    Route::resource('kriteria', KriteriaController::class)
        ->parameters(['kriteria' => 'kriteria'])
        ->except(['show']);
    Route::resource('subkriteria', SubKriteriaController::class)
        ->parameters(['subkriteria' => 'subkriteria'])
        ->except(['show']);

    Route::get ('/ahp',        [AhpController::class, 'index'])->name('ahp.index');
    Route::put ('/ahp',        [AhpController::class, 'update'])->name('ahp.update');
    Route::post('/ahp/hitung', [AhpController::class, 'hitung'])->name('ahp.hitung');

    Route::get ('/saw',        [SawController::class, 'index'])->name('saw.index');
    Route::post('/saw/hitung', [SawController::class, 'hitung'])->name('saw.hitung');

    Route::get ('/topsis',        [TopsisController::class, 'index'])->name('topsis.index');
    Route::post('/topsis/hitung', [TopsisController::class, 'hitung'])->name('topsis.hitung');

    Route::get('/hasil',            [HasilController::class, 'index'])->name('hasil.index');
    Route::get('/hasil/bandingkan', [HasilController::class, 'bandingkan'])->name('hasil.bandingkan');
    Route::get('/hasil/export/{metode}', [LaporanController::class, 'exportPdf'])->name('hasil.export');
});