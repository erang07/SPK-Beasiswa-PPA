<?php

use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\MultiAttributeUtilityTheoryController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RankOrderCentroidController;
use App\Http\Controllers\RequirementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile', [AuthenticatedSessionController::class, 'destroy'])->name('auth.destroy');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('templates.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/alternatif', [AlternativeController::class, 'index'])->name('alternatif.index');
    Route::get('/alternatif/{id}', [AlternativeController::class, 'show'])->name('alternatif.show');

    Route::resource('criterias', CriteriaController::class);

    Route::resource('forms', FormController::class);
    Route::post('/import-excel', [FormController::class, 'importExcel'])->name('forms.importExcel');
    Route::get('/pengumuman', [FormController::class, 'announcement'])->name('forms.announcement');

    Route::resource('periodes', PeriodeController::class);
    // Route::resource('requirements', RequirementController::class);

    Route::get('/verifikasi-data', [FormController::class, 'verifikasiData'])->name('forms.verifikasiData');
    Route::get('/verifikasi-data/{form}/edit', [FormController::class, 'verifikasiDataEdit'])->name('forms.verifikasiDataEdit');
    Route::patch('/verifikasi-data/{form}', [FormController::class, 'verifikasiDataUpdate'])->name('forms.verifikasiDataUpdate');

    Route::get('/accept-data', [FormController::class, 'acceptData'])->name('forms.acceptData');
    Route::get('/reject-data', [FormController::class, 'rejectData'])->name('forms.rejectData');
    Route::get('/reject-data/{form}', [FormController::class, 'rejectDataUpdate'])->name('forms.rejectDataUpdate');
});

Route::middleware('auth')->group(function () {
    Route::post('/generateToDB', [RankOrderCentroidController::class, 'generateDB'])->name('generateDB');
    Route::post('/uploadToReport', [MultiAttributeUtilityTheoryController::class, 'uploadToReport'])->name('uploadToReport');
    Route::get('/countType', [MultiAttributeUtilityTheoryController::class, 'countType'])->name('uploadToReport');
    // Route::get('/cek', [RankOrderCentroidController::class, 'fraction'])->name('fraction');
});

Route::middleware('auth')->group(function () {
    Route::get('/decisionMatrix', [MultiAttributeUtilityTheoryController::class, 'decisionMatrix'])->name('decisionMatrix');
    Route::get('/countType', [MultiAttributeUtilityTheoryController::class, 'countType'])->name('countType');
    Route::get('/normalisasiMatrix', [MultiAttributeUtilityTheoryController::class, 'normalisasiMatrix'])->name('normalisasiMatrix');
    // Route::post('/generateToDbNormalisasi', [MultiAttributeUtilityTheoryController::class, 'generateToDbNormalisasi'])->name('generateToDbNormalisasi');
    Route::get('/marjinalMatrix', [MultiAttributeUtilityTheoryController::class, 'marjinalMatrix'])->name('marjinalMatrix');
    Route::get('/resultMatrix', [MultiAttributeUtilityTheoryController::class, 'resultMatrix'])->name('resultMatrix');
    Route::get('/laporanAkhir', [MultiAttributeUtilityTheoryController::class, 'laporanAkhir'])->name('laporanAkhir');
    Route::get('/laporanAkhir/pdf', [MultiAttributeUtilityTheoryController::class, 'laporanAkhirPDF'])->name('laporanAkhirPDF');
});

require __DIR__ . '/auth.php';
